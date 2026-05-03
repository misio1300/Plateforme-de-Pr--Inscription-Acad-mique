<script setup>
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const isSidebarOpen = ref(true);
// Le nom d'etablissement vénant de props
const etablissement = "Faculté des Sciences et Techniques(par ex)"; 
</script>

<template>
    <div class="flex h-screen bg-gray-50">
        <!-- Sidebar avec couleur different du celle de Sadmin -->
        <aside :class="isSidebarOpen ? 'w-64' : 'w-20'" class="bg-slate-700 text-white transition-all duration-300">
            <div class="p-4 border-b border-slate-600">
                <span v-if="isSidebarOpen" class="font-bold">{{etablissement}}</span>
                <span v-else>IE</span>
            </div>
            <nav class="mt-4">
                <Link href="#" class="block p-4 hover:bg-slate-600 flex items-center gap-3">
                    <span>🎓</span> <span v-if="isSidebarOpen">Filières</span>
                </Link>
                <Link href="#" class="block p-4 hover:bg-slate-600 flex items-center gap-3">
                    <span>📝</span> <span v-if="isSidebarOpen">Candidatures</span>
                </Link>
            </nav>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="h-16 bg-white border-b flex items-center px-6 justify-between">
                <div class="flex items-center gap-4">
                    <button @click="isSidebarOpen = !isSidebarOpen" class="text-gray-500 text-xl">☰</button>
                    <h2 class="font-semibold text-gray-700">{{ etablissement }}</h2>
                </div>
            </header>
            
            <main class="flex-1 overflow-auto p-6">
                <slot />
            </main>
        </div>
    </div>
</template>