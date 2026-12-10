<template>
    <button
        :type="type"
        :class="[
            'inline-flex items-center justify-center rounded-xl border px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-4 focus:ring-offset-2',
            variant === 'primary' && 'border-sky-800 bg-sky-800 text-white hover:border-sky-900 hover:bg-sky-900 focus:ring-sky-200',
            variant === 'secondary' && 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50 focus:ring-slate-100',
            variant === 'danger' && 'border-rose-600 bg-rose-600 text-white hover:border-rose-700 hover:bg-rose-700 focus:ring-rose-200',
            variant === 'success' && 'border-emerald-600 bg-emerald-600 text-white hover:border-emerald-700 hover:bg-emerald-700 focus:ring-emerald-200',
            disabled && 'cursor-not-allowed opacity-50',
            size === 'sm' && 'px-2 py-1 text-xs',
            size === 'lg' && 'px-6 py-3 text-base',
        ]"
        :disabled="disabled || loading"
        @click="$emit('click', $event)"
    >
        <svg v-if="loading" class="animate-spin -ml-1 mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <slot></slot>
    </button>
</template>

<script setup>
defineProps({
    type: {
        type: String,
        default: 'button'
    },
    variant: {
        type: String,
        default: 'primary',
        validator: value => ['primary', 'secondary', 'danger', 'success'].includes(value)
    },
    size: {
        type: String,
        default: 'md',
        validator: value => ['sm', 'md', 'lg'].includes(value)
    },
    disabled: {
        type: Boolean,
        default: false
    },
    loading: {
        type: Boolean,
        default: false
    }
});
</script> 