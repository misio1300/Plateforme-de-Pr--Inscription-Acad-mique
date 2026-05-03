<script setup>
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const isSidebarOpen = ref(true);
</script>

<template>
    <div class="flex h-screen bg-gray-100">
        <!-- Sidebar lateral pour gestion -->
        <aside :class="isSidebarOpen ? 'w-64' : 'w-20'" class="bg-slate-900 text-white transition-all duration-300">
            <div class="p-4 font-bold text-xl border-b border-slate-700">
                <span v-if="isSidebarOpen">PLATEFORME Admin</span>
                <span v-else>IG</span>
            </div>
            <nav class="mt-4">
                <Link href="#" class="block p-4 hover:bg-slate-800">📊 Statistiques</Link>
                <Link href="#" class="block p-4 hover:bg-slate-800">🏢 Etablissements</Link>
                <Link href="#" class="block p-4 hover:bg-slate-800">📅 Sessions</Link>
            </nav>
        </aside>

        <!-- Zone du contenu principal -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="h-16 bg-white shadow-sm flex items-center px-6 justify-between">
                <button @click="isSidebarOpen = !isSidebarOpen" class="text-gray-500">☰</button>
                <div class="text-sm text-gray-600">Super ADMIN</div>
            </header>
            
            <main class="flex-1 overflow-x-hidden overflow-y-auto p-6">
                <!-- Les futures pages du Super admin seront ici -->
                <slot />
            </main>
        </div>
    </div>
</template>