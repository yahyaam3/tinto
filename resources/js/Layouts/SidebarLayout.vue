<template>
    <div class="min-h-screen bg-slate-50">
        <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/95 text-slate-900 shadow-sm backdrop-blur">
            <div class="mx-auto max-w-[1800px] px-5 sm:px-8 lg:px-10 2xl:px-12">
                <div class="flex h-20 items-center justify-between gap-4">
                    <Link href="/" aria-label="Inicio" class="flex min-w-0 shrink-0 items-center gap-4">
                        <img
                            src="/images/tintoreria-logo.jpg"
                            alt="Tintorería 7'S Pro Ecológica"
                            class="h-10 w-36 object-contain"
                        >
                        <span class="hidden h-10 w-px bg-slate-200 sm:block"></span>
                        <span class="hidden flex-col leading-tight sm:flex">
                            <span class="bg-gradient-to-r from-sky-700 to-emerald-600 bg-clip-text text-[10px] font-bold uppercase tracking-[0.2em] text-transparent">Gestión</span>
                            <span class="mt-1 text-base font-semibold text-slate-800">Tintorería 7'S</span>
                        </span>
                    </Link>

                    <nav aria-label="Navegación principal" class="hidden flex-1 justify-center xl:flex">
                        <div class="flex items-center gap-1">
                            <SidebarNavLinks />
                        </div>
                    </nav>

                    <div class="hidden shrink-0 items-center xl:flex">
                        <div v-if="$page.props.auth.user" class="flex items-center gap-2">
                            <Link
                                :href="route('ajustes.index')"
                                class="inline-flex items-center gap-2 rounded-full px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-sky-800 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2"
                            >
                                <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8a4 4 0 100 8 4 4 0 000-8zm8.2 4a8.2 8.2 0 01-.1 1.3l1.5 1.2-1.5 2.6-1.8-.7a8.3 8.3 0 01-2.2 1.3l-.3 1.9h-3l-.3-1.9a8.3 8.3 0 01-2.2-1.3l-1.8.7L7 14.5l1.5-1.2a8.2 8.2 0 010-2.6L7 9.5l1.5-2.6 1.8.7a8.3 8.3 0 012.2-1.3l.3-1.9h3l.3 1.9a8.3 8.3 0 012.2 1.3l1.8-.7 1.5 2.6-1.5 1.2c.1.4.1.8.1 1.3z" />
                                </svg>
                                Ajustes
                            </Link>
                            <Link
                                :href="route('profile.edit')"
                                class="inline-flex items-center gap-2 rounded-full px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-sky-800 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2"
                            >
                                <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 12a4 4 0 100-8 4 4 0 000 8zm-8 9a8 8 0 0116 0" />
                                </svg>
                                Perfil
                            </Link>
                            <Link
                                :href="route('logout')"
                                method="post"
                                as="button"
                                class="inline-flex items-center gap-2 rounded-full px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-rose-50 hover:text-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-300 focus:ring-offset-2"
                            >
                                <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 012 2v12a2 2 0 01-2 2h-6" />
                                </svg>
                                Salir
                            </Link>
                        </div>
                        <div v-else class="flex items-center gap-2">
                            <Link
                                :href="route('ajustes.index')"
                                aria-label="Ajustes"
                                title="Ajustes"
                                class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-sky-200 hover:bg-sky-50 hover:text-sky-800 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2"
                            >
                                <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="3" stroke-width="2" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.4 15a1.7 1.7 0 00.3 1.9l.1.1-1.6 2.8-.2-.1a1.7 1.7 0 00-1.8.2l-.1.1h-3.2l-.1-.2a1.7 1.7 0 00-1.6-1l-.2.1-2.8-1.6.1-.2a1.7 1.7 0 00-.2-1.8l-.1-.1v-3.2l.2-.1a1.7 1.7 0 001-1.6l-.1-.2 1.6-2.8.2.1a1.7 1.7 0 001.8-.2l.1-.1h3.2l.1.2a1.7 1.7 0 001.6 1l.2-.1 2.8 1.6-.1.2a1.7 1.7 0 00.2 1.8l.1.1v3.2l-.2.1a1.7 1.7 0 00-1 1.6z" />
                                </svg>
                                Ajustes
                            </Link>
                            <Link
                                href="/login"
                                class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-sky-700 to-emerald-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:from-sky-800 hover:to-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:ring-offset-2"
                            >
                                <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                Acceso
                            </Link>
                        </div>
                    </div>

                    <button
                        type="button"
                        class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2 xl:hidden"
                        :aria-expanded="isMobileMenuOpen"
                        aria-controls="mobile-primary-navigation"
                        :aria-label="isMobileMenuOpen ? 'Cerrar menú' : 'Abrir menú'"
                        @click="isMobileMenuOpen = !isMobileMenuOpen"
                    >
                        <svg v-if="!isMobileMenuOpen" aria-hidden="true" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg v-else aria-hidden="true" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div
                    v-if="isMobileMenuOpen"
                    id="mobile-primary-navigation"
                    class="border-t border-slate-100 py-3 xl:hidden"
                >
                    <nav aria-label="Navegación móvil" class="flex flex-col gap-1">
                        <SidebarNavLinks @navigate="isMobileMenuOpen = false" />
                    </nav>

                    <div class="mt-4 border-t border-slate-100 pt-4">
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('ajustes.index')"
                            class="mb-1 inline-flex w-full items-center justify-center gap-2 rounded-full px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100"
                            @click="isMobileMenuOpen = false"
                        >
                            <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8a4 4 0 100 8 4 4 0 000-8zm8.2 4a8.2 8.2 0 01-.1 1.3l1.5 1.2-1.5 2.6-1.8-.7a8.3 8.3 0 01-2.2 1.3l-.3 1.9h-3l-.3-1.9a8.3 8.3 0 01-2.2-1.3l-1.8.7L7 14.5l1.5-1.2a8.2 8.2 0 010-2.6L7 9.5l1.5-2.6 1.8.7a8.3 8.3 0 012.2-1.3l.3-1.9h3l.3 1.9a8.3 8.3 0 012.2 1.3l1.8-.7 1.5 2.6-1.5 1.2c.1.4.1.8.1 1.3z" />
                            </svg>
                            Ajustes
                        </Link>
                        <Link
                            v-else
                            :href="route('ajustes.index')"
                            class="mb-1 inline-flex w-full items-center justify-center gap-2 rounded-full px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100"
                            @click="isMobileMenuOpen = false"
                        >
                            <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="3" stroke-width="2" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.4 15a1.7 1.7 0 00.3 1.9l.1.1-1.6 2.8-.2-.1a1.7 1.7 0 00-1.8.2l-.1.1h-3.2l-.1-.2a1.7 1.7 0 00-1.6-1l-.2.1-2.8-1.6.1-.2a1.7 1.7 0 00-.2-1.8l-.1-.1v-3.2l.2-.1a1.7 1.7 0 001-1.6l-.1-.2 1.6-2.8.2.1a1.7 1.7 0 001.8-.2l.1-.1h3.2l.1.2a1.7 1.7 0 001.6 1l.2-.1 2.8 1.6-.1.2a1.7 1.7 0 00.2 1.8l.1.1v3.2l-.2.1a1.7 1.7 0 00-1 1.6z" />
                            </svg>
                            Ajustes
                        </Link>
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('profile.edit')"
                            class="mb-1 inline-flex w-full items-center justify-center gap-2 rounded-full px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100"
                            @click="isMobileMenuOpen = false"
                        >
                            <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 12a4 4 0 100-8 4 4 0 000 8zm-8 9a8 8 0 0116 0" />
                            </svg>
                            Perfil
                        </Link>
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('logout')"
                            method="post"
                            as="button"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-full px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-rose-50 hover:text-rose-700"
                            @click="isMobileMenuOpen = false"
                        >
                            <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 012 2v12a2 2 0 01-2 2h-6" />
                            </svg>
                            Cerrar sesión
                        </Link>
                        <Link
                            v-else
                            href="/login"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-gradient-to-r from-sky-700 to-emerald-600 px-4 py-2.5 text-sm font-bold text-white transition hover:from-sky-800 hover:to-emerald-700"
                            @click="isMobileMenuOpen = false"
                        >
                            <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            Iniciar sesión
                        </Link>
                    </div>
                </div>
            </div>
            <div aria-hidden="true" class="h-1 bg-gradient-to-r from-sky-500 via-cyan-400 to-emerald-500"></div>
        </header>

        <main class="mx-auto max-w-screen-2xl px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
            <slot name="header" />

            <div
                v-if="$page.props.flash.success"
                class="relative mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-800 shadow-sm"
                role="alert"
            >
                <span class="block pr-8 text-sm font-medium">{{ $page.props.flash.success }}</span>
                <button
                    type="button"
                    aria-label="Cerrar aviso"
                    class="absolute right-3 top-1/2 -translate-y-1/2 rounded-lg p-2 text-emerald-700 transition hover:bg-emerald-100"
                    @click="$page.props.flash.success = null"
                >
                    <svg aria-hidden="true" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 0 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z" />
                    </svg>
                </button>
            </div>

            <div
                v-if="$page.props.flash.error"
                class="relative mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-rose-800 shadow-sm"
                role="alert"
            >
                <span class="block pr-8 text-sm font-medium">{{ $page.props.flash.error }}</span>
                <button
                    type="button"
                    aria-label="Cerrar aviso"
                    class="absolute right-3 top-1/2 -translate-y-1/2 rounded-lg p-2 text-rose-700 transition hover:bg-rose-100"
                    @click="$page.props.flash.error = null"
                >
                    <svg aria-hidden="true" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 0 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z" />
                    </svg>
                </button>
            </div>

            <slot />
        </main>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import SidebarNavLinks from '@/Components/SidebarNavLinks.vue';

const isMobileMenuOpen = ref(false);
</script>
