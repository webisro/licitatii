<template>
    <div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <div class="flex justify-center">
                <div class="relative inline-block h-10">
                    <img src="https://www.webis.ro/wp-content/uploads/2024/03/WEBIS-LOGO-8-768x127.png.webp" alt="Webis Logo" class="h-10 w-auto" />
                    <img src="https://www.webis.ro/wp-content/uploads/2024/03/WEBIS-LOGO-8-768x127.png.webp" alt="" class="absolute top-0 left-0 h-10 w-auto brightness-0 opacity-80" style="clip-path: inset(0 0 0 26%);" />
                </div>
            </div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                Loghează-te în cont
            </h2>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10 border border-gray-200">
                <form class="space-y-6" @submit.prevent="login">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">
                            Adresă de Email
                        </label>
                        <div class="mt-1">
                            <input id="email" v-model="form.email" type="email" autocomplete="email" required class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            Parolă
                        </label>
                        <div class="mt-1">
                            <input id="password" v-model="form.password" type="password" autocomplete="current-password" required class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember_me" v-model="form.remember" type="checkbox" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="remember_me" class="ml-2 block text-sm text-gray-900">
                                Ține-mă minte (Remember me)
                            </label>
                        </div>
                    </div>

                    <div v-if="errorMessage" class="p-3 rounded-md bg-red-50 border border-red-200">
                        <p class="text-sm font-medium text-red-800">{{ errorMessage }}</p>
                    </div>

                    <div>
                        <button type="submit" :disabled="loading" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50">
                            {{ loading ? 'Se loghează...' : 'Logare' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';

const router = useRouter();
const loading = ref(false);
const errorMessage = ref('');
const form = ref({
    email: '',
    password: '',
    remember: false
});

const login = async () => {
    loading.value = true;
    errorMessage.value = '';
    try {
        // Obținem CSRF cookie
        await axios.get('/sanctum/csrf-cookie');
        
        await axios.post('/login', form.value);
        localStorage.setItem('isAuthenticated', 'true');
        router.push('/');
    } catch (error) {
        if (error.response && error.response.status === 401) {
            errorMessage.value = 'Email sau parolă incorecte.';
        } else {
            errorMessage.value = 'A apărut o eroare. Încearcă din nou.';
        }
    } finally {
        loading.value = false;
    }
};
</script>
