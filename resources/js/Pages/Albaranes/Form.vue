<template>
    <SidebarLayout>
        <template #header>
            <div class="workspace-heading">
                <div>
                    <p class="workspace-eyebrow">Seguimiento de pedidos</p>
                    <h1 class="workspace-title">{{ albaran ? 'Editar albarán' : 'Nuevo albarán' }}</h1>
                    <p class="workspace-description">Añade el cliente, los productos y las cantidades del pedido.</p>
                </div>
            </div>
        </template>

        <div class="workspace-page">
            <div class="workspace-card">
                <form @submit.prevent="submit" class="space-y-6">
                    <!-- Cliente -->
                    <div>
                        <label for="cliente_id" class="workspace-field-label">Cliente</label>
                        <ClientSearchSelect
                            id="cliente_id"
                            v-model="form.cliente_id"
                            :clients="clientes"
                            @change="form.clearErrors('cliente_id')"
                        />
                        <div v-if="form.errors.cliente_id" class="mt-1 text-sm font-medium text-rose-600">
                            {{ form.errors.cliente_id }}
                        </div>
                    </div>

                    <!-- Fecha -->
                    <div>
                        <label for="fecha" class="workspace-field-label">Fecha</label>
                        <input type="date" 
                               id="fecha" 
                               v-model="form.fecha"
                               class="workspace-field">
                        <div v-if="form.errors.fecha" class="mt-1 text-sm font-medium text-rose-600">
                            {{ form.errors.fecha }}
                        </div>
                    </div>

                    <!-- Estado -->
                    <div>
                        <label for="estado" class="workspace-field-label">Estado</label>
                        <select id="estado" 
                                v-model="form.estado"
                                class="workspace-field"
                                required>
                            <option value="pendiente">Pendiente</option>
                            <option value="completado">Completado</option>
                        </select>
                        <div v-if="form.errors.estado" class="mt-1 text-sm font-medium text-rose-600">
                            {{ form.errors.estado }}
                        </div>
                    </div>

                    <!-- Productos -->
                    <div>
                        <label class="workspace-field-label mb-3">Productos</label>
                        <div class="space-y-4">
                            <div v-for="(producto, index) in form.productos" :key="index" class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-slate-50/70 p-4 sm:flex-row sm:items-end">
                                <div class="flex-1">
                                    <!-- Toggle entre búsqueda y desplegable -->
                                    <div class="flex items-center mb-2">
                                        <button 
                                            type="button" 
                                            @click="toggleSearchMode(index)"
                                            class="text-sm font-semibold text-sky-800 transition hover:text-sky-950">
                                            {{ searchMode[index] ? 'Usar lista desplegable' : 'Usar buscador' }}
                                        </button>
                                    </div>

                                    <!-- Buscador con autocompletado -->
                                    <div v-if="searchMode[index]" class="relative">
                                        <input
                                            type="text"
                                            v-model="searchQueries[index]"
                                            @input="() => buscarProductos(index)"
                                            placeholder="Buscar producto por número o nombre..."
                                            class="workspace-field"
                                        />
                                        <!-- Resultados de búsqueda -->
                                        <div v-if="searchResults[index].length > 0" 
                                             class="absolute z-10 mt-2 max-h-60 w-full overflow-auto rounded-xl border border-slate-200 bg-white py-1 text-base shadow-xl">
                                            <div v-for="result in searchResults[index]" 
                                                 :key="result.id"
                                                 @click="seleccionarProducto(result, index)"
                                                 class="cursor-pointer px-4 py-2 text-sm text-slate-700 transition hover:bg-sky-50 hover:text-sky-900">
                                                #{{ result.id }} - {{ result.nombre }} - {{ formatPrice(result.precio) }}€ (IVA incl.)
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Selector desplegable -->
                                    <select v-else
                                            v-model="form.productos[index].producto_id"
                                            class="workspace-field"
                                            required>
                                        <option value="">Seleccionar producto</option>
                                        <option v-for="p in productos" :key="p.id" :value="p.id">
                                            #{{ p.id }} - {{ p.nombre }} - {{ formatPrice(p.precio) }}€ (IVA incl.)
                                        </option>
                                    </select>
                                    <p v-if="form.errors[`productos.${index}.producto_id`]" class="mt-1 text-sm text-rose-700">
                                        {{ form.errors[`productos.${index}.producto_id`] }}
                                    </p>
                                </div>
                                <div class="w-full sm:w-32">
                                    <input type="number" 
                                           v-model="producto.cantidad"
                                           min="1"
                                           placeholder="Cantidad"
                                           aria-label="Cantidad"
                                           class="workspace-field"
                                           required>
                                    <p v-if="form.errors[`productos.${index}.cantidad`]" class="mt-1 text-sm text-rose-700">
                                        {{ form.errors[`productos.${index}.cantidad`] }}
                                    </p>
                                </div>
                                <button type="button" 
                                        @click="eliminarProducto(index)"
                                        aria-label="Eliminar producto"
                                        class="inline-flex h-11 w-11 shrink-0 items-center justify-center self-end rounded-xl text-rose-600 transition hover:bg-rose-100 hover:text-rose-800 sm:self-auto">
                                    <svg aria-hidden="true" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <p v-if="form.errors.productos" class="mt-2 text-sm text-rose-700">
                            {{ form.errors.productos }}
                        </p>
                        <button type="button" 
                                @click="agregarProducto"
                                class="workspace-button-secondary mt-4">
                            Agregar Producto
                        </button>
                    </div>

                    <!-- Observaciones -->
                    <div>
                        <label for="observaciones" class="workspace-field-label">Observaciones</label>
                        <textarea id="observaciones"
                                  v-model="form.notas"
                                  rows="3"
                                  class="workspace-field"></textarea>
                    </div>

                    <!-- Total -->
                    <div class="rounded-xl border border-emerald-100 bg-emerald-50/70 p-4">
                        <div class="flex flex-col justify-between gap-2 text-sm sm:flex-row sm:items-center">
                            <span class="font-medium text-slate-600">Total del albarán (IVA incluido)</span>
                            <span class="text-2xl font-bold tracking-tight text-slate-950">{{ formatPrice(calcularTotal()) }}€</span>
                        </div>
                    </div>

                    <!-- Botones -->
                    <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-100 pt-5 sm:flex-row">
                        <Link href="/albaranes" class="workspace-button-secondary">
                            Cancelar
                        </Link>
                        <button type="submit" 
                                class="workspace-button-primary"
                                :disabled="form.processing">
                            {{ albaran ? 'Actualizar' : 'Crear' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </SidebarLayout>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import SidebarLayout from '@/Layouts/SidebarLayout.vue';
import ClientSearchSelect from '@/Components/ClientSearchSelect.vue';

const props = defineProps({
    albaran: {
        type: Object,
        default: null
    },
    clientes: {
        type: Array,
        required: true
    },
    productos: {
        type: Array,
        required: true
    }
});

const initialProductos = (props.albaran?.productos || []).map(producto => ({
    producto_id: Number(producto.id),
    cantidad: Number(producto.pivot?.cantidad || 1)
}));

const form = useForm({
    cliente_id: props.albaran?.cliente_id || '',
    fecha: props.albaran?.fecha || new Date().toISOString().split('T')[0],
    estado: props.albaran?.estado || 'pendiente',
    productos: initialProductos,
    notas: props.albaran?.notas || ''
});

const searchQueries = ref(initialProductos.map(producto => {
    const info = props.productos.find(item => Number(item.id) === producto.producto_id);
    return info ? `#${info.id} - ${info.nombre}` : '';
}));
const searchResults = ref(initialProductos.map(() => []));
const searchMode = ref(initialProductos.map(() => false));

const buscarProductos = (index) => {
    const query = searchQueries.value[index]?.trim().toLowerCase();
    if (!query) {
        searchResults.value[index] = [];
        return;
    }

    const numberQuery = query.replace(/^#/, '').split(/[\s-]/, 1)[0];

    searchResults.value[index] = props.productos.filter(producto =>
        (numberQuery && producto.id.toString().includes(numberQuery)) ||
        producto.nombre.toLowerCase().includes(query)
    ).slice(0, 10);
};

const seleccionarProducto = (producto, index) => {
    form.productos[index].producto_id = producto.id;
    searchQueries.value[index] = `#${producto.id} - ${producto.nombre}`;
    searchResults.value[index] = [];
};

const agregarProducto = () => {
    form.productos.push({
        producto_id: '',
        cantidad: 1
    });
    searchQueries.value.push('');
    searchResults.value.push([]);
    searchMode.value.push(true);
};

const eliminarProducto = (index) => {
    form.productos.splice(index, 1);
    searchQueries.value.splice(index, 1);
    searchResults.value.splice(index, 1);
    searchMode.value.splice(index, 1);
};

const toggleSearchMode = (index) => {
    searchMode.value[index] = !searchMode.value[index];
};

const calcularTotal = () => {
    return form.productos.reduce((total, item) => {
        const producto = props.productos.find(p => Number(p.id) === Number(item.producto_id));
        return total + (producto ? Number(producto.precio) * Number(item.cantidad) : 0);
    }, 0);
};

const formatPrice = (price) => {
    return new Intl.NumberFormat('es-ES', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(price);
};

const submit = () => {
    if (!form.cliente_id) {
        form.setError('cliente_id', 'Debe seleccionar un cliente');
        return;
    }

    if (form.productos.length === 0) {
        form.setError('productos', 'Añade al menos un producto');
        return;
    }

    if (props.albaran) {
        form.put(`/albaranes/${props.albaran.id}`);
    } else {
        form.post('/albaranes');
    }
};
</script> 