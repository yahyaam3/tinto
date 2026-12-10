<?php

use App\Http\Controllers\Api\AlbaranController;
use App\Http\Middleware\AuthenticateOrAllowLocal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware(AuthenticateOrAllowLocal::class)->get(
    '/clientes/{cliente}/albaranes-sin-facturar',
    [AlbaranController::class, 'albaranesSinFacturar']
);
