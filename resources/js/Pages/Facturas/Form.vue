<template>
    <SidebarLayout>
        <template #header>
            <div class="workspace-heading">
                <div>
                    <p class="workspace-eyebrow">Facturación</p>
                    <h1 class="workspace-title">{{ factura ? 'Editar factura' : 'Nueva factura' }}</h1>
                    <p class="workspace-description">Elige cliente y productos; los importes de factura se muestran sin IVA y el impuesto se suma al final.</p>
                </div>
            </div>
        </template>

        <div class="workspace-page workspace-card">
            <form class="space-y-7" @submit.prevent="submit">
                <!-- Cliente y Fecha -->
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label for="factura-cliente" class="workspace-field-label">Cliente</label>
                        <ClientSearchSelect
                            id="factura-cliente"
                            v-model="form.cliente_id"
                            :clients="clientes"
                            @change="form.clearErrors('cliente_id')"
                        />
                        <p v-if="form.errors.cliente_id" class="mt-1 text-sm text-rose-700">
                            {{ form.errors.cliente_id }}
                        </p>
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
                </div>

                <!-- Estado -->
                <div>
                    <label for="factura-estado" class="workspace-field-label">Estado</label>
                    <select 
                        id="factura-estado"
                        v-model="form.estado"
                        class="workspace-field max-w-sm"
                        required
                    >
                        <option value="pendiente">Pendiente</option>
                        <option value="pagada">Pagada</option>
                    </select>
                </div>

                <!-- Productos -->
                <div>
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="workspace-section-title">Productos</h3>
                        <button 
                            type="button"
                            @click="agregarProducto"
                            class="workspace-button-secondary"
                        >
                            <span aria-hidden="true" class="text-lg leading-none">+</span>
                            Agregar producto
                        </button>
                    </div>

                    <div v-for="(producto, index) in form.productos" :key="index" class="mb-3 grid grid-cols-1 gap-3 rounded-xl border border-slate-200 bg-slate-50/70 p-4 sm:grid-cols-12 sm:items-end">
                        <div class="sm:col-span-6">
                            <label :for="`factura-producto-${index}`" class="workspace-field-label">Producto</label>
                            <select 
                                :id="`factura-producto-${index}`"
                                v-model="producto.producto_id"
                                class="workspace-field"
                                required
                            >
                                <option value="">Seleccionar producto</option>
                                <option v-for="p in productos" :key="p.id" :value="p.id">
                                    {{ p.nombre }} - {{ formatPrice(p.precio) }}€ (IVA incluido)
                                </option>
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label :for="`factura-cantidad-${index}`" class="workspace-field-label">Cantidad</label>
                            <input 
                                :id="`factura-cantidad-${index}`"
                                type="number" 
                                v-model="producto.cantidad"
                                min="1"
                                class="workspace-field"
                                required
                            >
                        </div>
                        <div class="sm:col-span-3">
                            <div class="rounded-lg bg-white px-3 py-2.5 text-sm text-slate-600 shadow-sm">
                                Importe sin IVA: {{ formatPrice(calcularSubtotal(index)) }}€
                            </div>
                        </div>
                        <div class="flex justify-end sm:col-span-1">
                            <button 
                                type="button"
                                @click="eliminarProducto(index)"
                                :aria-label="`Eliminar producto ${index + 1}`"
                                class="inline-flex h-11 w-11 items-center justify-center rounded-xl text-rose-600 transition hover:bg-rose-100 hover:text-rose-800"
                            >
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Totales de la factura -->
                <div class="flex justify-end">
                    <div class="w-full max-w-sm space-y-3 rounded-2xl border border-slate-200 bg-slate-50 p-5 text-sm">
                        <div class="flex justify-between gap-4 text-slate-600">
                            <span>Base imponible (sin IVA)</span>
                            <span class="font-semibold text-slate-900">{{ formatPrice(baseImponible) }}€</span>
                        </div>
                        <div class="flex justify-between gap-4 text-slate-600">
                            <span>IVA (21%)</span>
                            <span class="font-semibold text-slate-900">{{ formatPrice(iva) }}€</span>
                        </div>
                        <div class="flex justify-between gap-4 border-t border-slate-200 pt-3 text-base font-bold text-slate-950">
                            <span>Total (IVA incluido)</span>
                            <span>{{ formatPrice(totalConIva) }}€</span>
                        </div>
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
                        :disabled="processing"
                    >
                        {{ factura ? 'Actualizar' : 'Crear' }} Factura
                    </button>
                </div>
            </form>
        </div>
    </SidebarLayout>
</template>

<script>
import { ref, computed } from 'vue';
import { Link, router, useForm } from '@inertiajs/vue3';
import SidebarLayout from '@/Layouts/SidebarLayout.vue';
import ClientSearchSelect from '@/Components/ClientSearchSelect.vue';

export default {
    components: {
        Link,
        SidebarLayout,
        ClientSearchSelect
    },

    props: {
        factura: Object,
        clientes: Array,
        productos: Array
    },

    setup(props) {
        const form = useForm({
            cliente_id: props.factura?.cliente_id || '',
            fecha: props.factura?.fecha || new Date().toISOString().split('T')[0],
            estado: props.factura?.estado || 'pendiente',
            productos: props.factura?.productos?.map(p => ({
                producto_id: p.id,
                cantidad: p.pivot.cantidad
            })) || []
        });

        const baseImponible = computed(() =>
            form.productos.reduce((sum, _, index) => sum + calcularSubtotal(index), 0)
        );
        const totalConIva = computed(() =>
            form.productos.reduce((sum, _, index) => sum + calcularImporteConIva(index), 0)
        );
        const iva = computed(() => Number((totalConIva.value - baseImponible.value).toFixed(2)));
        const processing = ref(false);

        const agregarProducto = () => {
            form.productos.push({
                producto_id: '',
                cantidad: 1
            });
        };

        const eliminarProducto = (index) => {
            form.productos.splice(index, 1);
        };

        const calcularSubtotal = (index) => {
            const producto = form.productos[index];
            if (!producto.producto_id) return 0;
            
            const importeConIva = calcularImporteConIva(index);
            return Number((importeConIva / 1.21).toFixed(2));
        };

        const calcularImporteConIva = (index) => {
            const producto = form.productos[index];
            if (!producto.producto_id) return 0;

            const productoInfo = props.productos.find(p => p.id === Number(producto.producto_id));
            return productoInfo
                ? Number((Number(productoInfo.precio) * Number(producto.cantidad)).toFixed(2))
                : 0;
        };

        const formatPrice = (price) => {
            return Number(price).toFixed(2);
        };

        const submit = () => {
            if (!form.cliente_id) {
                form.setError('cliente_id', 'Debe seleccionar un cliente');
                return;
            }

            if (form.productos.length === 0) {
                alert('Debe agregar al menos un producto');
                return;
            }

            processing.value = true;
            
            if (props.factura) {
                form.put(`/facturas/${props.factura.id}`, {
                    onSuccess: () => {
                        processing.value = false;
                    },
                    onError: () => {
                        processing.value = false;
                    }
                });
            } else {
                form.post('/facturas', {
                    onSuccess: () => {
                        processing.value = false;
                    },
                    onError: () => {
                        processing.value = false;
                    }
                });
            }
        };

        return {
            form,
            baseImponible,
            iva,
            totalConIva,
            processing,
            agregarProducto,
            eliminarProducto,
            calcularSubtotal,
            calcularImporteConIva,
            formatPrice,
            submit
        };
    }
};
</script> 