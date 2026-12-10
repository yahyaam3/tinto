<template>
    <SidebarLayout>
        <template #header>
            <div class="workspace-heading">
                <div>
                    <p class="workspace-eyebrow">Gestión de clientes</p>
                    <h1 class="workspace-title">{{ cliente ? 'Editar cliente' : 'Nuevo cliente' }}</h1>
                    <p class="workspace-description">Completa los datos de contacto para mantener la ficha al día.</p>
                </div>
            </div>
        </template>

        <div class="workspace-page">
                <div class="workspace-card mx-auto max-w-3xl">
                    <form class="grid grid-cols-1 gap-5 md:grid-cols-2" autocomplete="off" @submit.prevent="submit">
                        <!-- Nombre -->
                        <div class="md:col-span-2">
                            <label for="cliente-nombre" class="workspace-field-label">Nombre</label>
                            <input 
                                id="cliente-nombre"
                                type="text"
                                v-model="form.nombre"
                                autocomplete="off"
                                :aria-invalid="Boolean(form.errors.nombre)"
                                class="workspace-field"
                                :class="form.errors.nombre ? 'border-rose-500 focus:border-rose-500 focus:ring-rose-100' : ''"
                                required
                            >
                            <p v-if="form.errors.nombre" class="mt-1 text-sm text-rose-700">{{ form.errors.nombre }}</p>
                        </div>

                        <!-- Email (Opcional) -->
                        <div>
                            <label for="cliente-email" class="workspace-field-label">Email (opcional)</label>
                            <input 
                                id="cliente-email"
                                type="email"
                                v-model="form.email"
                                autocomplete="off"
                                :aria-invalid="Boolean(form.errors.email)"
                                class="workspace-field"
                                :class="form.errors.email ? 'border-rose-500 focus:border-rose-500 focus:ring-rose-100' : ''"
                            >
                            <p v-if="form.errors.email" class="mt-1 text-sm text-rose-700">{{ form.errors.email }}</p>
                        </div>

                        <!-- Teléfono (Opcional) -->
                        <div>
                            <label for="cliente-telefono" class="workspace-field-label">Teléfono (opcional)</label>
                            <input 
                                id="cliente-telefono"
                                type="text"
                                v-model="form.telefono"
                                autocomplete="off"
                                :aria-invalid="Boolean(form.errors.telefono)"
                                class="workspace-field"
                                :class="form.errors.telefono ? 'border-rose-500 focus:border-rose-500 focus:ring-rose-100' : ''"
                            >
                            <p v-if="form.errors.telefono" class="mt-1 text-sm text-rose-700">{{ form.errors.telefono }}</p>
                        </div>

                        <!-- NIF (Opcional) -->
                        <div>
                            <label for="cliente-nif" class="workspace-field-label">NIF (opcional)</label>
                            <input 
                                id="cliente-nif"
                                type="text"
                                v-model="form.nif"
                                autocomplete="off"
                                :aria-invalid="Boolean(form.errors.nif)"
                                class="workspace-field"
                                :class="form.errors.nif ? 'border-rose-500 focus:border-rose-500 focus:ring-rose-100' : ''"
                            >
                            <p v-if="form.errors.nif" class="mt-1 text-sm text-rose-700">{{ form.errors.nif }}</p>
                        </div>

                        <!-- Dirección (Opcional) -->
                        <div class="md:col-span-2">
                            <label for="cliente-direccion" class="workspace-field-label">Dirección (opcional)</label>
                            <input 
                                id="cliente-direccion"
                                type="text"
                                v-model="form.direccion"
                                autocomplete="off"
                                :aria-invalid="Boolean(form.errors.direccion)"
                                class="workspace-field"
                                :class="form.errors.direccion ? 'border-rose-500 focus:border-rose-500 focus:ring-rose-100' : ''"
                            >
                            <p v-if="form.errors.direccion" class="mt-1 text-sm text-rose-700">{{ form.errors.direccion }}</p>
                        </div>

                        <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-100 pt-5 sm:flex-row md:col-span-2">
                            <Link 
                                href="/clientes"
                                class="workspace-button-secondary"
                            >
                                Cancelar
                            </Link>
                            <button 
                                type="submit"
                                class="workspace-button-primary"
                                :disabled="form.processing"
                            >
                                {{ form.processing ? 'Guardando…' : (cliente ? 'Actualizar' : 'Crear') }}
                            </button>
                        </div>
                    </form>
            </div>
        </div>
    </SidebarLayout>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import SidebarLayout from '@/Layouts/SidebarLayout.vue';

const props = defineProps({
    cliente: {
        type: Object,
        default: null
    }
});

const form = useForm({
    nombre: props.cliente?.nombre || '',
    email: props.cliente?.email || '',
    telefono: props.cliente?.telefono || '',
    nif: props.cliente?.nif || '',
    direccion: props.cliente?.direccion || ''
});

const submit = () => {
    if (props.cliente) {
        form.put(route('clientes.update', props.cliente.id), { preserveScroll: true });
    } else {
        form.post(route('clientes.store'), { preserveScroll: true });
    }
};
</script> 