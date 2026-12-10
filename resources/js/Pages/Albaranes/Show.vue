<template>
    <SidebarLayout>
        <template #header>
            <div class="workspace-heading">
                <div>
                    <p class="workspace-eyebrow">Detalle del pedido</p>
                    <h1 class="workspace-title">Albarán {{ albaran.numero }}</h1>
                    <p class="workspace-description">Fecha: {{ formatDate(albaran.fecha) }}</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a :href="route('albaranes.pdf', albaran.id)"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="workspace-button-secondary">
                        <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        PDF A5
                    </a>
                    <Link :href="route('albaranes.edit', albaran.id)" class="workspace-button-primary">
                        Editar albarán
                    </Link>
                </div>
            </div>
        </template>

        <div class="workspace-page workspace-card">
            <!-- Estado -->
            <div class="mb-6">
                <span :class="{
                    'inline-flex items-center rounded-full px-3 py-1.5 text-sm font-semibold': true,
                    'bg-amber-100 text-amber-800': albaran.estado === 'pendiente',
                    'bg-blue-100 text-blue-800': albaran.estado === 'en_proceso',
                    'bg-emerald-100 text-emerald-800': albaran.estado === 'completado',
                    'bg-violet-100 text-violet-800': albaran.estado === 'entregado'
                }">
                    {{ formatEstado(albaran.estado) }}
                </span>
            </div>

            <!-- Información del Cliente -->
            <div class="mb-8 rounded-2xl border border-slate-200 bg-slate-50/70 p-5">
                <h3 class="workspace-section-title mb-4">Información del cliente</h3>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Nombre</p>
                        <p class="mt-1 font-semibold text-slate-900">{{ albaran.cliente.nombre }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-slate-500">Teléfono</p>
                        <p class="mt-1 font-semibold text-slate-900">{{ albaran.cliente.telefono }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-slate-500">Email</p>
                        <p class="mt-1 font-semibold text-slate-900">{{ albaran.cliente.email || '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-slate-500">Dirección</p>
                        <p class="mt-1 font-semibold text-slate-900">{{ albaran.cliente.direccion || '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Productos -->
            <div class="mb-8">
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
                                    Precio Unitario (IVA incluido)
                                </th>
                                <th class="px-5 py-4 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    Subtotal (IVA incluido)
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            <tr v-for="producto in albaran.productos" :key="producto.id" class="hover:bg-slate-50/70">
                                <td class="px-5 py-4 text-sm font-medium text-slate-900">{{ producto.nombre }}</td>
                                <td class="px-5 py-4 text-sm text-slate-700">{{ producto.pivot.cantidad }}</td>
                                <td class="px-5 py-4 text-sm text-slate-700">{{ formatPrice(producto.pivot.precio_unitario) }}€</td>
                                <td class="px-5 py-4 text-sm font-semibold text-slate-900">{{ formatPrice(producto.pivot.subtotal) }}€</td>
                            </tr>
                        </tbody>
                        <tfoot class="bg-emerald-50/70">
                            <tr>
                                <td colspan="3" class="px-5 py-4 text-right font-semibold text-slate-700">Total del albarán (IVA incluido):</td>
                                <td class="px-5 py-4 whitespace-nowrap font-bold text-slate-950">{{ formatPrice(albaran.total) }}€</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Observaciones -->
            <div v-if="albaran.notas" class="rounded-2xl border border-slate-200 bg-slate-50/70 p-5">
                <h3 class="workspace-section-title mb-2">Observaciones</h3>
                <p class="whitespace-pre-line text-sm leading-6 text-slate-700">{{ albaran.notas }}</p>
            </div>
        </div>
    </SidebarLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import SidebarLayout from '@/Layouts/SidebarLayout.vue';

const props = defineProps({
    albaran: {
        type: Object,
        required: true
    }
});

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('es-ES');
};

const formatPrice = (price) => {
    return new Intl.NumberFormat('es-ES', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(price);
};

const formatEstado = (estado) => {
    const estados = {
        pendiente: 'Pendiente',
        en_proceso: 'En Proceso',
        completado: 'Completado',
        entregado: 'Entregado'
    };
    return estados[estado] || estado;
};
</script> 