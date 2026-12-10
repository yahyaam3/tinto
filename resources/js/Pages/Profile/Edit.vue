<script setup>
import { useForm, usePage } from '@inertiajs/vue3';
import SidebarLayout from '@/Layouts/SidebarLayout.vue';

const user = usePage().props.auth.user;
const profile = useForm({
    name: user.name,
    email: user.email,
});
const deletion = useForm({
    password: '',
});

function updateProfile() {
    profile.patch(route('profile.update'));
}

function deleteAccount() {
    if (window.confirm('¿Seguro que quieres eliminar tu cuenta? Esta acción no se puede deshacer.')) {
        deletion.delete(route('profile.destroy'));
    }
}
</script>

<template>
    <SidebarLayout>
        <template #header>
            <div class="workspace-heading">
                <div>
                    <p class="workspace-eyebrow">Cuenta</p>
                    <h1 class="workspace-title">Mi perfil</h1>
                    <p class="workspace-description">Actualiza tus datos y preferencias de acceso.</p>
                </div>
            </div>
        </template>

        <div class="workspace-page max-w-3xl space-y-6">
            <section class="workspace-card">
                <h3 class="workspace-section-title">Datos de la cuenta</h3>
                <form class="mt-6 space-y-4" @submit.prevent="updateProfile">
                    <div>
                        <label for="name" class="workspace-field-label">Nombre</label>
                        <input id="name" v-model="profile.name" required maxlength="255" class="workspace-field">
                        <p v-if="profile.errors.name" class="mt-1 text-sm text-red-600">{{ profile.errors.name }}</p>
                    </div>
                    <div>
                        <label for="email" class="workspace-field-label">Correo electrónico</label>
                        <input id="email" v-model="profile.email" type="email" required maxlength="255" class="workspace-field">
                        <p v-if="profile.errors.email" class="mt-1 text-sm text-red-600">{{ profile.errors.email }}</p>
                    </div>
                    <button type="submit" :disabled="profile.processing" class="workspace-button-primary">
                        Guardar cambios
                    </button>
                </form>
            </section>

            <section class="workspace-card border-rose-200">
                <h3 class="text-lg font-semibold tracking-tight text-rose-700">Eliminar cuenta</h3>
                <p class="mt-2 text-sm text-slate-600">Confirma tu contraseña para eliminar tu cuenta.</p>
                <form class="mt-4 space-y-4" @submit.prevent="deleteAccount">
                    <div>
                        <label for="password" class="workspace-field-label">Contraseña actual</label>
                        <input id="password" v-model="deletion.password" type="password" required autocomplete="current-password" class="workspace-field">
                        <p v-if="deletion.errors.password" class="mt-1 text-sm text-red-600">{{ deletion.errors.password }}</p>
                    </div>
                    <button type="submit" :disabled="deletion.processing" class="workspace-button-danger">
                        Eliminar cuenta
                    </button>
                </form>
            </section>
        </div>
    </SidebarLayout>
</template>
