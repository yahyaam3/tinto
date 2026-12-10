<?php

namespace App\Http\Controllers;

use App\Http\Middleware\AuthenticateOrAllowLocal;
use App\Models\Producto;
use App\Support\CsvImportReader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $query = Producto::query();
        $search = trim((string) $request->input('search', ''));

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('nombre', 'like', '%' . $search . '%');

                if (ctype_digit($search)) {
                    $query->orWhere('id', (int) $search);
                }
            });
        }

        $productos = $query->latest()->paginate(10);

        return Inertia::render('Productos/Index', [
            'productos' => $productos,
            'filters' => $request->all(['search']),
            'canManage' => $request->user() !== null || AuthenticateOrAllowLocal::allows($request),
        ]);
    }

    public function export(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $output = fopen('php://output', 'w');

            if ($output === false) {
                throw new \RuntimeException('No se pudo abrir la descarga CSV.');
            }

            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['id', 'nombre', 'precio'], ';', '"', '');

            Producto::query()->orderBy('id')->chunk(500, function ($productos) use ($output): void {
                foreach ($productos as $producto) {
                    fputcsv($output, [
                        $producto->id,
                        $producto->nombre,
                        number_format((float) $producto->precio, 2, ',', ''),
                    ], ';', '"', '');
                }
            });

            fclose($output);
        }, 'productos.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function import(Request $request, CsvImportReader $csvReader): RedirectResponse
    {
        $validated = $request->validate([
            'archivo' => ['required', 'file', 'mimes:csv,txt', 'max:10240'],
        ]);
        $csv = $csvReader->read($validated['archivo']);
        $headers = $csv['headers'];

        if (! in_array('nombre', $headers, true)
            || ! in_array('precio', $headers, true)) {
            throw ValidationException::withMessages([
                'archivo' => 'La primera fila debe incluir las columnas nombre y precio; id es opcional.',
            ]);
        }

        $rows = [];
        $seenIds = [];

        foreach ($csv['rows'] as $record) {
            $lineNumber = $record['line'];
            $row = $record['values'];
            $id = trim((string) ($row['id'] ?? ''));
            $price = $this->normalizePrice((string) ($row['precio'] ?? ''));
            $data = [
                'id' => $id === '' ? null : $id,
                'nombre' => trim((string) ($row['nombre'] ?? '')),
                'precio' => $price,
            ];
            $validator = Validator::make($data, [
                'id' => ['nullable', 'integer', 'min:1'],
                'nombre' => ['required', 'string', 'max:255'],
                'precio' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            ]);

            if ($validator->fails()) {
                throw ValidationException::withMessages([
                    'archivo' => "Fila {$lineNumber}: ".$validator->errors()->first(),
                ]);
            }

            if ($data['id'] !== null) {
                $data['id'] = (int) $data['id'];
                if (isset($seenIds[$data['id']])) {
                    throw ValidationException::withMessages(['archivo' => "El ID {$data['id']} está repetido en el archivo."]);
                }
                $seenIds[$data['id']] = true;
            }

            $rows[] = $data;
        }

        DB::transaction(function () use ($rows): void {
            foreach ($rows as $row) {
                if ($row['id'] !== null) {
                    $producto = Producto::query()->lockForUpdate()->find($row['id']);
                    if ($producto === null) {
                        throw ValidationException::withMessages([
                            'archivo' => "No existe el producto con ID {$row['id']}; elimina la columna id para crear uno nuevo.",
                        ]);
                    }
                } else {
                    $producto = new Producto;
                }

                $producto->nombre = $row['nombre'];
                $producto->precio = $row['precio'];
                $producto->save();
            }
        });

        return redirect()->route('productos.index')
            ->with('success', count($rows).' productos importados correctamente.');
    }

    public function create()
    {
        return Inertia::render('Productos/Form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
        ]);

        Producto::create($validated);

        return redirect('/productos')->with('success', 'Producto creado correctamente');
    }

    public function edit(Producto $producto)
    {
        return Inertia::render('Productos/Form', [
            'producto' => $producto
        ]);
    }

    public function update(Request $request, Producto $producto)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
        ]);

        $producto->update($validated);

        return redirect('/productos')->with('success', 'Producto actualizado correctamente');
    }

    public function destroy(Producto $producto)
    {
        $producto->delete();
        return redirect('/productos')->with('success', 'Producto eliminado correctamente');
    }

    private function normalizePrice(string $price): string
    {
        $price = trim($price);

        if (str_contains($price, ',') && str_contains($price, '.')) {
            return strrpos($price, ',') > strrpos($price, '.')
                ? str_replace(',', '.', str_replace('.', '', $price))
                : str_replace(',', '', $price);
        }

        return str_replace(',', '.', $price);
    }
} 