<?php

namespace App\Http\Controllers;

use App\Models\Albaran;
use App\Models\Cliente;
use App\Models\Producto;
use App\Support\DocumentNumberSequence;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AlbaranController extends Controller
{
    public function index(Request $request)
    {
        $query = Albaran::query()
            ->select(['id', 'numero', 'cliente_id', 'fecha', 'total', 'estado', 'created_at'])
            ->with(['cliente:id,nombre', 'productos:id,nombre'])
            ->latest();

        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('cliente', function ($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%");
            });
        }

        if ($request->has('estado') && $request->estado !== 'todos') {
            $query->where('estado', $request->estado);
        }

        $albaranes = $query->paginate(10);

        return Inertia::render('Albaranes/Index', [
            'albaranes' => $albaranes,
            'filters' => $request->all(['search', 'estado'])
        ]);
    }

    public function create()
    {
        return Inertia::render('Albaranes/Form', [
            'clientes' => Cliente::select('id', 'nombre')->get(),
            'productos' => Producto::select('id', 'nombre', 'precio')->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cliente_id' => ['required', Rule::exists('clientes', 'id')->whereNull('deleted_at')],
            'fecha' => 'required|date',
            'estado' => 'required|in:pendiente,completado',
            'notas' => 'nullable|string',
            'productos' => 'required|array|min:1',
            'productos.*.producto_id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
        ]);

        $albaran = DB::transaction(function () use ($validated) {
            $numero = app(DocumentNumberSequence::class)->nextAlbaranNumber();
            $productos = collect($validated['productos'])->map(function ($producto) {
                $productoInfo = Producto::findOrFail($producto['producto_id']);

                return [
                    'id' => $productoInfo->id,
                    'cantidad' => $producto['cantidad'],
                    'precio' => (float) $productoInfo->precio,
                ];
            });
            $total = $productos->sum(fn ($producto) => $producto['precio'] * $producto['cantidad']);
            $albaran = Albaran::create([
                'cliente_id' => $validated['cliente_id'],
                'numero' => $numero,
                'fecha' => $validated['fecha'],
                'estado' => $validated['estado'],
                'total' => $total,
                'notas' => $validated['notas'] ?? null,
            ]);

            foreach ($productos as $producto) {
                $albaran->productos()->attach($producto['id'], [
                    'cantidad' => $producto['cantidad'],
                    'precio_unitario' => $producto['precio'],
                    'subtotal' => $producto['precio'] * $producto['cantidad'],
                ]);
            }

            return $albaran;
        });

        return redirect()->route('albaranes.index')
            ->with('success', 'Albarán #'.$albaran->numero.' creado correctamente.');
    }

    public function show(Albaran $albaran)
    {
        $cacheKey = 'albaran_' . $albaran->id;
        
        $albaranData = cache()->remember($cacheKey, 300, function () use ($albaran) {
            return $albaran->load([
                'cliente:id,nombre,telefono,email,direccion,nif',
                'productos:id,nombre,precio'
            ]);
        });
        
        return Inertia::render('Albaranes/Show', [
            'albaran' => $albaranData
        ]);
    }

    public function edit(Albaran $albaran)
    {
        return Inertia::render('Albaranes/Form', [
            'albaran' => $albaran->load('productos:id,nombre,precio'),
            'clientes' => Cliente::select('id', 'nombre')->get(),
            'productos' => Producto::select('id', 'nombre', 'precio')->get(),
        ]);
    }

    public function update(Request $request, Albaran $albaran)
    {
        $validated = $request->validate([
            'cliente_id' => ['required', Rule::exists('clientes', 'id')->whereNull('deleted_at')],
            'fecha' => 'required|date',
            'estado' => 'required|in:pendiente,completado',
            'notas' => 'nullable|string',
            'productos' => 'required|array|min:1',
            'productos.*.producto_id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
        ]);

        $lineas = [];
        $total = 0;
        foreach ($validated['productos'] as $producto) {
            $productoInfo = Producto::findOrFail($producto['producto_id']);
            $subtotal = (float) $productoInfo->precio * $producto['cantidad'];
            $total += $subtotal;
            $lineas[] = [
                'producto_id' => $productoInfo->id,
                'cantidad' => $producto['cantidad'],
                'precio_unitario' => $productoInfo->precio,
                'subtotal' => $subtotal,
            ];
        }

        DB::transaction(function () use ($albaran, $validated, $lineas, $total): void {
            $albaran->update([
                'cliente_id' => $validated['cliente_id'],
                'fecha' => $validated['fecha'],
                'estado' => $validated['estado'],
                'notas' => $validated['notas'] ?? null,
                'total' => round($total, 2),
            ]);

            $albaran->productos()->detach();
            foreach ($lineas as $linea) {
                $albaran->productos()->attach($linea['producto_id'], [
                    'cantidad' => $linea['cantidad'],
                    'precio_unitario' => $linea['precio_unitario'],
                    'subtotal' => $linea['subtotal'],
                ]);
            }
        });

        cache()->forget('albaran_'.$albaran->id);
        cache()->forget('albaran_pdf_'.$albaran->id);

        return redirect('/albaranes')->with('success', 'Albarán actualizado correctamente');
    }

    public function destroy(Albaran $albaran)
    {
        $albaran->delete();
        cache()->forget('albaran_'.$albaran->id);
        cache()->forget('albaran_pdf_'.$albaran->id);
        return redirect('/albaranes')->with('success', 'Albarán eliminado correctamente');
    }

    public function generatePdf(Albaran $albaran)
    {
        $cacheKey = 'albaran_pdf_' . $albaran->id;
        
        $data = cache()->remember($cacheKey, 300, function () use ($albaran) {
            $albaran->load([
                'cliente:id,nombre,telefono,email,direccion,nif',
                'productos:id,nombre,precio'
            ]);

            $empresa = [
                'nombre' => 'Tintorería Express',
                'direccion' => 'Calle Principal 123, Ciudad',
                'telefono' => '123 456 789',
                'email' => 'info@tintoreria.com'
            ];

            return [
                'albaran' => $albaran,
                'empresa' => $empresa
            ];
        });

        $pdf = PDF::loadView('pdf.albaran-ticket', $data)
                  ->setPaper('a5', 'portrait');

        return $pdf->stream("albaran-{$albaran->numero}.pdf");
    }

    public function generateTicket(Albaran $albaran)
    {
        $albaran->load(['cliente', 'productos']);

        $empresa = [
            'nombre' => 'Tintorería Express',
            'direccion' => 'Calle Principal 123, Ciudad',
            'telefono' => '123 456 789',
            'email' => 'info@tintoreria.com'
        ];

        $pdf = PDF::loadView('pdf.albaran-ticket', [
            'albaran' => $albaran,
            'empresa' => $empresa
        ])->setPaper('a5', 'portrait');

        return $pdf->stream("albaran-{$albaran->numero}.pdf");
    }

    private function calcularTotal($productos)
    {
        $total = 0;
        foreach ($productos as $item) {
            $producto = Producto::find($item['producto_id']);
            $total += $producto->precio * $item['cantidad'];
        }
        return $total;
    }

    /**
     * Marca un albarán como completado.
     *
     * @param  \App\Models\Albaran  $albaran
     * @return \Illuminate\Http\RedirectResponse
     */
    public function marcarCompletado(Albaran $albaran)
    {
        if ($albaran->estado === 'completado') {
            return redirect()->route('albaranes.index')->with('info', 'El albarán ya estaba marcado como completado.');
        }

        $albaran->update(['estado' => 'completado']);

        return redirect()->route('albaranes.index')->with('success', 'Albarán #' . $albaran->numero . ' marcado como completado.');
    }
} 