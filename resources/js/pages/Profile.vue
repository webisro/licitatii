<template>
    <div class="space-y-6 max-w-3xl mx-auto">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-900">Profilul Meu</h1>
        </div>

        <div class="bg-white shadow sm:rounded-lg border border-gray-200 p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Schimbare Parolă</h3>
            
            <form @submit.prevent="changePassword" class="space-y-6">
                <div>
                    <label for="current_password" class="block text-sm font-medium text-gray-700">Parola curentă</label>
                    <div class="mt-1">
                        <input id="current_password" v-model="form.current_password" type="password" required class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Noua parolă</label>
                    <div class="mt-1">
                        <input id="password" v-model="form.password" type="password" required class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirmă noua parolă</label>
                    <div class="mt-1">
                        <input id="password_confirmation" v-model="form.password_confirmation" type="password" required class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>
                </div>

                <div v-if="successMessage" class="p-3 rounded-md bg-green-50 border border-green-200">
                    <p class="text-sm font-medium text-green-800">{{ successMessage }}</p>
                </div>
                
                <div v-if="errorMessage" class="p-3 rounded-md bg-red-50 border border-red-200">
                    <p class="text-sm font-medium text-red-800">{{ errorMessage }}</p>
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit" :disabled="loading" class="inline-flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50">
                        {{ loading ? 'Se salvează...' : 'Schimbă Parola' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import axios from 'axios';

const form = ref({
    current_password: '',
    password: '',
    password_confirmation: ''
});

const loading = ref(false);
const successMessage = ref('');
const errorMessage = ref('');

const changePassword = async () => {
    loading.value = true;
    successMessage.value = '';
    errorMessage.value = '';

    try {
        const response = await axios.post('/api/change-password', form.value);
        successMessage.value = response.data.message;
        form.value = {
            current_password: '',
            password: '',
            password_confirmation: ''
        };
    } catch (error) {
        if (error.response && error.response.status === 422) {
            errorMessage.value = Object.values(error.response.data.errors).flat().join(' ');
        } else {
            errorMessage.value = 'A apărut o eroare la schimbarea parolei.';
        }
    } finally {
        loading.value = false;
    }
};
</script>
