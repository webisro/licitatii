<template>
    <div class="space-y-6">
        <div v-if="loading" class="flex justify-center items-center py-20">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
            <span class="ml-2 text-gray-500">Se încarcă datele...</span>
        </div>
        
        <div v-else>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-6">
                <!-- Total -->
                <div class="bg-white overflow-hidden shadow-sm rounded-lg border border-gray-200">
                    <div class="p-5">
                        <dt class="text-sm font-medium text-gray-500 truncate">Total Licitații</dt>
                        <dd class="mt-1 text-3xl font-semibold text-gray-900">{{ stats.total }}</dd>
                    </div>
                </div>

                <!-- Valoare Estimata -->
                <div class="bg-white overflow-hidden shadow-sm rounded-lg border border-gray-200">
                    <div class="p-5">
                        <dt class="text-sm font-medium text-gray-500 truncate">Valoare Totală Estimată</dt>
                        <dd class="mt-1 text-2xl font-semibold text-blue-600">{{ formatCurrency(stats.valoare_totala_estimata) }}</dd>
                    </div>
                </div>

                <!-- Valoare Acceptata -->
                <div class="bg-white overflow-hidden shadow-sm rounded-lg border border-gray-200">
                    <div class="p-5">
                        <dt class="text-sm font-medium text-gray-500 truncate">Valoare Totală Acceptată</dt>
                        <dd class="mt-1 text-2xl font-semibold text-green-600">{{ formatCurrency(stats.valoare_totala_acceptata) }}</dd>
                    </div>
                </div>

                <!-- Rata Acceptare -->
                <div class="bg-white overflow-hidden shadow-sm rounded-lg border border-gray-200">
                    <div class="p-5">
                        <dt class="text-sm font-medium text-gray-500 truncate">Rata de Acceptare</dt>
                        <dd class="mt-1 text-3xl font-semibold text-gray-900">{{ stats.rata_acceptare }}%</dd>
                    </div>
                </div>
            </div>

            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Situație pe Statusuri</h3>
            <div class="grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-6">
                <div class="bg-slate-50 p-4 rounded-lg border border-slate-200 text-center">
                    <div class="text-sm text-slate-500 font-medium">Găsite</div>
                    <div class="mt-1 text-2xl font-bold text-slate-700">{{ stats.gasite }}</div>
                </div>
                <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200 text-center">
                    <div class="text-sm text-yellow-600 font-medium">În Scriere</div>
                    <div class="mt-1 text-2xl font-bold text-yellow-700">{{ stats.in_scriere }}</div>
                </div>
                <div class="bg-blue-50 p-4 rounded-lg border border-blue-200 text-center">
                    <div class="text-sm text-blue-600 font-medium">Trimise</div>
                    <div class="mt-1 text-2xl font-bold text-blue-700">{{ stats.trimise }}</div>
                </div>
                <div class="bg-purple-50 p-4 rounded-lg border border-purple-200 text-center">
                    <div class="text-sm text-purple-600 font-medium">În Așteptare</div>
                    <div class="mt-1 text-2xl font-bold text-purple-700">{{ stats.in_asteptare }}</div>
                </div>
                <div class="bg-green-50 p-4 rounded-lg border border-green-200 text-center">
                    <div class="text-sm text-green-600 font-medium">Acceptate</div>
                    <div class="mt-1 text-2xl font-bold text-green-700">{{ stats.acceptate }}</div>
                </div>
                <div class="bg-red-50 p-4 rounded-lg border border-red-200 text-center">
                    <div class="text-sm text-red-600 font-medium">Refuzate</div>
                    <div class="mt-1 text-2xl font-bold text-red-700">{{ stats.refuzate }}</div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const loading = ref(true);
const stats = ref({
    total: 0,
    gasite: 0,
    in_scriere: 0,
    trimise: 0,
    in_asteptare: 0,
    acceptate: 0,
    refuzate: 0,
    valoare_totala_estimata: 0,
    valoare_totala_acceptata: 0,
    rata_acceptare: 0,
});

const formatCurrency = (value) => {
    if (!value) return '0.00';
    return new Intl.NumberFormat('ro-RO', { style: 'decimal', minimumFractionDigits: 2 }).format(value);
};

const fetchStats = async () => {
    try {
        const response = await axios.get('/api/licitatii/dashboard-stats');
        stats.value = response.data;
    } catch (error) {
        console.error('Eroare la încărcarea statisticilor:', error);
    } finally {
        loading.value = false;
    }
};

onMounted(() => {
    fetchStats();
});
</script>
