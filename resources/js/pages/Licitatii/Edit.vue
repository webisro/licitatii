<template>
    <div class="space-y-6 max-w-4xl mx-auto">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-900">Editează Licitație</h1>
            <router-link to="/licitatii" class="text-sm font-medium text-blue-600 hover:text-blue-500">
                &larr; Înapoi la listă
            </router-link>
        </div>

        <div v-if="loading" class="flex justify-center p-12">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        </div>

        <LicitatieForm 
            v-else
            :initialData="licitatie"
            :isSubmitting="isSubmitting"
            :errors="errors"
            @submit="handleSubmit"
        />
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import axios from 'axios';
import LicitatieForm from '../../components/Licitatii/LicitatieForm.vue';

const router = useRouter();
const route = useRoute();
const isSubmitting = ref(false);
const loading = ref(true);
const errors = ref({});
const licitatie = ref({});

onMounted(async () => {
    try {
        const response = await axios.get(`/api/licitatii/${route.params.id}`);
        licitatie.value = response.data;
    } catch (error) {
        console.error('Eroare la încărcare', error);
        alert('Eroare la încărcarea datelor.');
        router.push('/licitatii');
    } finally {
        loading.value = false;
    }
});

const handleSubmit = async (formData) => {
    isSubmitting.value = true;
    errors.value = {};
    
    try {
        await axios.put(`/api/licitatii/${route.params.id}`, formData);
        router.push('/licitatii');
    } catch (error) {
        if (error.response && error.response.status === 422) {
            errors.value = error.response.data.errors;
        } else {
            console.error('Eroare la salvare', error);
            alert('A apărut o eroare la salvarea datelor.');
        }
    } finally {
        isSubmitting.value = false;
    }
};
</script>
