<template>
    <div class="space-y-6 max-w-4xl mx-auto">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-900">Detalii Licitație</h1>
            <div class="flex space-x-3">
                <router-link to="/licitatii" class="text-sm font-medium text-blue-600 hover:text-blue-500 py-2">
                    &larr; Înapoi
                </router-link>
                <router-link :to="`/licitatii/${route.params.id}/edit`" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none">
                    Editează
                </router-link>
            </div>
        </div>

        <div v-if="loading" class="flex justify-center p-12">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        </div>

        <div v-else class="bg-white shadow overflow-hidden sm:rounded-lg border border-gray-200">
            <div class="px-4 py-5 sm:px-6 flex justify-between items-center">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Informații Client</h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">{{ licitatie.client }}</p>
                </div>
                <StatusBadge :status="licitatie.status" class="text-sm px-3 py-1" />
            </div>
            <div class="border-t border-gray-200">
                <dl>
                    <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Data și ora găsirii</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ formatDateTime(licitatie.datetime_gasire) }}</dd>
                    </div>
                    <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Început redactare</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ formatDateTime(licitatie.datetime_inceput_scriere) }}</dd>
                    </div>
                    <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Data trimiterii</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ formatDateTime(licitatie.datetime_trimitere) }}</dd>
                    </div>
                    <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6 border-t border-gray-200">
                        <dt class="text-sm font-medium text-gray-500">Valoare Maximă</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2 font-semibold">{{ formatCurrency(licitatie.valoare_maxima) }}</dd>
                    </div>
                    <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Valoare Estimată</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2 font-semibold">{{ formatCurrency(licitatie.valoare_estimata) }} <span class="text-gray-500 font-normal ml-2">({{ licitatie.procent || '0' }}%)</span></dd>
                    </div>
                    <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6 border-b border-gray-200">
                        <dt class="text-sm font-medium text-gray-500">Valoare Acceptată</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2 font-semibold text-green-600">{{ formatCurrency(licitatie.valoare_acceptata) }} <span class="text-gray-500 font-normal ml-2" v-if="licitatie.valoare_acceptata">({{ licitatie.procent_acceptata || '0' }}%)</span></dd>
                    </div>
                    <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Timp necesar implementare</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ licitatie.timp_necesar_implementare || '-' }}</dd>
                    </div>
                    <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6 border-t border-gray-200">
                        <dt class="text-sm font-medium text-gray-500">Observații</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2 whitespace-pre-line">{{ licitatie.observatii || 'Fără observații.' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import axios from 'axios';
import StatusBadge from '../../components/Licitatii/StatusBadge.vue';

const route = useRoute();
const licitatie = ref({});
const loading = ref(true);

const formatDateTime = (dateString) => {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleString('ro-RO', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const formatCurrency = (value) => {
    if (!value) return '-';
    return new Intl.NumberFormat('ro-RO', { style: 'decimal', minimumFractionDigits: 2 }).format(value);
};

onMounted(async () => {
    try {
        const response = await axios.get(`/api/licitatii/${route.params.id}`);
        licitatie.value = response.data;
    } catch (error) {
        console.error('Eroare la încărcare', error);
    } finally {
        loading.value = false;
    }
});
</script>
