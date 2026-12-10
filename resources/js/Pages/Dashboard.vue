<template>
  <SidebarLayout>
    <template #header>
      <div>
        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-sky-700">Resumen del negocio</p>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">
          Panel de control
        </h1>
        <p class="mt-1 text-sm text-slate-500">
          Crea documentos y revisa la actividad de tu tintorería desde aquí.
        </p>
      </div>
    </template>

    <div class="py-8">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <section class="mb-10">
          <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
              <p class="text-sm font-semibold text-sky-800">Acceso rápido</p>
              <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">¿Qué quieres crear?</h2>
              <p class="mt-1 text-sm text-slate-500">Empieza una tarea sin tener que buscarla en los menús.</p>
            </div>
            <Link
              :href="route('albaranes.index')"
              class="inline-flex items-center gap-2 text-sm font-semibold text-sky-800 transition hover:text-sky-950"
            >
              Ver todos los albaranes
              <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 12h14m-6-6 6 6-6 6" />
              </svg>
            </Link>
            <Link
              :href="route('facturas.index')"
              class="inline-flex items-center gap-2 text-sm font-semibold text-sky-800 transition hover:text-sky-950"
            >
              Ver todas las facturas
            </Link>
          </div>

          <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <Link
              :href="route('albaranes.create')"
              class="group flex min-h-28 items-center gap-4 rounded-2xl border border-sky-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-sky-300 hover:shadow-lg hover:shadow-sky-100/70"
            >
              <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-800 transition group-hover:bg-sky-100">
                <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                </svg>
              </span>
              <span class="min-w-0 flex-1">
                <span class="block font-semibold text-slate-900">Nuevo albarán</span>
                <span class="mt-1 block text-sm leading-5 text-slate-500">Registrar un servicio</span>
              </span>
              <svg aria-hidden="true" class="h-4 w-4 shrink-0 text-slate-400 transition group-hover:translate-x-1 group-hover:text-sky-800" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 12h14m-6-6 6 6-6 6" />
              </svg>
            </Link>

            <Link
              :href="route('facturas.create')"
              class="group flex min-h-28 items-center gap-4 rounded-2xl border border-indigo-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-300 hover:shadow-lg hover:shadow-indigo-100/70"
            >
              <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700 transition group-hover:bg-indigo-100">
                <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm7 0v5h5M9 13h6m-6 4h6" />
                </svg>
              </span>
              <span class="min-w-0 flex-1">
                <span class="block font-semibold text-slate-900">Nueva factura</span>
                <span class="mt-1 block text-sm leading-5 text-slate-500">Facturar albaranes</span>
              </span>
              <svg aria-hidden="true" class="h-4 w-4 shrink-0 text-slate-400 transition group-hover:translate-x-1 group-hover:text-indigo-700" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 12h14m-6-6 6 6-6 6" />
              </svg>
            </Link>

            <Link
              :href="route('clientes.create')"
              class="group flex min-h-28 items-center gap-4 rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-300 hover:shadow-lg hover:shadow-emerald-100/70"
            >
              <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 transition group-hover:bg-emerald-100">
                <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m18 0v-2a4 4 0 0 0-3-3.87M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-7.87a4 4 0 0 1 0 7.75" />
                </svg>
              </span>
              <span class="min-w-0 flex-1">
                <span class="block font-semibold text-slate-900">Nuevo cliente</span>
                <span class="mt-1 block text-sm leading-5 text-slate-500">Añadir sus datos</span>
              </span>
              <svg aria-hidden="true" class="h-4 w-4 shrink-0 text-slate-400 transition group-hover:translate-x-1 group-hover:text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 12h14m-6-6 6 6-6 6" />
              </svg>
            </Link>

            <Link
              :href="route('productos.create')"
              class="group flex min-h-28 items-center gap-4 rounded-2xl border border-amber-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-amber-300 hover:shadow-lg hover:shadow-amber-100/70"
            >
              <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-700 transition group-hover:bg-amber-100">
                <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Zm0 9 8-4.5M12 12 4 7.5m8 4.5v9" />
                </svg>
              </span>
              <span class="min-w-0 flex-1">
                <span class="block font-semibold text-slate-900">Nuevo producto</span>
                <span class="mt-1 block text-sm leading-5 text-slate-500">Actualizar el catálogo</span>
              </span>
              <svg aria-hidden="true" class="h-4 w-4 shrink-0 text-slate-400 transition group-hover:translate-x-1 group-hover:text-amber-700" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 12h14m-6-6 6 6-6 6" />
              </svg>
            </Link>
          </div>
        </section>

        <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
          <Link :href="route('clientes.index')" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <h3 class="text-sm font-semibold text-slate-500">Clientes</h3>
            <p class="mt-2 text-3xl font-semibold tracking-tight text-slate-900">{{ totalClientes }}</p>
            <p class="mt-1 text-sm text-sky-700">Ver clientes</p>
          </Link>
          <Link :href="route('facturas.index')" class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <h3 class="text-sm font-semibold text-slate-500">Ingresos del mes</h3>
            <p class="mt-2 text-3xl font-semibold tracking-tight text-emerald-700">{{ formatCurrency(ingresosMes) }}</p>
            <p class="mt-1 text-sm text-slate-500">Facturas pagadas · Ver facturas</p>
          </Link>
          <Link :href="route('facturas.index')" class="rounded-2xl border border-rose-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <h3 class="text-sm font-semibold text-slate-500">Facturas pendientes</h3>
            <p class="mt-2 text-3xl font-semibold tracking-tight text-rose-700">{{ facturasPendientes }}</p>
            <p class="mt-1 text-sm text-slate-500">{{ formatCurrency(totalPendiente) }} por cobrar</p>
          </Link>
          <Link :href="route('facturas.index')" class="rounded-2xl border border-sky-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <h3 class="text-sm font-semibold text-slate-500">Facturas este mes</h3>
            <p class="mt-2 text-3xl font-semibold tracking-tight text-slate-900">{{ facturasMes }}</p>
            <p class="mt-1 text-sm text-sky-700">Ver facturas</p>
          </Link>
        </div>

        <!-- Tarjetas de Albaranes -->
        <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
          <Link :href="route('albaranes.index')" class="rounded-2xl border border-amber-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <h3 class="text-sm font-semibold text-slate-500">Albaranes pendientes</h3>
            <p class="mt-2 text-3xl font-semibold tracking-tight text-amber-700">{{ albaranesPendientesCount }}</p>
            <p class="mt-1 text-sm text-slate-500">{{ formatCurrency(albaranesPendientesTotal) }} de valor pendiente</p>
          </Link>
          <Link :href="route('albaranes.index')" class="rounded-2xl border border-sky-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <h3 class="text-sm font-semibold text-slate-500">Albaranes completados este mes</h3>
            <p class="mt-2 text-3xl font-semibold tracking-tight text-sky-700">{{ albaranesCompletadosMes }}</p>
            <p class="mt-1 text-sm text-slate-500">Ver todos los albaranes</p>
          </Link>
        </div>

        <!-- Historial: Últimas facturas -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
          <h3 class="text-lg font-semibold text-gray-700 mb-4">Últimas Facturas</h3>
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Número</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cliente</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <tr v-for="factura in ultimasFacturas" :key="factura.id">
                  <td class="px-6 py-4 whitespace-nowrap">{{ factura.numero }}</td>
                  <td class="px-6 py-4 whitespace-nowrap">{{ factura.cliente.nombre }}</td>
                  <td class="px-6 py-4 whitespace-nowrap">{{ formatDate(factura.fecha) }}</td>
                  <td class="px-6 py-4 whitespace-nowrap">{{ formatCurrency(factura.total) }}</td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span :class="factura.estado === 'pagada' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'" class="rounded-full px-2.5 py-1 text-xs font-semibold">
                      {{ factura.estado === 'pagada' ? 'Pagada' : 'Pendiente' }}
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <Link :href="route('facturas.show', factura.id)" class="mr-3 font-semibold text-sky-700 hover:text-sky-900">
                      Ver
                    </Link>
                    <a :href="route('facturas.pdf', factura.id)" class="font-semibold text-slate-600 hover:text-slate-900">
                      PDF
                    </a>
                  </td>
                </tr>
                <tr v-if="ultimasFacturas.length === 0">
                  <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">
                    Todavía no hay facturas. Puedes crear la primera desde el acceso rápido.
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Gráficos de Ventas -->
        <div id="informes" class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
          <!-- Gráfico de Ventas Diarias -->
          <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Ventas Diarias (Este Mes)</h3>
            <div class="relative h-64">
              <canvas ref="ventasDiariasChart"></canvas>
            </div>
          </div>
          <!-- Gráfico de Ventas Mensuales -->
          <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Ventas Mensuales (Este Año)</h3>
            <div class="relative h-64">
              <canvas ref="ventasMensualesChart"></canvas>
            </div>
          </div>
        </div>

        <!-- Productos más solicitados y Clientes más frecuentes -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
          <!-- Productos más solicitados -->
          <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Productos Más Solicitados</h3>
            <div class="space-y-4">
              <Link
                v-for="(producto, index) in productosMasSolicitados"
                :key="producto.nombre"
                :href="route('productos.index', { search: producto.nombre })"
                class="flex items-center justify-between rounded-lg px-2 py-1 transition hover:bg-slate-50"
              >
                <div class="flex items-center">
                  <span class="text-lg font-medium text-gray-900">{{ index + 1 }}.</span>
                  <span class="ml-2 text-gray-800">{{ producto.nombre }}</span>
                </div>
                <span class="text-gray-600">{{ producto.total_solicitado }} unidades</span>
              </Link>
              <p v-if="productosMasSolicitados.length === 0" class="text-sm text-slate-500">Aún no hay servicios registrados.</p>
            </div>
          </div>
          <!-- Clientes más frecuentes -->
          <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Clientes Más Frecuentes</h3>
            <div class="space-y-4">
              <Link
                v-for="(cliente, index) in clientesMasFrecuentes"
                :key="cliente.id"
                :href="route('clientes.show', cliente.id)"
                class="flex items-center justify-between rounded-lg px-2 py-1 transition hover:bg-slate-50"
              >
                <div class="flex items-center">
                  <span class="text-lg font-medium text-gray-900">{{ index + 1 }}.</span>
                  <span class="ml-2 text-gray-800">{{ cliente.nombre }}</span>
                </div>
                <span class="text-gray-600">{{ cliente.albaranes_count }} albaranes</span>
              </Link>
              <p v-if="clientesMasFrecuentes.length === 0" class="text-sm text-slate-500">Aún no hay clientes registrados.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </SidebarLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import SidebarLayout from '@/Layouts/SidebarLayout.vue';
