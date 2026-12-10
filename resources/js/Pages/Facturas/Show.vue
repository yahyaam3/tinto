<template>
    <SidebarLayout>
        <template #header>
            <div class="workspace-heading">
                <div>
                    <p class="workspace-eyebrow">Detalle de factura</p>
                    <h1 class="workspace-title">Factura {{ factura.numero }}</h1>
                    <p class="workspace-description">Consulta los importes y descarga el documento. Las facturas expedidas no se pueden editar ni eliminar.</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <Link
                        :href="`/facturas/${factura.id}/pdf`"
                        class="workspace-button-primary"
                    >
                        Descargar PDF
                    </Link>
                </div>
            </div>
        </template>

        <div class="workspace-page workspace-card">
            <!-- Información de la factura -->
            <div class="grid grid-cols-1 gap-6 mb-6 md:grid-cols-2">
                <div>
                    <h3 class="workspace-section-title mb-4">Información de la factura</h3>
                    <dl class="grid grid-cols-1 gap-2">
                        <div class="flex justify-between gap-4 border-b border-slate-100 py-3">
                            <dt class="font-medium text-slate-500">Número:</dt>
                            <dd class="font-medium text-slate-900">{{ factura.numero }}</dd>
                        </div>
                        <div class="flex justify-between gap-4 border-b border-slate-100 py-3">
                            <dt class="font-medium text-slate-500">Fecha:</dt>
                            <dd class="font-medium text-slate-900">{{ formatDate(factura.fecha) }}</dd>
                        </div>
                        <div class="flex justify-between gap-4 border-b border-slate-100 py-3">
                            <dt class="font-medium text-slate-500">Estado:</dt>
                            <dd>
                                <span :class="estadoClase(factura.estado)" class="px-2 py-1 text-xs rounded-full">
                                    {{ factura.estado }}
                                </span>
                            </dd>
                        </div>
                    </dl>
                </div>

                <div>
                    <h3 class="workspace-section-title mb-4">Información del cliente</h3>
                    <dl class="grid grid-cols-1 gap-2">
                        <div class="flex justify-between gap-4 border-b border-slate-100 py-3">
                            <dt class="font-medium text-slate-500">Nombre:</dt>
                            <dd class="font-medium text-slate-900">{{ factura.cliente.nombre }}</dd>
                        </div>
                        <div class="flex justify-between gap-4 border-b border-slate-100 py-3" v-if="factura.cliente.email">
                            <dt class="font-medium text-slate-500">Email:</dt>
                            <dd class="font-medium text-slate-900">{{ factura.cliente.email }}</dd>
                        </div>
                        <div class="flex justify-between gap-4 border-b border-slate-100 py-3" v-if="factura.cliente.telefono">
                            <dt class="font-medium text-slate-500">Teléfono:</dt>
                            <dd class="font-medium text-slate-900">{{ factura.cliente.telefono }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Productos -->
            <div class="mb-6">
                <h3 class="workspace-section-title mb-4">Productos</h3>
                <div class="overflow-x-auto rounded-2xl border border-slate-200">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50/80">
                            <tr>
                                <th class="px-5 py-4 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    Producto
                                </th>
                                <th class="px-5 py-4 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    Cantidad
                                </th>
                                <th class="px-5 py-4 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    Precio Unitario (sin IVA)
                                </th>
                                <th class="px-5 py-4 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    Subtotal (sin IVA)
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            <tr v-for="producto in factura.productos" :key="producto.id">
                                <td class="px-5 py-4 text-sm text-slate-700">
                                    {{ producto.nombre }}
                                </td>
                                <td class="px-5 py-4 text-sm text-slate-700">
                                    {{ producto.pivot.cantidad }}
                                </td>
                                <td class="px-5 py-4 text-sm text-slate-700">
                                    {{ formatPrice(producto.pivot.precio_unitario) }}€
                                </td>
                                <td class="px-5 py-4 text-sm font-semibold text-slate-900">
                                    {{ formatPrice(producto.pivot.subtotal) }}€
                                </td>
                            </tr>
                        </tbody>
                        <tfoot class="bg-slate-50/70">
                            <tr>
                                <td colspan="3" class="px-5 py-3 text-right font-medium text-slate-600">Base imponible (sin IVA):</td>
                                <td class="px-5 py-3 whitespace-nowrap text-slate-800">{{ formatPrice(factura.subtotal) }}€</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="px-5 py-3 text-right font-medium text-slate-600">IVA (21%):</td>
                                <td class="px-5 py-3 whitespace-nowrap text-slate-800">{{ formatPrice(factura.iva) }}€</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="px-5 py-4 text-right font-bold text-slate-950">Total (IVA incluido):</td>
                                <td class="px-5 py-4 whitespace-nowrap font-bold text-slate-950">{{ formatPrice(factura.total) }}€</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Botón Volver -->
            <div class="flex justify-end">
                <Link
                    href="/facturas"
                    class="workspace-button-secondary"
                >
                    Volver a Facturas
                </Link>
            </div>
        </div>
    </SidebarLayout>
</template>

<script>
import { Link } from '@inertiajs/vue3';
import SidebarLayout from '@/Layouts/SidebarLayout.vue';

export default {
    components: {
        Link,
        SidebarLayout
    },

    props: {
        factura: Object
    },

    setup() {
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
            formatDate,
            formatPrice,
            estadoClase
        };
    }
};
</script> 