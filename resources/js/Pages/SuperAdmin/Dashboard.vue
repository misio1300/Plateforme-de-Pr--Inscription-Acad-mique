<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head } from '@inertiajs/vue3';

const props = defineProps({
    sadmin: Object,
    stats: Object,
    recentUsers: Array,
    chartData: Array
});
</script>

<template>
    <Head title="Dashboard Statistiques" />

    <AdminLayout>
        <template #header>
            {{ sadmin.nom }} {{ sadmin.prenom }}
        </template>
        <div class="py-6">
            <h1 class="text-2xl font-black text-gray-800 uppercase italic mb-8">
                Tableau de Bord Global
            </h1>

            <!-- Grid de KPIs -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
                    <p class="text-xs font-bold text-gray-400 uppercase">Total Candidats</p>
                    <p class="text-3xl font-black text-indigo-600">{{ stats.total_candidats }}</p>
                </div>
                <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
                    <p class="text-xs font-bold text-gray-400 uppercase">Établissements</p>
                    <p class="text-3xl font-black text-gray-800">{{ stats.total_etablissements }}</p>
                </div>
                <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
                    <p class="text-xs font-bold text-gray-400 uppercase">Filières Ouvertes</p>
                    <p class="text-3xl font-black text-emerald-500">{{ stats.total_filieres }}</p>
                </div>
                <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
                    <p class="text-xs font-bold text-gray-400 uppercase">Inscriptions (7j)</p>
                    <p class="text-3xl font-black text-amber-500">+{{ stats.inscriptions_recentes }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Visualization de la destribuition -->
                <div class="lg:col-span-2 bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                    <h3 class="font-bold text-gray-700 mb-6 uppercase text-sm italic">Répartition par Établissement</h3>
                    
                    <!-- Placeholder graphe ou barre simple -->
                    <div class="space-y-4">
                        <div v-for="item in chartData" :key="item.code">
                            <div class="flex justify-between text-xs font-bold mb-1">
                                <span>{{ item.code }}</span>
                                <span>{{ item.candidats_count }}</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="bg-indigo-500 h-2 rounded-full" 
                                     :style="{ width: (item.candidats_count / stats.total_candidats * 100) + '%' }">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dernières Inscriptions-->
                <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                    <h3 class="font-bold text-gray-700 mb-6 uppercase text-sm italic">Dernières Inscriptions</h3>
                    <div class="flow-root">
                        <ul class="divide-y divide-gray-100">
                            <li v-for="user in recentUsers" :key="user.email" class="py-3">
                                <p class="text-sm font-bold text-gray-800">{{ user.prenom }} {{ user.nom }}</p>
                                <p class="text-xs text-gray-500">{{ user.email }}</p>
                                <p class="text-[10px] text-gray-400 mt-1 italic">
                                    Inscrit le {{ new Date(user.created_at).toLocaleDateString() }}
                                </p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>