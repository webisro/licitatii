<template>
    <header class="bg-white border-b border-gray-200 h-20 flex items-center justify-between px-6">
        <div class="flex items-center">
            <h2 class="text-xl font-semibold text-gray-800">{{ pageTitle }}</h2>
        </div>
        <div class="flex items-center space-x-4">
            <router-link to="/profile" class="text-sm font-medium text-gray-700 hover:text-blue-600 transition-colors">
                Profilul Meu
            </router-link>
            <span class="text-gray-300">|</span>
            <button @click="logout" class="text-sm text-gray-600 hover:text-red-600 transition-colors">
                Deconectare
            </button>
            <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold">
                W
            </div>
        </div>
    </header>
</template>

<script setup>
import { computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';

const route = useRoute();
const router = useRouter();

const logout = async () => {
    try {
        await axios.post('/logout');
    } catch (e) {
        console.error(e);
    } finally {
        localStorage.removeItem('isAuthenticated');
        router.push('/login');
    }
};

const pageTitle = computed(() => {
    switch (route.name) {
        case 'dashboard': return 'Dashboard';
        case 'licitatii.index': return 'Licitații';
        case 'licitatii.create': return 'Adaugă Licitație';
        case 'licitatii.edit': return 'Editează Licitație';
        case 'licitatii.show': return 'Detalii Licitație';
        default: return 'Licitatii Webis';
    }
});
</script>
