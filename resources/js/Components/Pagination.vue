<template>
    <nav v-if="links.length > 3" aria-label="Paginación" class="flex flex-wrap gap-1.5">
        <template v-for="(link, key) in links" :key="key">
            <div v-if="link.url === null" 
                 class="inline-flex min-w-10 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm font-medium leading-4 text-slate-400"
                 v-html="link.label" />
            <Link v-else
                  class="inline-flex min-w-10 items-center justify-center rounded-xl border px-3 py-2.5 text-sm font-semibold leading-4 transition focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                  :class="link.active
                      ? 'border-indigo-600 bg-indigo-600 text-white shadow-sm'
                      : 'border-slate-200 bg-white text-slate-600 hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700'"
                  :href="link.url"
                  v-html="link.label" />
        </template>
    </nav>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    links: {
        type: Array,
        required: true,
    },
});
</script> 