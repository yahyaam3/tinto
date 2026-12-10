<template>
    <SidebarLayout>
        <div class="mx-auto max-w-7xl">
                <div class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-white px-3 py-1.5 text-xs font-bold uppercase tracking-wider text-sky-900 shadow-sm">
                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                            Relación con clientes
                        </div>
                        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950">Clientes</h1>
                        <p class="mt-2 text-sm text-slate-600">Consulta y administra los datos de tus clientes.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <a
                            :href="route('clientes.export')"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50"
                        >
                            Descargar CSV
                        </a>
                        <input
                            ref="csvInput"
                            type="file"
                            accept=".csv,text/csv"
                            class="hidden"
                            @change="importCsv"
                        >
                        <button
                            type="button"
                            :disabled="importForm.processing"
                            class="inline-flex items-center justify-center rounded-xl border border-sky-200 bg-white px-4 py-3 text-sm font-semibold text-sky-800 shadow-sm transition hover:bg-sky-50 disabled:opacity-60"
                            @click="csvInput.click()"
                        >
                            {{ importForm.processing ? 'Importando…' : 'Subir CSV' }}
                        </button>
                        <Link
                            :href="route('clientes.create')"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-sky-800 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-900 focus:outline-none focus:ring-4 focus:ring-sky-200"
                        >
                            <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 5v14m-7-7h14" />
                            </svg>
                            Nuevo cliente
                        </Link>
                    </div>
                </div>

                <p v-if="importForm.errors.archivo" class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    {{ importForm.errors.archivo }}
                </p>
                <p class="mb-5 text-xs text-slate-500">
                    El CSV se abre con Excel. Para importar, incluye <strong>nombre</strong>; el teléfono y los demás datos son opcionales. El ID exportado actualiza clientes existentes.
                </p>

                <!-- Filtros -->
                <div class="mb-6 grid grid-cols-1 gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-[minmax(0,1fr)_220px] sm:p-5">
                    <div class="flex-1">
                        <input
                            type="text"
                            v-model="search"
                            placeholder="Buscar clientes..."
                            aria-label="Buscar clientes"
                            class="block w-full rounded-xl border-slate-200 py-3 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-sky-600 focus:ring-4 focus:ring-sky-100"
                        >
                    </div>
                    <div>
                        <select
                            v-model="estado"
                            aria-label="Filtrar clientes por estado"
                            class="block w-full rounded-xl border-slate-200 py-3 text-sm text-slate-700 shadow-sm focus:border-sky-600 focus:ring-4 focus:ring-sky-100"
                        >
                            <option value="todos">Todos los estados</option>
                            <option value="activo">Activo</option>
                            <option value="inactivo">Inactivo</option>
                        </select>
                    </div>
                </div>

                <!-- Tabla Responsive -->
                <ResponsiveTable
                        :columns="columns" 
                        :items="clientes" 
                        :hasActions="true"
                    >
                        <!-- Plantilla para email con valor por defecto -->
                        <template #email="{ item: cliente }">
                            {{ cliente.email || '-' }}
                        </template>
                        
                        <!-- Plantilla para dirección con valor por defecto -->
                        <template #nif="{ item: cliente }">
                            {{ cliente.nif || '-' }}
                        </template>
                        
                        <template #direccion="{ item: cliente }">
                            <span class="block max-w-[180px] truncate" :title="cliente.direccion || null">
                                {{ cliente.direccion || '-' }}
                            </span>
                        </template>
                        
                        <!-- Plantilla para estado con estilo condicional -->
                        <template #estado="{ item: cliente }">
                            <span 
                                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                                :class="{
                                    'bg-green-100 text-green-800': cliente.estado === 'activo',
                                    'bg-red-100 text-red-800': cliente.estado === 'inactivo'
                                }"
                            >
                                {{ cliente.estado }}
                            </span>
                        </template>
                        
                        <!-- Plantilla para las acciones -->
                        <template #actions="{ item: cliente }">
                            <!-- En vista móvil, los botones son más grandes y más fáciles de tocar -->
                            <Link 
                                :href="`/clientes/${cliente.id}/edit`"
                                class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-semibold text-sky-800 transition hover:bg-sky-50"
                            >
                                <svg class="md:hidden w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                Editar
                            </Link>
                            
                            <button
                                @click="eliminarCliente(cliente)"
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
import { Link, router, useForm } from '@inertiajs/vue3';
import SidebarLayout from '@/Layouts/SidebarLayout.vue';
import ResponsiveTable from '@/Components/ResponsiveTable.vue';

const props = defineProps({
    clientes: Object,
    filters: Object
});

const search = ref(props.filters.search || '');
const estado = ref(props.filters.estado || 'todos');
const csvInput = ref(null);
const importForm = useForm({ archivo: null });

// Definición de columnas para la tabla responsiva
const columns = [
    { key: 'nombre', label: 'Nombre' },
    { key: 'email', label: 'Email' },
    { key: 'telefono', label: 'Teléfono' },
    { key: 'nif', label: 'NIF' },
    { key: 'direccion', label: 'Dirección' },
    { key: 'estado', label: 'Estado' }
];

watch([search, estado], ([newSearch, newEstado]) => {
    router.get('/clientes', 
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

const eliminarCliente = (cliente) => {
    if (confirm('¿Estás seguro de que deseas eliminar este cliente?')) {
        router.delete(`/clientes/${cliente.id}`);
    }
};

const importCsv = (event) => {
    const input = event.target;
    importForm.archivo = input.files?.[0] || null;

    if (!importForm.archivo) return;

    importForm.post(route('clientes.import'), {
        forceFormData: true,
        preserveScroll: true,
        onFinish: () => {
            input.value = '';
            importForm.archivo = null;
        },
    });
};
</script> 