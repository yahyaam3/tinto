<template>
    <div class="flex min-h-screen items-center justify-center bg-gradient-to-br from-slate-950 via-indigo-950 to-blue-950 px-4 py-10 sm:px-6">
        <div class="grid w-full max-w-5xl overflow-hidden rounded-[2rem] bg-white shadow-2xl shadow-slate-950/30 lg:grid-cols-[0.9fr_1.1fr]">
            <aside class="relative hidden flex-col justify-between overflow-hidden bg-gradient-to-br from-indigo-900 via-blue-900 to-slate-950 p-10 text-white lg:flex">
                <div aria-hidden="true" class="absolute -right-20 -top-20 h-72 w-72 rounded-full border-[40px] border-emerald-300/10"></div>
                <div aria-hidden="true" class="absolute -bottom-28 -left-20 h-80 w-80 rounded-full border-[48px] border-sky-300/10"></div>
                <div class="relative">
                    <div class="inline-flex rounded-2xl bg-white px-4 py-3 shadow-lg">
                        <img src="/images/tintoreria-logo.jpg" alt="Tintorería 7'S Pro Ecológica" class="h-12 w-40 object-contain">
                    </div>
                    <p class="mt-10 text-xs font-bold uppercase tracking-[0.2em] text-emerald-300">Tintorería 7'S Pro Ecológica</p>
                    <h1 class="mt-4 max-w-sm text-4xl font-semibold leading-tight tracking-tight">Tu gestión, más sencilla cada día.</h1>
                    <p class="mt-4 max-w-sm text-sm leading-6 text-indigo-100/80">Accede para administrar clientes, productos, albaranes y facturas.</p>
                </div>
                <p class="relative text-xs font-medium text-indigo-200/70">Acceso privado para la gestión del negocio</p>
            </aside>

            <section class="px-6 py-9 sm:px-10 sm:py-12 lg:px-12">
                <div class="mb-9 lg:hidden">
                    <img src="/images/tintoreria-logo.jpg" alt="Tintorería 7'S Pro Ecológica" class="mx-auto h-auto w-56">
                </div>

                <div class="mb-8">
                    <p class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold uppercase tracking-wider text-emerald-800">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Acceso privado
                    </p>
                    <h2 class="mt-4 text-3xl font-semibold tracking-tight text-slate-950">Bienvenido</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Introduce tus credenciales para continuar.</p>
                </div>

                <form @submit.prevent="submit" class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700" for="email">Email</label>
                        <input
                            id="email"
                            type="email"
                            class="mt-1.5 block w-full rounded-xl border-slate-200 px-4 py-3 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100"
                            v-model="form.email"
                            required
                            autofocus
                            autocomplete="username"
                        >
                        <p v-if="form.errors.email" class="mt-1.5 text-sm font-medium text-rose-600">{{ form.errors.email }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700" for="password">Contraseña</label>
                        <input
                            id="password"
                            type="password"
                            class="mt-1.5 block w-full rounded-xl border-slate-200 px-4 py-3 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100"
                            v-model="form.password"
                            required
                            autocomplete="current-password"
                        >
                        <p v-if="form.errors.password" class="mt-1.5 text-sm font-medium text-rose-600">{{ form.errors.password }}</p>
                    </div>

                    <div class="flex items-center">
                        <input
                            type="checkbox"
                            id="remember"
                            class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                            name="remember"
                            v-model="form.remember"
                        >
                        <label for="remember" class="ml-2 block text-sm text-slate-600">Recordarme</label>
                    </div>

                    <button
                        type="submit"
                        class="inline-flex w-full items-center justify-center rounded-xl bg-sky-800 px-4 py-3.5 text-sm font-bold text-white shadow-lg shadow-sky-900/15 transition hover:bg-sky-900 focus:outline-none focus:ring-4 focus:ring-sky-200 disabled:cursor-not-allowed disabled:opacity-60"
                        :disabled="form.processing"
                    >
                        {{ form.processing ? 'Accediendo…' : 'Iniciar sesión' }}
                    </button>
                </form>

                <Link href="/" class="mt-7 inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-sky-800">
                    <span aria-hidden="true">←</span>
                    Volver al catálogo
                </Link>
            </section>
        </div>
    </div>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login.store'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<style>
input:-webkit-autofill,
input:-webkit-autofill:hover,
input:-webkit-autofill:focus {
    -webkit-text-fill-color: #0f172a;
    -webkit-box-shadow: 0 0 0px 1000px #ffffff inset;
    transition: background-color 5000s ease-in-out 0s;
}
</style>
