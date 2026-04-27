<template>
    <div v-if="route.meta.requiresAuth" class="flex h-screen bg-gray-50 font-sans text-gray-900">
        <!-- Sidebar -->
        <Sidebar />

        <!-- Main content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <Header />
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
                <router-view></router-view>
            </main>
        </div>
    </div>
    <div v-else>
        <!-- For pages like Login that should be empty -->
        <router-view></router-view>
    </div>
</template>

<script setup>
import { useRoute } from 'vue-router';
import Sidebar from './Sidebar.vue';
import Header from './Header.vue';

const route = useRoute();
</script>
