<template>
    <SidebarLayout>
        <div class="mx-auto max-w-7xl">
            <div class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-white px-3 py-1.5 text-xs font-bold uppercase tracking-wider text-sky-900 shadow-sm">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Facturación
                    </div>
                    <h1 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950">Facturas</h1>
                    <p class="mt-2 text-sm text-slate-600">Consulta, gestiona y descarga tus facturas.</p>
                </div>
                <Link
                    href="/facturas/create"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-sky-800 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-900 focus:outline-none focus:ring-4 focus:ring-sky-200"
                >
                    <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 5v14m-7-7h14" />
                    </svg>
                    Nueva factura
                </Link>
            </div>

            <div class="mb-6 grid grid-cols-1 gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-[minmax(0,1fr)_220px] sm:p-5">
                <div class="flex-1">
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Buscar por cliente..."
                        aria-label="Buscar facturas por cliente"
                        class="block w-full rounded-xl border-slate-200 py-3 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-sky-600 focus:ring-4 focus:ring-sky-100"
                        @input="debouncedSearch"
                    >
                </div>
                <select
                    v-model="estado"
                    aria-label="Filtrar facturas por estado"
                    class="block w-full rounded-xl border-slate-200 py-3 text-sm text-slate-700 shadow-sm focus:border-sky-600 focus:ring-4 focus:ring-sky-100"
                    @change="filtrar"
                >
                    <option value="todos">Todos los estados</option>
                    <option value="pendiente">Pendiente</option>
                    <option value="pagada">Pagada</option>
                </select>
            </div>

                <!-- Tabla Responsive -->
                <ResponsiveTable 
                    :columns="columns" 
                    :items="facturas" 
                    :hasActions="true"
                >
                    <!-- Plantillas para las celdas personalizadas -->
                    <template #fecha="{ item: factura }">
                        {{ formatDate(factura.fecha) }}
                    </template>
                    
                    <template #total="{ item: factura }">
                        {{ formatPrice(factura.total) }}€
                    </template>
                    
                    <template #estado="{ item: factura }">
                        <span :class="estadoClase(factura.estado)" class="px-2 py-1 text-xs rounded-full">
                            {{ factura.estado }}
                        </span>
                    </template>
                    
                    <!-- Plantilla para las acciones -->
                    <template #actions="{ item: factura }">
                        <!-- En vista móvil, los botones son más grandes y más fáciles de tocar -->
                        <a
                            :href="route('facturas.pdf', factura.id)"
                            class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-semibold text-sky-800 transition hover:bg-sky-50"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            <svg class="md:hidden w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            PDF
                        </a>
                        
                        <button 
                            v-if="factura.estado === 'pendiente'" 
                            @click="marcarComoPagada(factura)"
                            class="mt-2 inline-flex items-center rounded-lg px-3 py-2 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-50 md:mt-0"
                        >
                            <svg class="md:hidden w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Pagada
                        </button>
                    </template>
                </ResponsiveTable>

        </div>
    </SidebarLayout>
</template>

<script>
import { ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import SidebarLayout from '@/Layouts/SidebarLayout.vue';
import ResponsiveTable from '@/Components/ResponsiveTable.vue';
import debounce from 'lodash/debounce';

export default {
    components: {
        Link,
        SidebarLayout,
        ResponsiveTable
    },

    props: {
        facturas: Object,
        filters: Object
    },

    setup(props) {
        const search = ref(props.filters.search || '');
        const estado = ref(props.filters.estado || 'todos');
        
        // Definición de columnas para la tabla responsiva
        const columns = [
            { key: 'numero', label: 'Nº Factura' },
            { key: 'cliente.nombre', label: 'Cliente' },
            { key: 'fecha', label: 'Fecha' },
            { key: 'total', label: 'Total (IVA incluido)' },
            { key: 'estado', label: 'Estado' }
        ];

        const debouncedSearch = debounce(() => {
            router.get('/facturas', { search: search.value, estado: estado.value }, {
                preserveState: true,
                replace: true
            });
        }, 300);

        const filtrar = () => {
            router.get('/facturas', { search: search.value, estado: estado.value }, {
                preserveState: true,
                replace: true
            });
        };

        const marcarComoPagada = (factura) => {
            if (confirm(`¿Marcar la factura #${factura.numero} como pagada?`)) {
                router.patch(route('facturas.marcarPagada', factura.id), {}, {
                    preserveScroll: true, // Mantiene la posición de scroll
                    onSuccess: () => {
                        // Opcional: podrías mostrar una notificación local si no quieres depender solo del flash
                    },
                    onError: (errors) => {
                        console.error('Error al marcar como pagada:', errors);
                        alert('Hubo un error al marcar la factura como pagada.');
                    }
                });
            }
        };

        const formatDate = (date) => {
            return new Date(date).toLocaleDateString();
        };

        const formatPrice = (price) => {
            return Number(price).toFixed(2);
        };

        const estadoClase = (estado) => {
            return {
                'pendiente': 'bg-yellow-100 text-yellow-800',
                'pagada': 'bg-green-100 text-green-800'
            }[estado] || 'bg-gray-100 text-gray-800';
        };

        return {
            search,
            estado,
            columns,
            debouncedSearch,
            filtrar,
            marcarComoPagada,
            formatDate,
            formatPrice,
            estadoClase
        };
    }
};
</script> 