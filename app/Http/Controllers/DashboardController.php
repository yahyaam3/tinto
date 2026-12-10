<?php

namespace App\Http\Controllers;

use App\Models\Albaran;
use App\Models\Cliente;
use App\Models\Factura;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $now = now();
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();
        $yearStart = $now->copy()->startOfYear();
        $yearEnd = $now->copy()->endOfYear();

        $invoicesThisMonth = Factura::query()
            ->whereBetween('fecha', [$monthStart->toDateString(), $monthEnd->toDateString()]);
        $paidInvoicesThisMonth = (clone $invoicesThisMonth)->where('estado', 'pagada');
        $pendingInvoices = Factura::query()->where('estado', 'pendiente');
        $pendingOrders = Albaran::query()->where('estado', 'pendiente');

        $dailySales = (clone $paidInvoicesThisMonth)
            ->selectRaw('fecha as dia, SUM(total) as total')
            ->groupBy('fecha')
            ->pluck('total', 'dia');

        $ventasDiarias = collect(range(0, $monthStart->daysInMonth - 1))
            ->map(function (int $offset) use ($monthStart, $dailySales): array {
                $day = $monthStart->copy()->addDays($offset)->toDateString();

                return [
                    'dia' => $day,
                    'total' => (float) $dailySales->get($day, 0),
                ];
            });

        $monthExpression = match (DB::connection()->getDriverName()) {
            'sqlite' => "CAST(strftime('%m', fecha) AS INTEGER)",
            'pgsql' => 'CAST(EXTRACT(MONTH FROM fecha) AS INTEGER)',
            default => 'MONTH(fecha)',
        };

        $monthlySales = Factura::query()
            ->where('estado', 'pagada')
            ->whereBetween('fecha', [$yearStart->toDateString(), $yearEnd->toDateString()])
            ->selectRaw($monthExpression.' as mes, SUM(total) as total')
            ->groupBy('mes')
            ->pluck('total', 'mes')
            ->mapWithKeys(fn ($total, $month) => [(int) $month => (float) $total]);

        $ventasMensuales = collect(range(1, 12))
            ->map(fn (int $month): array => [
                'mes' => $month,
                'total' => $monthlySales->get($month, 0),
            ]);

        $productosMasSolicitados = DB::table('albaran_producto')
            ->join('albaranes', 'albaranes.id', '=', 'albaran_producto.albaran_id')
            ->join('productos', 'productos.id', '=', 'albaran_producto.producto_id')
            ->whereNull('albaranes.deleted_at')
            ->select('productos.nombre', DB::raw('SUM(albaran_producto.cantidad) as total_solicitado'))
            ->groupBy('productos.id', 'productos.nombre')
            ->orderByDesc('total_solicitado')
            ->limit(5)
            ->get();

        return inertia('Dashboard', [
            'totalClientes' => Cliente::count(),
            'facturasMes' => $invoicesThisMonth->count(),
            'ingresosMes' => (float) $paidInvoicesThisMonth->sum('total'),
            'facturasPendientes' => $pendingInvoices->count(),
            'totalPendiente' => (float) $pendingInvoices->sum('total'),
            'albaranesPendientesCount' => $pendingOrders->count(),
            'albaranesPendientesTotal' => (float) $pendingOrders->sum('total'),
            'albaranesCompletadosMes' => Albaran::query()
                ->where('estado', 'completado')
                ->whereBetween('updated_at', [$monthStart, $monthEnd])
                ->count(),
            'ultimasFacturas' => Factura::with('cliente:id,nombre')
                ->orderByDesc('fecha')
                ->orderByDesc('id')
                ->limit(5)
                ->get(),
            'ventasDiarias' => $ventasDiarias,
            'ventasMensuales' => $ventasMensuales,
            'productosMasSolicitados' => $productosMasSolicitados,
            'clientesMasFrecuentes' => Cliente::withCount('albaranes')
                ->orderByDesc('albaranes_count')
                ->orderBy('nombre')
                ->limit(5)
                ->get(['id', 'nombre']),
        ]);
    }
}
