<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class InformeController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect('/dashboard#informes');
    }

    public function ventas(): RedirectResponse
    {
        return redirect('/dashboard#informes');
    }
}
