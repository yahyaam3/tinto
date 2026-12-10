<template>
    <Link
        v-if="page.props.auth.user"
        :href="route('dashboard')"
        class="flex w-full items-center gap-2.5 whitespace-nowrap rounded-lg px-3 py-3 text-sm font-semibold transition-colors duration-150 hover:bg-slate-50 xl:w-auto xl:rounded-none xl:border-b-2 xl:border-transparent xl:px-4"
        :class="isActive('/dashboard') ? 'text-sky-800 xl:border-emerald-500' : 'text-slate-600 hover:text-sky-700'"
        :aria-current="isActive('/dashboard') ? 'page' : undefined"
        @click="$emit('navigate')"
    >
        <svg aria-hidden="true" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h8v8H3zM13 3h8v5h-8zM13 10h8v11h-8zM3 13h8v8H3z" />
        </svg>
        Dashboard
    </Link>

    <Link
        href="/clientes"
        class="flex w-full items-center gap-2.5 whitespace-nowrap rounded-lg px-3 py-3 text-sm font-semibold transition-colors duration-150 hover:bg-slate-50 xl:w-auto xl:rounded-none xl:border-b-2 xl:border-transparent xl:px-4"
        :class="isActive('/clientes') ? 'text-sky-800 xl:border-emerald-500' : 'text-slate-600 hover:text-sky-700'"
        :aria-current="isActive('/clientes') ? 'page' : undefined"
        @click="$emit('navigate')"
    >
        <svg aria-hidden="true" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
        </svg>
        Clientes
    </Link>

    <Link
        href="/productos"
        class="flex w-full items-center gap-2.5 whitespace-nowrap rounded-lg px-3 py-3 text-sm font-semibold transition-colors duration-150 hover:bg-slate-50 xl:w-auto xl:rounded-none xl:border-b-2 xl:border-transparent xl:px-4"
        :class="isActive('/productos') ? 'text-sky-800 xl:border-emerald-500' : 'text-slate-600 hover:text-sky-700'"
        :aria-current="isActive('/productos') ? 'page' : undefined"
        @click="$emit('navigate')"
    >
        <svg aria-hidden="true" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
        </svg>
        Productos
    </Link>

    <Link
        href="/albaranes"
        class="flex w-full items-center gap-2.5 whitespace-nowrap rounded-lg px-3 py-3 text-sm font-semibold transition-colors duration-150 hover:bg-slate-50 xl:w-auto xl:rounded-none xl:border-b-2 xl:border-transparent xl:px-4"
        :class="isActive('/albaranes') ? 'text-sky-800 xl:border-emerald-500' : 'text-slate-600 hover:text-sky-700'"
        :aria-current="isActive('/albaranes') ? 'page' : undefined"
        @click="$emit('navigate')"
    >
        <svg aria-hidden="true" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
        Albaranes
    </Link>

    <Link
        href="/facturas"
        class="flex w-full items-center gap-2.5 whitespace-nowrap rounded-lg px-3 py-3 text-sm font-semibold transition-colors duration-150 hover:bg-slate-50 xl:w-auto xl:rounded-none xl:border-b-2 xl:border-transparent xl:px-4"
        :class="isActive('/facturas') ? 'text-sky-800 xl:border-emerald-500' : 'text-slate-600 hover:text-sky-700'"
        :aria-current="isActive('/facturas') ? 'page' : undefined"
        @click="$emit('navigate')"
    >
        <svg aria-hidden="true" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
        Facturas
    </Link>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';

defineEmits(['navigate']);

const page = usePage();
const isActive = (path) => page.url.startsWith(path);
</script>
