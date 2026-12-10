<template>
    <SidebarLayout>
        <template #header>
            <div class="workspace-heading">
                <div>
                    <p class="workspace-eyebrow">Facturación</p>
                    <h1 class="workspace-title">Nueva factura</h1>
                    <p class="workspace-description">Selecciona al cliente y los albaranes pendientes para generar la factura.</p>
                </div>
                <Link
                    href="/facturas"
                    class="workspace-button-secondary"
                >
                    Volver a facturas
                </Link>
            </div>
        </template>

        <div class="workspace-page">
            <div class="workspace-card">
                <form class="space-y-8" @submit.prevent="submit">
                    <!-- Mensajes de error -->
                    <div v-if="Object.keys(form.errors).length" class="rounded-xl border border-rose-200 bg-rose-50 p-4">
                        <div v-for="(error, key) in form.errors" :key="key" class="text-sm font-medium text-rose-700">
                            {{ error }}
                        </div>
                    </div>

                    <!-- Datos del Cliente -->
                    <div>
                        <h3 class="workspace-section-title mb-4">Datos del cliente</h3>
                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                            <div>
                                <label for="factura-cliente" class="workspace-field-label">Cliente</label>
                                <ClientSearchSelect
                                    id="factura-cliente"
                                    v-model="form.cliente_id"
                                    :clients="clientes"
                                    @change="onClienteChange"
                                />
                            </div>
                            <div>
                                <label for="factura-fecha" class="workspace-field-label">Fecha</label>
                                <input
                                    id="factura-fecha"
                                    type="date"
                                    v-model="form.fecha"
                                    class="workspace-field"
                                    required
                                >
                            </div>
                            <div>
                                <label for="factura-vencimiento" class="workspace-field-label">Fecha de vencimiento</label>
                                <input
                                    id="factura-vencimiento"
                                    type="date"
                                    v-model="form.fecha_vencimiento"
                                    class="workspace-field"
                                    required
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Albaranes -->
                    <div>
                        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h3 class="workspace-section-title">Albaranes disponibles para facturar</h3>
                                <p class="mt-1 text-sm text-slate-600">
                                    Selecciona uno o varios albaranes del cliente.
                                </p>
                            </div>
                            <span
                                v-if="form.cliente_id && !cargandoAlbaranes && !errorCargaAlbaranes"
                                class="inline-flex w-fit items-center rounded-full bg-indigo-50 px-3 py-1 text-sm font-semibold text-indigo-800"
                            >
                                {{ albaranesSinFacturar.length }} disponibles
                            </span>
                        </div>
                        <p class="mb-4 text-sm leading-6 text-slate-600">
                            Los precios ya incluyen IVA; en la factura se desglosa sin volver a sumarlo.
                        </p>
                        <div v-if="cargandoAlbaranes" class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-8 text-center text-sm font-medium text-slate-500">
                            Cargando albaranes...
                        </div>
                        <div v-else-if="errorCargaAlbaranes" class="flex flex-col gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-4 text-sm text-rose-800 sm:flex-row sm:items-center sm:justify-between">
                            <p>{{ errorCargaAlbaranes }}</p>
                            <button
                                type="button"
                                class="font-semibold underline underline-offset-2"
                                @click="cargarAlbaranes"
                            >
                                Reintentar
                            </button>
                        </div>
                        <div v-else-if="albaranesSinFacturar.length > 0" class="space-y-3">
                            <div
                                v-for="albaran in albaranesSinFacturar"
                                :key="albaran.id"
                                class="rounded-2xl border bg-white p-4 shadow-sm transition"
                                :class="form.albaran_ids.includes(albaran.id) ? 'border-indigo-400 ring-2 ring-indigo-100' : 'border-slate-200 hover:border-indigo-200'"
                            >
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <input
                                            :id="`albaran-${albaran.id}`"
                                            type="checkbox"
                                            :value="albaran.id"
                                            v-model="form.albaran_ids"
                                            class="mr-2 h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                                        >
                                        <label :for="`albaran-${albaran.id}`" class="cursor-pointer font-semibold text-slate-900">
                                            Albarán #{{ albaran.numero }}
                                        </label>
                                        <span class="ml-2 inline-flex rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-semibold capitalize text-emerald-800">
                                            {{ albaran.estado }}
                                        </span>
                                    </div>
                                    <div class="text-sm font-medium text-slate-600">
                                        Fecha: {{ formatDate(albaran.fecha) }} - Total (IVA incluido): {{ formatPrice(albaran.total) }}€
                                    </div>
                                </div>
                                <div class="mt-3 text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    {{ albaran.productos.length }} productos
                                </div>
                                <!-- Lista de productos -->
                                <div class="mt-2 space-y-1 border-t border-slate-100 pt-3">
                                    <div v-for="producto in albaran.productos" :key="producto.id" class="flex flex-wrap justify-between gap-2 text-sm text-slate-600">
                                        <span>{{ producto.nombre }} × {{ producto.cantidad }}</span>
                                        <span class="font-medium text-slate-800">{{ formatPrice(producto.precio_unitario) }}€ IVA incl.</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-else class="rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 py-8 text-center text-sm text-slate-500">
                            <template v-if="form.cliente_id">
                                <p class="font-semibold text-slate-700">Este cliente no tiene albaranes disponibles para facturar.</p>
                                <p class="mt-1">Comprueba que el albarán sea de este cliente, no esté ya facturado ni archivado y siga pendiente o completado.</p>
                            </template>
                            <template v-else>
                                Selecciona un cliente para ver sus albaranes.
                            </template>
                        </div>
                    </div>

                    <!-- Botones -->
                    <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-100 pt-5 sm:flex-row">
                        <Link
                            href="/facturas"
                            class="workspace-button-secondary"
                        >
                            Cancelar
                        </Link>
                        <button
                            type="submit"
                            class="workspace-button-primary"
                            :disabled="form.processing || form.albaran_ids.length === 0"
                        >
                            <template v-if="form.processing">Creando...</template>
                            <template v-else>
                                Crear factura<span v-if="form.albaran_ids.length" class="ml-1">({{ form.albaran_ids.length }})</span>
                            </template>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </SidebarLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import SidebarLayout from '@/Layouts/SidebarLayout.vue';
