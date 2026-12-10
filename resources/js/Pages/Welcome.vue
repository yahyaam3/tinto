<template>
    <Head title="Inicio | Tintorería 7'S Pro Ecológica" />

    <div class="min-h-screen bg-white text-slate-900">
        <header class="relative z-10 border-b border-slate-100 bg-white/95">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8">
                <a href="/" aria-label="Tintorería 7'S Pro Ecológica, inicio" class="inline-flex items-center">
                    <img
                        src="/images/tintoreria-logo.jpg"
                        alt="Tintorería 7'S Pro Ecológica"
                        class="h-auto w-48"
                    >
                </a>

                <nav class="hidden items-center gap-8 md:flex" aria-label="Navegación principal">
                    <a href="#servicios" class="text-sm font-medium text-slate-600 transition hover:text-sky-800">
                        Qué puedes gestionar
                    </a>
                    <a href="#acceso" class="text-sm font-medium text-slate-600 transition hover:text-sky-800">
                        Acceso privado
                    </a>
                </nav>

                <Link
                    :href="route('login')"
                    class="inline-flex items-center gap-2 rounded-xl bg-sky-800 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-900 focus:outline-none focus:ring-4 focus:ring-sky-200 sm:px-5"
                >
                    Iniciar sesión
                    <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 12h14m-6-6 6 6-6 6" />
                    </svg>
                </Link>
            </div>
        </header>

        <main>
            <section id="inicio" class="relative isolate overflow-hidden bg-slate-50">
                <div class="pointer-events-none absolute -right-32 -top-32 h-96 w-96 rounded-full bg-sky-200/50 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-40 left-1/4 h-80 w-80 rounded-full bg-emerald-100/70 blur-3xl"></div>

                <div class="relative mx-auto grid max-w-7xl items-center gap-14 px-5 py-16 sm:px-8 sm:py-20 lg:grid-cols-2 lg:gap-16 lg:py-24">
                    <div class="max-w-2xl">
                        <div class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-white/80 px-3.5 py-2 text-xs font-semibold uppercase tracking-[0.14em] text-sky-900 shadow-sm">
                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                            Tintorería 7'S Pro Ecológica
                        </div>

                        <h1 class="mt-7 text-4xl font-semibold leading-tight tracking-tight text-slate-950 sm:text-5xl lg:text-6xl">
                            La gestión de tu tintorería,
                            <span class="text-sky-800">más sencilla.</span>
                        </h1>
                        <p class="mt-6 max-w-xl text-lg leading-8 text-slate-600">
                            Un espacio claro y organizado para llevar el control de clientes, productos, albaranes y facturas.
                        </p>

                        <div class="mt-9 flex flex-col gap-4 sm:flex-row sm:items-center">
                            <Link
                                :href="route('login')"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-sky-800 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-sky-900/15 transition hover:-translate-y-0.5 hover:bg-sky-900 focus:outline-none focus:ring-4 focus:ring-sky-200"
                            >
                                Acceder al área privada
                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 12h14m-6-6 6 6-6 6" />
                                </svg>
                            </Link>
                            <span class="text-sm text-slate-500">Acceso reservado al personal autorizado</span>
                        </div>
                    </div>

                    <div class="relative mx-auto w-full max-w-xl">
                        <div class="absolute -inset-4 rounded-[2rem] bg-gradient-to-br from-sky-200/70 via-white to-emerald-100/80 blur-xl"></div>
                        <div class="relative overflow-hidden rounded-[1.75rem] bg-gradient-to-br from-sky-900 via-blue-900 to-slate-950 p-6 text-white shadow-2xl shadow-sky-950/20 sm:p-8">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-cyan-200">Tu espacio de trabajo</p>
                                    <h2 class="mt-2 text-2xl font-semibold tracking-tight">Todo conectado</h2>
                                    <p class="mt-2 max-w-sm text-sm leading-6 text-sky-100/75">
                                        Del primer contacto con el cliente al seguimiento de cada servicio.
                                    </p>
                                </div>
                                <div class="hidden h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-cyan-200 ring-1 ring-white/15 sm:flex">
                                    <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm7 0v5h5M9 13h6m-6 4h6" />
                                    </svg>
                                </div>
                            </div>

                            <div class="mt-8 space-y-3">
                                <div class="flex items-center gap-4 rounded-2xl border border-white/10 bg-white/[0.07] p-4">
                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-cyan-300/15 text-cyan-200">
                                        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m18 0v-2a4 4 0 0 0-3-3.87M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-7.87a4 4 0 0 1 0 7.75" />
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="font-semibold">Clientes y productos</p>
                                        <p class="mt-1 text-sm text-sky-100/65">La información de tu negocio, organizada</p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-4 rounded-2xl border border-white/10 bg-white/[0.07] p-4">
                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-300/15 text-emerald-200">
                                        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="font-semibold">Albaranes y facturas</p>
                                        <p class="mt-1 text-sm text-sky-100/65">Un seguimiento claro de cada servicio</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 flex items-center gap-3 border-t border-white/10 pt-5 text-xs text-sky-100/65">
                                <svg aria-hidden="true" class="h-4 w-4 text-emerald-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m5 12 4 4L19 6" />
                                </svg>
                                Herramientas sencillas para el trabajo diario
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="servicios" class="mx-auto max-w-7xl px-5 py-16 sm:px-8 sm:py-20">
                <div class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-sky-800">Un sistema, varias tareas</p>
                    <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">
                        Lo esencial de tu negocio, en su sitio
                    </h2>
                    <p class="mt-4 text-base leading-7 text-slate-600">
                        Accede a las herramientas que necesitas desde un panel privado y fácil de usar.
                    </p>
                </div>

                <div class="mt-10 grid gap-5 md:grid-cols-3">
                    <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg hover:shadow-slate-200/60">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-sky-50 text-sky-800">
                            <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m18 0v-2a4 4 0 0 0-3-3.87M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-7.87a4 4 0 0 1 0 7.75" />
                            </svg>
                        </div>
                        <h3 class="mt-5 text-lg font-semibold text-slate-900">Clientes y catálogo</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Consulta tus clientes y encuentra los productos por nombre o numeración.
                        </p>
                    </article>

                    <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg hover:shadow-slate-200/60">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                            <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                            </svg>
                        </div>
                        <h3 class="mt-5 text-lg font-semibold text-slate-900">Albaranes</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Registra cada servicio y consulta sus productos e importes con claridad.
                        </p>
                    </article>

                    <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg hover:shadow-slate-200/60">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700">
                            <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm7 0v5h5M9 13h6m-6 4h6" />
                            </svg>
                        </div>
                        <h3 class="mt-5 text-lg font-semibold text-slate-900">Facturación</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Prepara y revisa tus facturas desde el mismo espacio de gestión.
                        </p>
                    </article>
                </div>
            </section>

            <section id="acceso" class="bg-slate-950">
                <div class="mx-auto flex max-w-7xl flex-col gap-8 px-5 py-12 sm:px-8 md:flex-row md:items-center md:justify-between md:py-14">
                    <div class="max-w-2xl">
                        <div class="flex items-center gap-2 text-sm font-semibold text-emerald-300">
                            <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Zm-3-11 2 2 4-4" />
                            </svg>
                            Área de gestión privada
                        </div>
                        <h2 class="mt-3 text-2xl font-semibold tracking-tight text-white sm:text-3xl">
                            Tus operaciones, solo para personal autorizado
                        </h2>
                        <p class="mt-3 text-sm leading-6 text-slate-300">
                            Inicia sesión para acceder al dashboard, los clientes, los albaranes y las facturas.
                        </p>
                    </div>

                    <Link
                        :href="route('login')"
                        class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-semibold text-sky-900 shadow-sm transition hover:bg-sky-50 focus:outline-none focus:ring-4 focus:ring-white/30"
                    >
                        Entrar de forma segura
                        <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </Link>
                </div>
            </section>
        </main>

        <footer class="border-t border-slate-100 bg-white">
            <div class="mx-auto flex max-w-7xl flex-col gap-3 px-5 py-6 text-xs text-slate-500 sm:px-8 sm:flex-row sm:items-center sm:justify-between">
                <span>Tintorería 7'S Pro Ecológica</span>
                <span>Gestión sencilla para el cuidado de tus prendas</span>
            </div>
        </footer>
    </div>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
</script>
