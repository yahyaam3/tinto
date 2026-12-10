<?php

namespace App\Http\Controllers;

use App\Models\Albaran;
use App\Models\Cliente;
use App\Models\Factura;
use App\Support\DocumentNumberSequence;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class FacturaController extends Controller
{
    private const IVA_RATE = 0.21;

    public function index(Request $request)
    {
        $query = Factura::query()
            ->select(['id', 'numero', 'cliente_id', 'fecha', 'total', 'estado', 'created_at'])
            ->with(['cliente:id,nombre'])
            ->orderBy('created_at', 'desc');

        if ($request->search) {
            $query->whereHas('cliente', function ($q) use ($request) {
                $q->where('nombre', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->estado && $request->estado !== 'todos') {
            $query->where('estado', $request->estado);
        }

        $facturas = $query->paginate(10)
            ->withQueryString();

        return Inertia::render('Facturas/Index', [
            'facturas' => $facturas,
            'filters' => $request->only(['search', 'estado']),
        ]);
    }

    public function create()
    {
        $clientes = Cliente::orderBy('nombre')
            ->select('id', 'nombre', 'direccion', 'telefono')
            ->get();

        return Inertia::render('Facturas/Create', [
            'clientes' => $clientes,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cliente_id' => ['required', Rule::exists('clientes', 'id')->whereNull('deleted_at')],
            'fecha' => 'required|date',
            'fecha_vencimiento' => 'required|date|after_or_equal:fecha',
            'albaran_ids' => 'required|array|min:1',
            'albaran_ids.*' => ['required', 'integer', 'distinct', 'exists:albaranes,id'],
        ]);

        try {
            DB::beginTransaction();

            $albaranes = Albaran::availableForInvoicing()
                ->whereIn('id', $validated['albaran_ids'])
                ->where('cliente_id', $validated['cliente_id'])
                ->with('productos')
                ->lockForUpdate()
                ->get();

            if ($albaranes->count() !== count($validated['albaran_ids'])) {
                DB::rollBack();

                return back()
                    ->withErrors(['albaran_ids' => 'Selecciona solo albaranes pendientes del cliente indicado.'])
                    ->withInput();
            }

            // Generar número de factura
            $numero = $this->generarNumeroFactura();

            // Crear la factura
            $factura = new Factura;
            $factura->numero = $numero;
            $factura->cliente_id = $validated['cliente_id'];
            $factura->fecha = $validated['fecha'];
            $factura->fecha_vencimiento = $validated['fecha_vencimiento'];
            $factura->estado = 'pendiente';
            $factura->save();

            $subtotal = 0;
            $productos = [];
            $totalConIva = 0;

            // Procesar cada albarán
            foreach ($albaranes as $albaran) {
                // Vincular el albarán con la factura
                $albaran->factura_id = $factura->id;
                $albaran->estado = 'facturado';
                $albaran->save();

                // Agregar los productos del albarán a la factura
                foreach ($albaran->productos as $producto) {
                    $pivot = $producto->pivot;
                    $importeConIva = round((float) $pivot->subtotal, 2);
                    $subtotalProducto = $this->importeSinIva($importeConIva);
                    $precioUnitarioSinIva = $this->importeSinIva((float) $pivot->precio_unitario);
                    $totalConIva = round($totalConIva + $importeConIva, 2);

                    // Agregar o actualizar productos en la factura
                    if (isset($productos[$producto->id])) {
                        $productos[$producto->id]['cantidad'] += $pivot->cantidad;
                        $productos[$producto->id]['subtotal'] = round(
                            $productos[$producto->id]['subtotal'] + $subtotalProducto,
                            2
                        );
                        $productos[$producto->id]['precio_unitario'] = round(
                            $productos[$producto->id]['subtotal'] / $productos[$producto->id]['cantidad'],
                            2
                        );
                    } else {
                        $productos[$producto->id] = [
                            'id' => $producto->id,
                            'cantidad' => $pivot->cantidad,
                            'precio_unitario' => $precioUnitarioSinIva,
                            'subtotal' => $subtotalProducto,
                        ];
                    }

                    $subtotal = round($subtotal + $subtotalProducto, 2);
                }
            }

            $iva = round($totalConIva - $subtotal, 2);
            $total = $totalConIva;

            // Actualizar los totales de la factura
            $factura->subtotal = $subtotal;
            $factura->iva = $iva;
            $factura->total = $total;
            $factura->precios_albaran_incluyen_iva = true;
            $factura->save();

            // Agregar productos a la factura
            foreach ($productos as $producto) {
                $factura->productos()->attach($producto['id'], [
                    'cantidad' => $producto['cantidad'],
                    'precio_unitario' => $producto['precio_unitario'],
                    'subtotal' => $producto['subtotal'],
                ]);
            }

            DB::commit();

            return redirect()->route('facturas.index')
                ->with('success', 'Factura creada correctamente');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al crear factura: '.$e->getMessage());

            return back()->withErrors(['error' => 'Error al crear la factura: '.$e->getMessage()]);
        }
    }

    public function show(Factura $factura)
    {
        $cacheKey = 'factura_'.$factura->id;

        $facturaData = cache()->remember($cacheKey, 300, function () use ($factura) {
            return $factura->load([
                'cliente:id,nombre,telefono,email,direccion,nif',
                'productos:id,nombre',
                'albaranes:id,numero,fecha,total',
            ]);
        });

        return Inertia::render('Facturas/Show', [
            'factura' => $facturaData,
        ]);
    }

    public function update(Request $request, Factura $factura)
    {
        abort(409, 'Las facturas emitidas no se pueden modificar. El flujo de rectificación aún no está disponible.');
    }

    public function destroy(Factura $factura)
    {
        abort(409, 'Las facturas emitidas no se pueden eliminar. El flujo de rectificación aún no está disponible.');
    }

    public function generatePdf(Factura $factura)
    {
        $cacheKey = 'factura_pdf_'.$factura->id;

        $data = cache()->remember($cacheKey, 300, function () use ($factura) {
            $factura->load([
                'cliente:id,nombre,telefono,email,direccion,nif',
                'albaranes:id,numero,factura_id',
                'albaranes.productos:id,nombre',
            ]);

            $productosAgrupados = collect();

            foreach ($factura->albaranes as $albaran) {
                foreach ($albaran->productos as $producto) {
                    $pivot = $producto->pivot;
                    $precioUnitario = (float) $pivot->precio_unitario;
                    $importeLinea = (float) $pivot->subtotal;

                    if ($factura->precios_albaran_incluyen_iva) {
                        $precioUnitario = $this->importeSinIva($precioUnitario);
                        $importeLinea = $this->importeSinIva($importeLinea);
                    }

                    $productosAgrupados->push([
                        'albaran_numero' => $albaran->numero,
                        'nombre' => $producto->nombre,
                        'cantidad' => $pivot->cantidad,
                        'precio_unitario' => $precioUnitario,
                        'subtotal' => $importeLinea,
                    ]);
                }
            }

            return [
                'factura' => $factura,
                'productos' => $productosAgrupados,
            ];
        });

        return Pdf::loadView('pdf.factura-ticket', $data)
            ->setPaper('a4')
            ->stream("factura-{$factura->numero}.pdf");
    }

    /**
     * Marca una factura como pagada.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function marcarPagada(Factura $factura)
    {
        // Verificar si ya está pagada para evitar actualizaciones innecesarias
        if ($factura->estado === 'pagada') {
            return redirect()->route('facturas.index')->with('info', 'La factura ya estaba marcada como pagada.');
        }

        $factura->update(['estado' => 'pagada']);

        return redirect()->route('facturas.index')->with('success', 'Factura #'.$factura->numero.' marcada como pagada.');
    }

    private function generarNumeroFactura()
    {
        return app(DocumentNumberSequence::class)->nextInvoiceNumber();
    }

    private function importeSinIva(float $importe): float
    {
        return round($importe / (1 + self::IVA_RATE), 2);
    }
}