import ClientSearchSelect from '@/Components/ClientSearchSelect.vue';

const props = defineProps({
    clientes: Array,
    albaranes: Array
});

const albaranesSinFacturar = ref([]);
const cargandoAlbaranes = ref(false);
const errorCargaAlbaranes = ref('');
let solicitudAlbaranes = null;

const form = useForm({
    cliente_id: '',
    fecha: new Date().toISOString().split('T')[0],
    fecha_vencimiento: new Date(Date.now() + 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0],
    albaran_ids: []
});

const cargarAlbaranes = async () => {
    solicitudAlbaranes?.abort();

    const solicitudActual = new AbortController();
    solicitudAlbaranes = solicitudActual;
    const clienteId = form.cliente_id;

    albaranesSinFacturar.value = [];
    form.albaran_ids = [];
    errorCargaAlbaranes.value = '';

    if (!clienteId) {
        cargandoAlbaranes.value = false;
        solicitudAlbaranes = null;
        return;
    }

    cargandoAlbaranes.value = true;

    try {
        const response = await fetch(`/api/clientes/${clienteId}/albaranes-sin-facturar`, {
            credentials: 'same-origin',
            headers: { Accept: 'application/json' },
            signal: solicitudActual.signal,
        });

        if (!response.ok) {
            throw new Error(`La petición respondió con estado ${response.status}`);
        }

        const data = await response.json();
        if (!Array.isArray(data)) {
            throw new Error('La respuesta de albaranes no tiene el formato esperado');
        }

        if (solicitudAlbaranes === solicitudActual) {
            albaranesSinFacturar.value = data;
        }
    } catch (error) {
        if (error.name !== 'AbortError' && solicitudAlbaranes === solicitudActual) {
            errorCargaAlbaranes.value = 'No se pudieron cargar los albaranes. Comprueba la conexión e inténtalo de nuevo.';
        }
    } finally {
        if (solicitudAlbaranes === solicitudActual) {
            cargandoAlbaranes.value = false;
            solicitudAlbaranes = null;
        }
    }
};

const onClienteChange = () => {
    form.clearErrors('cliente_id');
    cargarAlbaranes();
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString();
};

const formatPrice = (price) => {
    return Number(price).toFixed(2);
};

const submit = () => {
    if (!form.cliente_id) {
        form.setError('cliente_id', 'Debe seleccionar un cliente');
        return;
    }

    if (!form.fecha) {
        form.setError('fecha', 'Debe seleccionar una fecha');
        return;
    }

    if (!form.fecha_vencimiento) {
        form.setError('fecha_vencimiento', 'Debe seleccionar una fecha de vencimiento');
        return;
    }

    if (form.albaran_ids.length === 0) {
        form.setError('albaran_ids', 'Debe seleccionar al menos un albarán');
        return;
    }

    form.post('/facturas', {
        onSuccess: () => {
            // La redirección se maneja automáticamente por el backend
        },
        onError: (errors) => {
            console.error('Errores:', errors);
        }
    });
};
</script> 