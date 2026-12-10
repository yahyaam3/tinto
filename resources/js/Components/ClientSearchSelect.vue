<template>
    <div class="relative">
        <div class="relative">
            <input
                :id="id"
                ref="input"
                type="text"
                :value="query"
                :placeholder="placeholder"
                autocomplete="off"
                role="combobox"
                aria-autocomplete="list"
                :aria-expanded="isOpen"
                :aria-controls="`${id}-listbox`"
                :aria-activedescendant="activeIndex >= 0 ? `${id}-option-${activeIndex}` : undefined"
                class="workspace-field pr-20"
                @focus="openClientList"
                @input="onInput"
                @blur="isOpen = false"
                @keydown.down.prevent="moveActiveOption(1)"
                @keydown.up.prevent="moveActiveOption(-1)"
                @keydown.enter.prevent="selectActiveOption"
                @keydown.esc="isOpen = false"
            >
            <button
                v-if="modelValue"
                type="button"
                aria-label="Quitar cliente seleccionado"
                class="absolute inset-y-0 right-10 inline-flex items-center px-3 text-slate-400 transition hover:text-slate-700"
                @mousedown.prevent
                @click="clearSelection"
            >
                <span aria-hidden="true">&times;</span>
            </button>
            <button
                type="button"
                aria-label="Mostrar todos los clientes"
                :aria-expanded="isOpen"
                :aria-controls="`${id}-listbox`"
                class="absolute inset-y-0 right-0 inline-flex items-center px-3 text-slate-500 transition hover:text-sky-800"
                @mousedown.prevent
                @click="toggleClientList"
            >
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.09 1.032l-4.25 4.5a.75.75 0 0 1-1.09 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>

        <div
            v-if="isOpen"
            class="absolute z-20 mt-2 w-full overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl"
        >
            <p v-if="filteredClients.length === 0" class="px-4 py-3 text-sm text-slate-500">
                {{ query.trim() ? 'No se encontraron clientes.' : 'Todavía no hay clientes.' }}
            </p>
            <template v-else>
                <div
                    :id="`${id}-listbox`"
                    role="listbox"
                    class="max-h-60 overflow-y-auto py-1"
                >
                    <button
                        v-for="(cliente, index) in filteredClients"
                        :id="`${id}-option-${index}`"
                        :key="cliente.id"
                        type="button"
                        role="option"
                        :aria-selected="activeIndex === index"
                        class="block w-full px-4 py-2 text-left text-sm text-slate-700 transition hover:bg-sky-50 hover:text-sky-900"
                        :class="activeIndex === index ? 'bg-sky-50 text-sky-900' : ''"
                        @mousedown.prevent
                        @click="selectClient(cliente)"
                    >
                        {{ cliente.nombre }}
                    </button>
                </div>
                <button
                    v-if="hasMoreClients"
                    type="button"
                    class="w-full border-t border-slate-100 px-4 py-2 text-left text-xs font-semibold text-sky-800 transition hover:bg-sky-50"
                    @mousedown.prevent
                    @click="showMoreClients"
                >
                    Mostrar más clientes ({{ filteredClients.length }} de {{ matchingClients.length }})
                </button>
            </template>
        </div>
    </div>
</template>

<script setup>
import { computed, ref, watch } from 'vue';

const props = defineProps({
    id: {
        type: String,
        required: true
    },
    clients: {
        type: Array,
        required: true
    },
    modelValue: {
        type: [String, Number],
        default: ''
    },
    placeholder: {
        type: String,
        default: 'Buscar cliente por nombre...'
    }
});

const emit = defineEmits(['update:modelValue', 'change']);
const input = ref(null);
const query = ref('');
const isOpen = ref(false);
const activeIndex = ref(-1);
const showAll = ref(false);
const visibleClientLimit = ref(30);

const selectedClient = computed(() =>
    props.clients.find(cliente => String(cliente.id) === String(props.modelValue))
);

const normalize = (value) => String(value ?? '')
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .toLocaleLowerCase();

const matchingClients = computed(() => {
    const search = normalize(query.value.trim());
    if (showAll.value || !search) return props.clients;

    return props.clients
        .filter(cliente => normalize(cliente.nombre).includes(search))
});

const filteredClients = computed(() =>
    matchingClients.value.slice(0, visibleClientLimit.value)
);

const hasMoreClients = computed(() =>
    filteredClients.value.length < matchingClients.value.length
);

watch(
    () => [props.modelValue, props.clients],
    () => {
        if (selectedClient.value) {
            query.value = selectedClient.value.nombre;
        } else if (!isOpen.value) {
            query.value = '';
        }
    },
    { immediate: true }
);

const onInput = (event) => {
    query.value = event.target.value;
    isOpen.value = true;
    showAll.value = false;
    visibleClientLimit.value = 30;
    activeIndex.value = -1;

    if (selectedClient.value && query.value !== selectedClient.value.nombre) {
        emit('update:modelValue', '');
        emit('change', '');
    }
};

const openClientList = () => {
    isOpen.value = true;
    showAll.value = true;
    visibleClientLimit.value = 30;
    activeIndex.value = -1;
};

const toggleClientList = () => {
    if (isOpen.value && showAll.value) {
        isOpen.value = false;
        return;
    }

    openClientList();
    input.value?.focus();
};

const selectClient = (cliente) => {
    query.value = cliente.nombre;
    isOpen.value = false;
    showAll.value = false;
    activeIndex.value = -1;
    emit('update:modelValue', cliente.id);
    emit('change', cliente.id);
};

const clearSelection = () => {
    query.value = '';
    isOpen.value = true;
    showAll.value = true;
    visibleClientLimit.value = 30;
    activeIndex.value = -1;
    emit('update:modelValue', '');
    emit('change', '');
    input.value?.focus();
};

const showMoreClients = () => {
    visibleClientLimit.value += 30;
};

const moveActiveOption = (direction) => {
    isOpen.value = true;
    if (filteredClients.value.length === 0) return;

    const currentIndex = activeIndex.value < 0
        ? (direction > 0 ? -1 : 0)
        : activeIndex.value;
    const nextIndex = currentIndex + direction;
    activeIndex.value = (nextIndex + filteredClients.value.length) % filteredClients.value.length;
};

const selectActiveOption = () => {
    if (isOpen.value && filteredClients.value.length > 0) {
        selectClient(filteredClients.value[Math.max(activeIndex.value, 0)]);
    }
};
</script>