import { format } from 'date-fns';
import { es } from 'date-fns/locale';
import { onBeforeUnmount, onMounted, ref } from 'vue';
import Chart from 'chart.js/auto';

const props = defineProps({
  totalClientes: Number,
  facturasMes: Number,
  ingresosMes: Number,
  facturasPendientes: Number,
  totalPendiente: Number,
  albaranesPendientesCount: Number,
  albaranesPendientesTotal: Number,
  albaranesCompletadosMes: Number,
  ultimasFacturas: Array,
  ventasDiarias: Array,
  ventasMensuales: Array,
  productosMasSolicitados: Array,
  clientesMasFrecuentes: Array
});

const ventasDiariasChart = ref(null);
const ventasMensualesChart = ref(null);
const charts = [];

onMounted(() => {
  if (!ventasDiariasChart.value || !ventasMensualesChart.value) return;

  const ctxDiario = ventasDiariasChart.value.getContext('2d');
  charts.push(new Chart(ctxDiario, {
    type: 'line',
    data: {
      labels: props.ventasDiarias.map(venta => format(new Date(`${venta.dia}T00:00:00`), 'dd/MM')),
      datasets: [{
        label: 'Ventas pagadas',
        data: props.ventasDiarias.map(venta => venta.total),
        borderColor: '#0284c7',
        backgroundColor: 'rgba(2, 132, 199, 0.12)',
        fill: true,
        tension: 0.35
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
      }
    }
  }));

  const ctxMensual = ventasMensualesChart.value.getContext('2d');
  charts.push(new Chart(ctxMensual, {
    type: 'bar',
    data: {
      labels: props.ventasMensuales.map(venta => {
        const fecha = new Date(2000, venta.mes - 1, 1);
        return format(fecha, 'MMMM', { locale: es });
      }),
      datasets: [{
        label: 'Ventas pagadas',
        data: props.ventasMensuales.map(venta => venta.total),
        backgroundColor: 'rgba(16, 185, 129, 0.65)',
        borderRadius: 6,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
      }
    }
  }));
});

onBeforeUnmount(() => {
  charts.forEach((chart) => chart.destroy());
});

const formatDate = (date) => {
  if (!date) return 'N/A';
  try {
    return format(new Date(date), 'dd/MM/yyyy', { locale: es });
  } catch (error) {
    console.error("Error formatting date:", date, error);
    return date;
  }
};

const formatCurrency = (value) => {
  const numValue = Number(value);
  return (Number.isFinite(numValue) ? numValue : 0).toLocaleString('es-ES', {
    style: 'currency',
    currency: 'EUR',
  });
};
</script> 