<template>
    <SidebarLayout>
        <div class="py-8">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-white px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-sky-900 shadow-sm">
                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                            Catálogo público
                        </div>
                        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950">Productos</h1>
                        <p class="mt-2 text-sm text-slate-600">
                            Busca por número o nombre. Los precios mostrados incluyen IVA.
                        </p>
                    </div>

                    <div v-if="props.canManage" class="flex flex-wrap items-center gap-2">
                        <a
                            :href="route('productos.export')"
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
                            :href="route('productos.create')"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-sky-800 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-900 focus:outline-none focus:ring-4 focus:ring-sky-200"
                        >
                            <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 5v14m-7-7h14" />
                            </svg>
                            Nuevo producto
                        </Link>
                    </div>
                    <Link
                        v-else
                        :href="route('login')"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-sky-200 bg-white px-5 py-3 text-sm font-semibold text-sky-900 shadow-sm transition hover:bg-sky-50 focus:outline-none focus:ring-4 focus:ring-sky-100"
                    >
                        <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 10V7a5 5 0 0 1 10 0v3m-11 0h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2Zm5 4v4" />
                        </svg>
                        Acceder para gestionar
                    </Link>
                </div>

                <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <label for="product-search" class="mb-2 block text-sm font-medium text-slate-700">
                        Buscar en el catálogo
                    </label>
                    <div class="relative">
                        <svg aria-hidden="true" class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="11" cy="11" r="7" stroke-width="1.8" />
                            <path stroke-linecap="round" stroke-width="1.8" d="m16 16 4 4" />
                        </svg>
                        <input
                            id="product-search"
                            type="search"
                            v-model="search"
                            placeholder="Ej.: limpieza de abrigo o número de producto"
                            class="block w-full rounded-xl border-slate-200 py-3 pl-11 pr-4 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-sky-600 focus:ring-4 focus:ring-sky-100"
                        >
                    </div>
                </div>

                <p v-if="importForm.errors.archivo" class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    {{ importForm.errors.archivo }}
                </p>
                <p v-if="props.canManage" class="mb-5 text-xs text-slate-500">
                    El CSV se abre con Excel. Para importar, usa las columnas <strong>nombre</strong> y <strong>precio</strong>; el ID exportado permite actualizar productos existentes.
                </p>

                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <ResponsiveTable
                        :columns="columns"
                        :items="productos"
                        :hasActions="props.canManage"
                    >
                        <template #precio="{ item: producto }">
                            <span class="font-semibold text-slate-800">{{ formatPrice(producto.precio) }} €</span>
                        </template>

                        <template #actions="{ item: producto }">
                            <Link
                                :href="`/productos/${producto.id}/edit`"
                                class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium text-sky-800 transition hover:bg-sky-50"
                            >
                                Editar
                            </Link>
                            <button
                                @click="eliminarProducto(producto)"
                                class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium text-rose-700 transition hover:bg-rose-50"
                            >
                                Eliminar
                            </button>
                        </template>
                    </ResponsiveTable>
                </div>
            </div>
        </div>
    </SidebarLayout>
</template>

<script setup>
import { ref, watch } from 'vue';
import { Link, router, useForm } from '@inertiajs/vue3';
import SidebarLayout from '@/Layouts/SidebarLayout.vue';
import ResponsiveTable from '@/Components/ResponsiveTable.vue';

const props = defineProps({
    productos: Object,
    filters: Object,
    canManage: Boolean,
});

const search = ref(props.filters.search || '');
const csvInput = ref(null);
const importForm = useForm({ archivo: null });

// Definición de columnas para la tabla responsiva
const columns = [
    { key: 'id', label: 'N.º producto' },
    { key: 'nombre', label: 'Nombre' },
    { key: 'precio', label: 'Precio (IVA incl.)' }
];

watch(search, (newSearch) => {
    router.get('/productos', 
        { search: newSearch }, 
        { 
            preserveState: true,
            preserveScroll: true,
            replace: true
        }
    );
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('es-ES', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    }).format(Number(price));
};

const eliminarProducto = (producto) => {
    if (confirm('¿Estás seguro de que deseas eliminar este producto?')) {
        router.delete(`/productos/${producto.id}`);
    }
};

const importCsv = (event) => {
    const input = event.target;
    importForm.archivo = input.files?.[0] || null;

    if (!importForm.archivo) return;

    importForm.post(route('productos.import'), {
        forceFormData: true,
        preserveScroll: true,
        onFinish: () => {
            input.value = '';
            importForm.archivo = null;
        },
    });
};
</script> 