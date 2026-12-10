<?php

namespace App\Http\Controllers;

use App\Support\DocumentNumberSequence;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AjustesController extends Controller
{
    public function index(DocumentNumberSequence $numbers): Response
    {
        return Inertia::render('Ajustes/Index', [
            'numeracion' => $numbers->currentValues(),
        ]);
    }

    public function update(Request $request, DocumentNumberSequence $numbers): RedirectResponse
    {
        $validated = $request->validate([
            'factura' => ['required', 'integer', 'min:1', 'max:999999999999'],
            'albaran' => ['required', 'integer', 'min:1', 'max:999999999999'],
        ]);

        $numbers->updateNextNumbers((int) $validated['factura'], (int) $validated['albaran']);

        return redirect()->route('ajustes.index')->with('success', 'La numeración se ha actualizado correctamente.');
    }
}
