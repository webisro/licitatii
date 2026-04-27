<template>
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-900">Licitații</h1>
            <router-link 
                to="/licitatii/create" 
                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none"
            >
                <Plus class="mr-2 h-5 w-5" />
                Adaugă Licitație
            </router-link>
        </div>

        <!-- Filters -->
        <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-700">Caută Client</label>
                    <input 
                        v-model="filters.search" 
                        @input="debounceFetch"
                        type="text" 
                        placeholder="Nume client..."
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm border px-3 py-2"
                    >
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700">Status</label>
                    <select 
                        v-model="filters.status" 
                        @change="fetchLicitatii"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm border px-3 py-2"
                    >
                        <option value="">Toate</option>
                        <option value="gasita">Găsită</option>
                        <option value="in_scriere">În Scriere</option>
                        <option value="trimisa">Trimisă</option>
                        <option value="in_asteptare">În Așteptare</option>
                        <option value="acceptata">Acceptată</option>
                        <option value="refuzata">Refuzată</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700">Data Găsirii (De la)</label>
                    <input 
                        v-model="filters.date_from" 
                        @change="fetchLicitatii"
                        type="date" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm border px-3 py-2"
                    >
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700">Data Găsirii (Până la)</label>
                    <input 
                        v-model="filters.date_to" 
                        @change="fetchLicitatii"
                        type="date" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm border px-3 py-2"
                    >
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
            <div v-if="loading" class="flex justify-center p-12">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
            </div>
            
            <div v-else-if="licitatii.length === 0" class="text-center p-12">
                <FolderOpen class="mx-auto h-12 w-12 text-gray-400" />
                <h3 class="mt-2 text-sm font-medium text-gray-900">Nu s-au găsit licitații</h3>
                <p class="mt-1 text-sm text-gray-500">Încearcă să modifici filtrele sau adaugă o licitație nouă.</p>
            </div>
            
            <div v-else class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer" @click="sortBy('client')">
                                Client
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer" @click="sortBy('valoare_maxima')">
                                Val. Max/Est.
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Procent
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer" @click="sortBy('datetime_gasire')">
                                Dată
                            </th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Acțiuni
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="lic in licitatii" :key="lic.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ lic.client }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div>M: {{ lic.valoare_maxima || 'N/A' }}</div>
                                <div>E: {{ lic.valoare_estimata || 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div>{{ lic.procent || '0' }}%</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <StatusBadge :status="lic.status" />
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div>Găsită: {{ formatDate(lic.datetime_gasire) }}</div>
                                <div>Trimisă: {{ formatDate(lic.datetime_trimitere) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <router-link :to="`/licitatii/${lic.id}`" class="text-gray-600 hover:text-gray-900 mx-1" title="Vezi">
                                    <Eye class="inline h-5 w-5" />
                                </router-link>
                                <router-link :to="`/licitatii/${lic.id}/edit`" class="text-blue-600 hover:text-blue-900 mx-1" title="Editează">
                                    <Edit class="inline h-5 w-5" />
                                </router-link>
                                <button @click="deleteLicitatie(lic.id)" class="text-red-600 hover:text-red-900 mx-1" title="Șterge">
                                    <Trash2 class="inline h-5 w-5" />
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                    <div class="flex-1 flex justify-between sm:hidden">
                        <button @click="changePage(pagination.current_page - 1)" :disabled="pagination.current_page === 1" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50">Înapoi</button>
                        <button @click="changePage(pagination.current_page + 1)" :disabled="pagination.current_page === pagination.last_page" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50">Înainte</button>
                    </div>
                    <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-gray-700">
                                Afișare de la <span class="font-medium">{{ pagination.from || 0 }}</span> la <span class="font-medium">{{ pagination.to || 0 }}</span> din <span class="font-medium">{{ pagination.total }}</span> rezultate
                            </p>
                        </div>
                        <div>
                            <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                                <button @click="changePage(pagination.current_page - 1)" :disabled="pagination.current_page === 1" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50">
                                    <span class="sr-only">Înapoi</span>
                                    <ChevronLeft class="h-5 w-5" />
                                </button>
                                
                                <!-- Simpler pagination for demonstration: just current page -->
                                <span class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700">
                                    {{ pagination.current_page }} / {{ pagination.last_page }}
                                </span>

                                <button @click="changePage(pagination.current_page + 1)" :disabled="pagination.current_page === pagination.last_page" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50">
                                    <span class="sr-only">Înainte</span>
                                    <ChevronRight class="h-5 w-5" />
                                </button>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { Plus, FolderOpen, Eye, Edit, Trash2, ChevronLeft, ChevronRight } from 'lucide-vue-next';
import StatusBadge from '../../components/Licitatii/StatusBadge.vue';

const licitatii = ref([]);
const loading = ref(true);

const filters = ref({
    search: '',
    status: '',
    date_from: '',
    date_to: '',
    sort_by: 'id',
    sort_desc: 'true',
    page: 1
});

const pagination = ref({
    current_page: 1,
    last_page: 1,
    total: 0,
    from: 0,
    to: 0
});

let searchTimeout = null;

const debounceFetch = () => {
    if (searchTimeout) clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        filters.value.page = 1;
        fetchLicitatii();
    }, 500);
};

const sortBy = (field) => {
    if (filters.value.sort_by === field) {
        filters.value.sort_desc = filters.value.sort_desc === 'true' ? 'false' : 'true';
    } else {
        filters.value.sort_by = field;
        filters.value.sort_desc = 'false';
    }
    fetchLicitatii();
};

const changePage = (page) => {
    if (page < 1 || page > pagination.value.last_page) return;
    filters.value.page = page;
    fetchLicitatii();
};

const fetchLicitatii = async () => {
    loading.value = true;
    try {
        const params = new URLSearchParams(filters.value);
        const response = await axios.get(`/api/licitatii?${params.toString()}`);
        licitatii.value = response.data.data;
        pagination.value = {
            current_page: response.data.current_page,
            last_page: response.data.last_page,
            total: response.data.total,
            from: response.data.from,
            to: response.data.to
        };
    } catch (error) {
        console.error('Eroare la încărcarea licitațiilor', error);
    } finally {
        loading.value = false;
    }
};

const deleteLicitatie = async (id) => {
    if (confirm('Sunteți sigur că doriți să ștergeți această licitație?')) {
        try {
            await axios.delete(`/api/licitatii/${id}`);
            fetchLicitatii();
        } catch (error) {
            console.error('Eroare la ștergerea licitației', error);
            alert('A apărut o eroare la ștergere.');
        }
    }
};

const formatDate = (dateString) => {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('ro-RO');
};

onMounted(() => {
    fetchLicitatii();
});
</script>
