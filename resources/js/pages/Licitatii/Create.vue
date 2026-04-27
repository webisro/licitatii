<template>
    <div class="space-y-6 max-w-4xl mx-auto">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-900">Adaugă Licitație</h1>
            <router-link to="/licitatii" class="text-sm font-medium text-blue-600 hover:text-blue-500">
                &larr; Înapoi la listă
            </router-link>
        </div>

        <LicitatieForm 
            :isSubmitting="isSubmitting"
            :errors="errors"
            @submit="handleSubmit"
        />
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import LicitatieForm from '../../components/Licitatii/LicitatieForm.vue';

const router = useRouter();
const isSubmitting = ref(false);
const errors = ref({});

const handleSubmit = async (formData) => {
    isSubmitting.value = true;
    errors.value = {};
    
    try {
        await axios.post('/api/licitatii', formData);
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
