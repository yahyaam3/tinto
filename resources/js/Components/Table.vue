<template>
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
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
                    <th v-if="actions" class="whitespace-nowrap px-5 py-4 text-right text-[11px] font-bold uppercase tracking-[0.12em] text-slate-500">
                        Acciones
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                <tr v-if="!items?.data?.length">
                    <td :colspan="actions ? columns.length + 1 : columns.length" class="px-6 py-12 text-center text-sm font-medium text-slate-500">
                        No hay registros para mostrar
                    </td>
                </tr>
                <tr v-else v-for="item in items.data" :key="item.id" class="transition-colors hover:bg-slate-50/70">
                    <td v-for="column in columns" 
                        :key="column.key"
                        class="px-5 py-4 text-sm text-slate-700"
                    >
                        <slot :name="column.key" :item="item">
                            {{ item[column.key] }}
                        </slot>
                    </td>
                    <td v-if="actions" class="px-5 py-4 text-right text-sm font-medium">
                        <slot name="actions" :item="item"></slot>
                    </td>
                </tr>
            </tbody>
        </table>
        </div>
    </div>
</template>

<script setup>
const props = defineProps({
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
    actions: {
        type: Boolean,
        default: false
    }
});
</script> 