<template>
    <div class="flex flex-col w-64 bg-white border-r border-gray-200">
        <div class="flex items-center justify-center h-20 border-b border-gray-200 px-4">
            <div class="flex flex-col items-center">
                <div class="relative inline-block h-8">
                    <img src="https://www.webis.ro/wp-content/uploads/2024/03/WEBIS-LOGO-8-768x127.png.webp" alt="Webis Logo" class="h-8 w-auto" />
                    <img src="https://www.webis.ro/wp-content/uploads/2024/03/WEBIS-LOGO-8-768x127.png.webp" alt="" class="absolute top-0 left-0 h-8 w-auto brightness-0 opacity-80" style="clip-path: inset(0 0 0 26%);" />
                </div>
                <span class="text-xs font-semibold tracking-widest text-blue-600 mt-2 uppercase">Licitații</span>
            </div>
        </div>
        <div class="flex flex-col flex-1 overflow-y-auto">
            <nav class="flex-1 px-2 py-4 space-y-1">
                <router-link
                    to="/"
                    class="flex items-center px-4 py-2 text-sm font-medium rounded-md transition-colors duration-150"
                    :class="[ $route.path === '/' ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ]"
                >
                    <LayoutDashboard class="mr-3 h-5 w-5" />
                    Dashboard
                </router-link>
                
                <router-link
                    to="/licitatii"
                    class="flex items-center px-4 py-2 text-sm font-medium rounded-md transition-colors duration-150"
                    :class="[ $route.path.startsWith('/licitatii') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ]"
                >
                    <Briefcase class="mr-3 h-5 w-5" />
                    Licitații
                </router-link>
            </nav>
        </div>
    </div>
</template>

<script setup>
import { LayoutDashboard, Briefcase } from 'lucide-vue-next';
</script>
