<template>
    <SidebarLayout>
        <div class="mx-auto max-w-7xl">
                <div class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-white px-3 py-1.5 text-xs font-bold uppercase tracking-wider text-sky-900 shadow-sm">
                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                            Seguimiento de pedidos
                        </div>
                        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950">Albaranes</h1>
                        <p class="mt-2 text-sm text-slate-600">Crea pedidos y sigue su estado hasta la entrega.</p>
                    </div>
                    <Link 
                        href="/albaranes/create"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-sky-800 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-900 focus:outline-none focus:ring-4 focus:ring-sky-200"
                    >
                        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 5v14m-7-7h14" />
                        </svg>
                        Nuevo albarán
                    </Link>
                </div>

                <!-- Filtros -->
                <div class="mb-6 grid grid-cols-1 gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-[minmax(0,1fr)_220px] sm:p-5">
                    <div class="flex-1">
                        <input
                            type="text"
                            v-model="search"
                            placeholder="Buscar albaranes..."
                            aria-label="Buscar albaranes"
                            class="block w-full rounded-xl border-slate-200 py-3 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-sky-600 focus:ring-4 focus:ring-sky-100"
                        >
                    </div>
                    <div>
                        <select
                            v-model="estado"
                            aria-label="Filtrar albaranes por estado"
                            class="block w-full rounded-xl border-slate-200 py-3 text-sm text-slate-700 shadow-sm focus:border-sky-600 focus:ring-4 focus:ring-sky-100"
                        >
                            <option value="todos">Todos los estados</option>
                            <option value="pendiente">Pendiente</option>
                            <option value="completado">Completado</option>
                        </select>
                    </div>
                </div>

                <ResponsiveTable 
                    :columns="columns" 
                    :items="albaranes" 
                    :hasActions="true"
                >
                    <!-- Plantillas para las celdas personalizadas -->
                    <template #productos="{ item: albaran }">
                        <div v-for="producto in albaran.productos" :key="producto.id" class="text-sm">
                            {{ producto.cantidad }}x {{ producto.nombre }} 
                            <span class="text-gray-500">
                                ({{ formatPrice(producto.pivot.precio_unitario) }}€ IVA incl.)
                            </span>
                        </div>
                    </template>
                    
                    <template #estado="{ item: albaran }">
                        <span 
                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                            :class="{
                                'bg-yellow-100 text-yellow-800': albaran.estado === 'pendiente',
                                'bg-green-100 text-green-800': albaran.estado === 'completado',
                                'bg-indigo-100 text-indigo-800': albaran.estado === 'facturado'
                            }"
                        >
                            {{ albaran.estado }}
                        </span>
                    </template>
                    
                    <template #total="{ item: albaran }">
                        {{ formatPrice(albaran.total) }}€
                    </template>
                    
                    <template #fecha="{ item: albaran }">
                        {{ formatDate(albaran.fecha) }}
                    </template>
                    
                    <!-- Plantilla para las acciones -->
                    <template #actions="{ item: albaran }">
                        <!-- En vista móvil, los botones son más grandes y más fáciles de tocar -->
                        <Link 
                            :href="`/albaranes/${albaran.id}/edit`"
                            class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-semibold text-sky-800 transition hover:bg-sky-50"
                        >
                            <svg class="md:hidden w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            Editar
                        </Link>
                        
                        <button
                            v-if="albaran.estado === 'pendiente'" 
                            @click="marcarComoCompletado(albaran)"
                            class="mt-2 inline-flex items-center rounded-lg px-3 py-2 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-50 md:mt-0"
                        >
                            <svg class="md:hidden w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Completado
                        </button>
                        
                        <a
                            :href="route('albaranes.pdf', albaran.id)"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-2 inline-flex items-center rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 md:mt-0"
                        >
                            <svg class="md:hidden w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                            PDF A5
                        </a>
                        
                        <button
                            @click="eliminarAlbaran(albaran)"
                            class="mt-2 inline-flex items-center rounded-lg px-3 py-2 text-sm font-semibold text-rose-700 transition hover:bg-rose-50 md:mt-0"
                        >
                            <svg class="md:hidden w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            Eliminar
                        </button>
                    </template>
                </ResponsiveTable>
        </div>
    </SidebarLayout>
</template>

<script setup>
import { ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import SidebarLayout from '@/Layouts/SidebarLayout.vue';
import ResponsiveTable from '@/Components/ResponsiveTable.vue';

const props = defineProps({
    albaranes: Object,
    filters: Object
});

const search = ref(props.filters.search || '');
const estado = ref(props.filters.estado || 'todos');

// Definición de columnas para la tabla responsiva
const columns = [
    { key: 'numero', label: 'Nº Albarán' },
    { key: 'cliente.nombre', label: 'Cliente' },
    { key: 'fecha', label: 'Fecha' },
    { key: 'productos', label: 'Productos' },
    { key: 'total', label: 'Total (IVA incluido)' },
    { key: 'estado', label: 'Estado' }
];

watch([search, estado], ([newSearch, newEstado]) => {
    router.get('/albaranes', 
        { 
            search: newSearch, 
            estado: newEstado 
        }, 
        { 
            preserveState: true,
            preserveScroll: true,
            replace: true
        }
    );
});

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('es-ES');
};

const formatPrice = (price) => {
    return Number(price).toFixed(2);
};

const marcarComoCompletado = (albaran) => {
    if (confirm(`¿Marcar el albarán #${albaran.numero} como completado?`)) {
        router.patch(route('albaranes.marcarCompletado', albaran.id), {}, {
            preserveScroll: true,
            onSuccess: () => { },
            onError: (errors) => {
                console.error('Error al marcar como completado:', errors);
                alert('Hubo un error al marcar el albarán como completado.');
            }
        });
    }
};

const eliminarAlbaran = (albaran) => {
    if (confirm('¿Estás seguro de que deseas eliminar este albarán?')) {
        router.delete(`/albaranes/${albaran.id}`);
    }
};
</script> 