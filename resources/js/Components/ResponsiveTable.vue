<template>
    <div>
        <!-- Vista de escritorio - Tabla completa -->
        <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:block">
            <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th v-for="column in columns" 
                            :key="column.key"
                            class="whitespace-nowrap px-5 py-4 text-left text-[11px] font-bold uppercase tracking-[0.12em] text-slate-500"
                        >
                            {{ column.label }}
                        </th>
                        <th v-if="hasActions" class="whitespace-nowrap px-5 py-4 text-right text-[11px] font-bold uppercase tracking-[0.12em] text-slate-500">
                            Acciones
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    <tr v-if="!items?.data?.length">
                        <td :colspan="hasActions ? columns.length + 1 : columns.length" class="px-6 py-12 text-center text-sm font-medium text-slate-500">
                            No hay registros para mostrar
                        </td>
                    </tr>
                    <tr v-else v-for="item in items.data" :key="item.id" class="transition-colors hover:bg-slate-50/70">
                        <td v-for="column in columns" 
                            :key="column.key"
                            class="px-5 py-4 text-sm text-slate-700"
                        >
                            <slot :name="column.key" :item="item">
                                {{ getColumnValue(item, column.key) }}
                            </slot>
                        </td>
                        <td v-if="hasActions" class="px-5 py-4 text-right text-sm font-medium">
                            <slot name="actions" :item="item"></slot>
                        </td>
                    </tr>
                </tbody>
            </table>
            </div>
        </div>

        <!-- Vista móvil - Cards -->
        <div class="space-y-3 md:hidden">
            <div v-if="!items?.data?.length" class="rounded-2xl border border-slate-200 bg-white px-5 py-10 text-center text-sm font-medium text-slate-500 shadow-sm">
                No hay registros para mostrar
            </div>
            <div v-else v-for="item in items.data" :key="item.id" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div v-for="column in columns" :key="column.key" class="flex items-start justify-between gap-4 border-b border-slate-100 py-2.5 first:pt-0 last:border-0">
                    <div class="shrink-0 text-[11px] font-bold uppercase tracking-wider text-slate-400">{{ column.label }}</div>
                    <div class="min-w-0 text-right text-sm font-medium text-slate-800">
                        <slot :name="column.key" :item="item">
                            {{ getColumnValue(item, column.key) }}
                        </slot>
                    </div>
                </div>

                <!-- Acciones en mobile: se muestran como botones grandes y fáciles de tocar -->
                <div v-if="hasActions" class="mt-3 flex flex-wrap gap-2 border-t border-slate-100 pt-3">
                    <slot name="actions" :item="item"></slot>
                </div>
            </div>
        </div>

        <!-- Paginación -->
        <div v-if="items.links && items.data.length > 0" class="mt-4">
            <slot name="pagination" :links="items.links">
                <Pagination :links="items.links" />
            </slot>
        </div>
    </div>
</template>

<script setup>
import Pagination from '@/Components/Pagination.vue';

const getColumnValue = (item, path) => path.split('.').reduce((value, key) => value?.[key], item);

defineProps({
    columns: {
        type: Array,
        required: true,
        validator: (value) => {
            return value.every(column => 
                typeof column === 'object' && 
                'key' in column && 
                'label' in column
            );
        }
    },
    items: {
        type: Object,
        default: () => ({
            data: []
        })
    },
    hasActions: {
        type: Boolean,
        default: false
    }
});
</script>
