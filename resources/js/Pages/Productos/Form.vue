<template>
    <SidebarLayout>
        <template #header>
            <div class="workspace-heading">
                <div>
                    <p class="workspace-eyebrow">Catálogo</p>
                    <h1 class="workspace-title">{{ producto ? 'Editar producto' : 'Nuevo producto' }}</h1>
                    <p class="workspace-description">Configura el nombre y el precio con IVA incluido.</p>
                </div>
            </div>
        </template>

        <div class="workspace-page">
                <div class="workspace-card mx-auto max-w-3xl">
                    <form class="space-y-6" @submit.prevent="submit">
                        <div class="flex items-start gap-3 rounded-xl border border-sky-100 bg-sky-50 px-4 py-3 text-sm text-sky-900">
                            <svg aria-hidden="true" class="mt-0.5 h-5 w-5 shrink-0 text-sky-700" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>
                            <span v-if="producto">Número de producto: #{{ producto.id }}</span>
                            <span v-else>El número de producto se asignará automáticamente al guardar.</span>
                            </span>
                        </div>

                        <!-- Nombre -->
                        <div>
                            <label for="producto-nombre" class="workspace-field-label">Nombre</label>
                            <input 
                                id="producto-nombre"
                                type="text"
                                v-model="form.nombre"
                                class="workspace-field"
                                required
                            >
                        </div>

                        <!-- Precio -->
                        <div>
                            <label for="producto-precio" class="workspace-field-label">Precio por unidad (IVA incluido)</label>
                            <div class="relative mt-1">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <span class="text-sm font-semibold text-slate-500">€</span>
                                </div>
                                <input 
                                    id="producto-precio"
                                    type="number"
                                    v-model="form.precio"
                                    step="0.01"
                                    min="0"
                                    class="workspace-field pl-8"
                                    required
                                >
                            </div>
                        </div>

                        <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-100 pt-5 sm:flex-row">
                            <Link 
                                href="/productos"
                                class="workspace-button-secondary"
                            >
                                Cancelar
                            </Link>
                            <button 
                                type="submit"
                                class="workspace-button-primary"
                            >
                                {{ producto ? 'Actualizar' : 'Crear' }}
                            </button>
                        </div>
                    </form>
            </div>
        </div>
    </SidebarLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import SidebarLayout from '@/Layouts/SidebarLayout.vue';

const props = defineProps({
    producto: Object
});

const form = ref({
    nombre: props.producto?.nombre || '',
    precio: props.producto?.precio || '',
});

const submit = () => {
    if (props.producto) {
        router.put(`/productos/${props.producto.id}`, form.value);
    } else {
        router.post('/productos', form.value);
    }
};
</script> 