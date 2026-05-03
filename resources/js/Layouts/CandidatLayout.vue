<script setup>
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

// État pour le menu mobile
const showingNavigationDropdown = ref(false);
</script>

<template>
    <div class="min-h-screen bg-slate-50">
        <!-- Navbar Superieure style Academique -->
        <nav class="bg-indigo-900 text-white shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <div class="flex items-center gap-4">
                        <span class="font-bold text-lg tracking-wider">PLATEFORME PRÉ-INSCRIPTION</span>
                    </div>
                    
                    <div class="hidden sm:flex items-center space-x-4">
                        <span class="text-indigo-200 text-sm italic">Session: 2026/2027</span>
                        <div class="h-8 w-px bg-indigo-700 mx-2"></div>
                        <button class="hover:text-indigo-300 transition">Sortir</button>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Stepper (Visuel du progress) -->
        <header class="bg-white border-b border-gray-200 py-4 mb-6">
            <div class="max-w-7xl mx-auto px-4 text-center">
                <p class="text-xs font-semibold text-gray-500 uppercase">Status d'Inscription</p>
                <h2 class="text-xl font-bold text-gray-800">Ajout des données personnels</h2>
            </div>
        </header>

        <!-- Contenu des phases -->
        <main class="max-w-7xl mx-auto pb-12 px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200">
                <slot />
            </div>
        </main>
    </div>
</template>