<script setup>
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const isSidebarOpen = ref(true);
</script>

<template>
    <div class="flex h-screen bg-gray-100">
        <!-- Sidebar lateral (SuperAdmin) -->
        <aside :class="isSidebarOpen ? 'w-64' : 'w-20'" class="bg-indigo-900 text-white transition-all duration-300 shadow-xl">
            <div class="p-4 font-bold text-sm border-b border-indigo-800 flex items-center justify-center h-16 text-center">
                <span v-if="isSidebarOpen" class="tracking-widest uppercase">Pré-inscription</span>
                <span v-else>PI</span>
            </div>
            
            <!-- Navigation basée sur les cas d'utilisation -->
            <nav class="mt-6 flex flex-col gap-2 px-2">
                <!-- Cas d'utilisation: Consulter les statistiques globales -->
                <Link href="#" class="p-3 rounded-lg hover:bg-indigo-800 flex items-center gap-3 transition">
                    <span class="text-xl"></span> 
                    <span v-if="isSidebarOpen" class="font-medium text-sm">Statistiques Globales</span>
                </Link>

                <!-- Cas d'utilisation: Gérer les comptes admin -->
                <Link :href="route('superadmin.admins.index')" class="p-3 rounded-lg hover:bg-indigo-800 flex items-center gap-3 transition">
                    <span class="text-xl"></span> 
                    <span v-if="isSidebarOpen" class="font-medium text-sm">Comptes Administrateurs</span>
                </Link>

                <!-- Cas d'utilisation: Configurer établissements et filières -->
                <Link :href="route('superadmin.etablissements.index')" class="p-3 rounded-lg hover:bg-indigo-800 flex items-center gap-3 transition">
                    <span class="text-xl"></span> 
                    <span v-if="isSidebarOpen" class="font-medium text-sm">Établissements & Filières</span>
                </Link>

                <!-- Cas d'utilisation: Gérer les sessions -->
                <Link href="#" class="p-3 rounded-lg hover:bg-indigo-800 flex items-center gap-3 transition">
                    <span class="text-xl"></span> 
                    <span v-if="isSidebarOpen" class="font-medium text-sm">Sessions d'Inscription</span>
                </Link>
            </nav>
        </aside>

        <!-- Zone du contenu principal -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="h-16 bg-white shadow-sm flex items-center px-6 justify-between">
                <button @click="isSidebarOpen = !isSidebarOpen" class="text-gray-500 hover:text-indigo-900 transition">
                    ☰
                </button>
                <div class="flex items-center gap-3">
                    <div class="text-sm font-semibold text-gray-700">Super Administrateur</div>
                </div>
            </header>
            
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
                <!-- Les pages Vue -->
                <slot />
            </main>
        </div>
    </div>
</template>