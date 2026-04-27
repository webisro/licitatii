<template>
    <form @submit.prevent="submit" class="space-y-6 bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Client -->
            <div class="col-span-1 md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Client *</label>
                <input 
                    v-model="form.client" 
                    type="text" 
                    required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border"
                    :class="{'border-red-500': errors.client}"
                >
                <p v-if="errors.client" class="mt-1 text-sm text-red-600">{{ errors.client[0] }}</p>
            </div>

            <!-- Datetime Gasire -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Data și ora găsirii</label>
                <input 
                    v-model="form.datetime_gasire" 
                    type="datetime-local" 
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border"
                >
            </div>

            <!-- Datetime Inceput Scriere -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Data și ora începerii redactării</label>
                <input 
                    v-model="form.datetime_inceput_scriere" 
                    type="datetime-local" 
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border"
                >
            </div>

            <!-- Datetime Trimitere -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Data și ora trimiterii</label>
                <input 
                    v-model="form.datetime_trimitere" 
                    type="datetime-local" 
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border"
                >
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Status *</label>
                <select 
                    v-model="form.status" 
                    required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border"
                >
                    <option value="gasita">Găsită</option>
                    <option value="in_scriere">În Scriere</option>
                    <option value="trimisa">Trimisă</option>
                    <option value="in_asteptare">În Așteptare</option>
                    <option value="acceptata">Acceptată</option>
                    <option value="refuzata">Refuzată</option>
                </select>
            </div>

            <!-- Valoare Maxima -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Valoare Maximă</label>
                <input 
                    v-model="form.valoare_maxima" 
                    type="number" 
                    step="0.01"
                    min="0"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border"
                >
            </div>

            <!-- Valoare Estimata -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Valoare Estimată</label>
                <input 
                    v-model="form.valoare_estimata" 
                    type="number" 
                    step="0.01"
                    min="0"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border"
                >
            </div>

            <!-- Valoare Acceptata -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Valoare Acceptată</label>
                <input 
                    v-model="form.valoare_acceptata" 
                    type="number" 
                    step="0.01"
                    min="0"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border"
                >
            </div>

            <!-- Timp Necesari Implementare -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Timp Necesar Implementare</label>
                <input 
                    v-model="form.timp_necesar_implementare" 
                    type="text" 
                    placeholder="ex: 10 zile"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border"
                >
            </div>

            <!-- Previzualizare Procente (Read-only) -->
            <div class="col-span-1 md:col-span-2 bg-gray-50 p-4 rounded border border-gray-200 grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-gray-500">Procent (Estimare / Maxim)</label>
                    <div class="mt-1 text-sm font-medium">{{ calculatedProcent }}%</div>
                </div>
                <div>
                    <label class="block text-xs text-gray-500">Procent (Acceptat / Maxim)</label>
                    <div class="mt-1 text-sm font-medium">{{ calculatedProcentAcceptata }}%</div>
                </div>
            </div>

            <!-- Observatii -->
            <div class="col-span-1 md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Observații</label>
                <textarea 
                    v-model="form.observatii" 
                    rows="3" 
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border"
                ></textarea>
            </div>
        </div>

        <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
            <button 
                type="button" 
                @click="$router.push('/licitatii')"
                class="px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none"
            >
                Anulează
            </button>
            <button 
                type="submit" 
                :disabled="isSubmitting"
                class="inline-flex justify-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none disabled:opacity-50"
            >
                {{ isSubmitting ? 'Se salvează...' : 'Salvează Licitația' }}
            </button>
        </div>
    </form>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';

const props = defineProps({
    initialData: {
        type: Object,
        default: () => ({})
    },
    isSubmitting: {
        type: Boolean,
        default: false
    },
    errors: {
        type: Object,
        default: () => ({})
    }
});

const emit = defineEmits(['submit']);

const form = ref({
    client: '',
    datetime_gasire: '',
    datetime_inceput_scriere: '',
    datetime_trimitere: '',
    status: 'gasita',
    valoare_maxima: null,
    valoare_estimata: null,
    valoare_acceptata: null,
    timp_necesar_implementare: '',
    observatii: ''
});

// Format datetime for datetime-local input
const formatForInput = (dateString) => {
    if (!dateString) return '';
    // If it's a full ISO string from Laravel (e.g., 2026-04-27T12:00:00.000000Z), we just need to slice it
    try {
        const date = new Date(dateString);
        return date.toISOString().slice(0, 16);
    } catch {
        return '';
    }
};

onMounted(() => {
    if (Object.keys(props.initialData).length > 0) {
        form.value = {
            ...form.value,
            ...props.initialData,
            datetime_gasire: formatForInput(props.initialData.datetime_gasire),
            datetime_inceput_scriere: formatForInput(props.initialData.datetime_inceput_scriere),
            datetime_trimitere: formatForInput(props.initialData.datetime_trimitere)
        };
    }
});

// Previzualizare procente
const calculatedProcent = computed(() => {
    const max = parseFloat(form.value.valoare_maxima);
    const est = parseFloat(form.value.valoare_estimata);
    if (max > 0 && !isNaN(est)) {
        return ((est / max) * 100).toFixed(2);
    }
    return '0.00';
});

const calculatedProcentAcceptata = computed(() => {
    const max = parseFloat(form.value.valoare_maxima);
    const acc = parseFloat(form.value.valoare_acceptata);
    if (max > 0 && !isNaN(acc)) {
        return ((acc / max) * 100).toFixed(2);
    }
    return '0.00';
});

const submit = () => {
    emit('submit', form.value);
};
</script>
