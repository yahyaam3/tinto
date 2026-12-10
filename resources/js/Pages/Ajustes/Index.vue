<template>
    <SidebarLayout>
        <template #header>
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-sky-700">Preferencias</p>
                <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Ajustes</h1>
                <p class="mt-1 text-sm text-slate-500">Configura el próximo número para tus documentos.</p>
            </div>
        </template>

        <section class="mx-auto max-w-3xl py-8">
            <form @submit.prevent="save" class="space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="text-lg font-semibold text-slate-900">Numeración de documentos</h2>
                    <p class="mt-1 text-sm leading-6 text-slate-600">
                        El número que indiques será el siguiente que se asigne. Los documentos existentes no se renumeran.
                    </p>

                    <div class="mt-6 grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="invoice-number" class="block text-sm font-semibold text-slate-700">Próxima factura</label>
                            <div class="mt-2 flex rounded-xl shadow-sm">
                                <span class="inline-flex items-center rounded-l-xl border border-r-0 border-slate-200 bg-slate-50 px-3 text-sm font-semibold text-slate-500">FAC</span>
                                <input
                                    id="invoice-number"
                                    v-model="form.factura"
                                    type="number"
                                    min="1"
                                    max="999999999999"
                                    required
                                    class="block w-full min-w-0 rounded-r-xl border-slate-200 text-sm focus:border-sky-500 focus:ring-sky-500"
                                >
                            </div>
                            <p v-if="form.errors.factura" class="mt-2 text-sm text-rose-700">{{ form.errors.factura }}</p>
                            <p v-else class="mt-2 text-xs text-slate-500">Se mostrará con al menos seis cifras.</p>
                        </div>

                        <div>
                            <label for="delivery-number" class="block text-sm font-semibold text-slate-700">Próximo albarán</label>
                            <div class="mt-2 flex rounded-xl shadow-sm">
                                <span class="inline-flex items-center rounded-l-xl border border-r-0 border-slate-200 bg-slate-50 px-3 text-sm font-semibold text-slate-500">ALB</span>
                                <input
                                    id="delivery-number"
                                    v-model="form.albaran"
                                    type="number"
                                    min="1"
                                    max="999999999999"
                                    required
                                    class="block w-full min-w-0 rounded-r-xl border-slate-200 text-sm focus:border-sky-500 focus:ring-sky-500"
                                >
                            </div>
                            <p v-if="form.errors.albaran" class="mt-2 text-sm text-rose-700">{{ form.errors.albaran }}</p>
                            <p v-else class="mt-2 text-xs text-slate-500">Se mostrará con al menos seis cifras.</p>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-xs leading-5 text-slate-500">No puedes elegir un número que ya exista o sea anterior al último documento.</p>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="inline-flex items-center justify-center rounded-xl bg-sky-800 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-900 disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            {{ form.processing ? 'Guardando…' : 'Guardar ajustes' }}
                        </button>
                    </div>
                </div>
            </form>
        </section>
    </SidebarLayout>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';
import SidebarLayout from '@/Layouts/SidebarLayout.vue';

const props = defineProps({
    numeracion: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    factura: props.numeracion.factura,
    albaran: props.numeracion.albaran,
});

const save = () => {
    form.put(route('ajustes.update'), { preserveScroll: true });
};
</script>
