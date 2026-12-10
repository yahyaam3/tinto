<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Support\CsvImportReader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $query = Cliente::query()
                       ->select(['id', 'nombre', 'email', 'telefono', 'nif', 'direccion', 'estado'])
                       ->latest();

        if ($request->has('search')) {
            $query->where('nombre', 'like', "%{$request->search}%");
        }

        if ($request->has('estado') && $request->estado !== 'todos') {
            $query->where('estado', $request->estado);
        }

        return Inertia::render('Clientes/Index', [
            'clientes' => $query->paginate(10),
            'filters' => $request->only(['search', 'estado'])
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
            fputcsv($output, ['id', 'nombre', 'email', 'telefono', 'direccion', 'nif', 'estado'], ';', '"', '');

            Cliente::query()->orderBy('id')->chunk(500, function ($clientes) use ($output): void {
                foreach ($clientes as $cliente) {
                    fputcsv($output, [
                        $cliente->id,
                        $cliente->nombre,
                        $cliente->email ?? '',
                        $cliente->telefono,
                        $cliente->direccion ?? '',
                        $cliente->nif ?? '',
                        $cliente->estado,
                    ], ';', '"', '');
                }
            });

            fclose($output);
        }, 'clientes.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function import(Request $request, CsvImportReader $csvReader): RedirectResponse
    {
        $validated = $request->validate([
            'archivo' => ['required', 'file', 'mimes:csv,txt', 'max:10240'],
        ]);
        $csv = $csvReader->read($validated['archivo']);
        $headers = $csv['headers'];

        if (! in_array('nombre', $headers, true)) {
            throw ValidationException::withMessages([
                'archivo' => 'La primera fila debe incluir la columna nombre; id y los demás datos son opcionales.',
            ]);
        }

        $rows = [];
        $seenIds = [];

        foreach ($csv['rows'] as $record) {
            $row = $record['values'];
            $id = trim((string) ($row['id'] ?? ''));
            $data = [
                'id' => $id === '' ? null : $id,
                'nombre' => trim((string) ($row['nombre'] ?? '')),
                'email' => $this->nullableString($row['email'] ?? null),
                'telefono' => $this->nullableString($row['telefono'] ?? null),
                'direccion' => $this->nullableString($row['direccion'] ?? null),
                'nif' => $this->nullableString($row['nif'] ?? null),
                'estado' => strtolower(trim((string) ($row['estado'] ?? ''))) ?: 'activo',
            ];
            $validator = Validator::make($data, [
                'id' => ['nullable', 'integer', 'min:1'],
                'nombre' => ['required', 'string', 'max:255'],
                'email' => ['nullable', 'email', 'max:255'],
                'telefono' => ['nullable', 'string', 'max:255'],
                'direccion' => ['nullable', 'string', 'max:255'],
                'nif' => ['nullable', 'string', 'max:255'],
                'estado' => ['required', 'in:activo,inactivo'],
            ]);

            if ($validator->fails()) {
                throw ValidationException::withMessages([
                    'archivo' => "Fila {$record['line']}: ".$validator->errors()->first(),
                ]);
            }

            if ($data['id'] !== null) {
                $data['id'] = (int) $data['id'];
                if (isset($seenIds[$data['id']])) {
                    throw ValidationException::withMessages([
                        'archivo' => "El ID {$data['id']} está repetido en el archivo.",
                    ]);
                }
                $seenIds[$data['id']] = true;
            }

            $rows[] = $data;
        }

        DB::transaction(function () use ($rows): void {
            foreach ($rows as $row) {
                if ($row['id'] !== null) {
                    $cliente = Cliente::query()->lockForUpdate()->find($row['id']);
                    if ($cliente === null) {
                        throw ValidationException::withMessages([
                            'archivo' => "No existe el cliente con ID {$row['id']}; elimina la columna id para crear uno nuevo.",
                        ]);
                    }
                } else {
                    $cliente = new Cliente;
                }

                $cliente->fill([
                    'nombre' => $row['nombre'],
                    'email' => $row['email'],
                    'telefono' => $row['telefono'],
                    'direccion' => $row['direccion'],
                    'nif' => $row['nif'],
                    'estado' => $row['estado'],
                ])->save();
            }
        });

        return redirect()->route('clientes.index')
            ->with('success', count($rows).' clientes importados correctamente.');
    }

    public function create()
    {
        return Inertia::render('Clientes/Form', [
            'cliente' => null
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'nif' => ['nullable', 'string', 'max:255'],
        ]);
        $validated['estado'] = 'activo';

        Cliente::create($validated);

        return redirect()->route('clientes.index')->with('success', 'Cliente creado correctamente.');
    }

    public function show(Cliente $cliente)
    {
        return Inertia::render('Clientes/Show', [
            'cliente' => $cliente->only(['id', 'nombre', 'email', 'telefono', 'direccion', 'nif', 'estado']),
            'facturas' => $cliente->facturas()
                               ->select(['id', 'numero', 'fecha', 'total', 'estado'])
                               ->latest()
                               ->paginate(10)
        ]);
    }

    public function edit(Cliente $cliente)
    {
        return Inertia::render('Clientes/Form', [
            'cliente' => $cliente->only(['id', 'nombre', 'email', 'telefono', 'direccion', 'nif', 'estado'])
        ]);
    }

    public function update(Request $request, Cliente $cliente)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'nif' => ['nullable', 'string', 'max:255'],
        ]);

        $cliente->update($validated);

        return redirect()->route('clientes.index')->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente)
    {
        $hasHistory = $cliente->facturas()->withTrashed()->exists()
            || $cliente->albaranes()->withTrashed()->exists();

        $cliente->delete();

        $message = $hasHistory
            ? 'Cliente archivado. Sus facturas y albaranes se conservan.'
            : 'Cliente eliminado correctamente.';

        return redirect()->route('clientes.index')->with('success', $message);
    }

    private function nullableString(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }
} 