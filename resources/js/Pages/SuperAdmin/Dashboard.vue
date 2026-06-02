<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { Head } from "@inertiajs/vue3";

const props = defineProps({
    sadmin: Object,
    stats: Object,
    recentUsers: Array,
    chartData: Array,
    historique: Array,
});
</script>

<template>
    <Head title="Dashboard Statistiques" />

    <AdminLayout>
        <template #header> {{ sadmin.nom }} {{ sadmin.prenom }} </template>

        <div class="py-6">
            <h1 class="text-2xl font-black text-gray-800 uppercase italic mb-8">
                Tableau de Bord Global
            </h1>

            <div
                class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10"
            >
                <div
                    class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm"
                >
                    <p class="text-xs font-bold text-gray-400 uppercase">
                        Total Candidats
                    </p>
                    <p class="text-3xl font-black text-indigo-600">
                        {{ stats.total_candidats }}
                    </p>
                </div>
                <div
                    class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm"
                >
                    <p class="text-xs font-bold text-gray-400 uppercase">
                        Établissements
                    </p>
                    <p class="text-3xl font-black text-gray-800">
                        {{ stats.total_etablissements }}
                    </p>
                </div>
                <div
                    class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm"
                >
                    <p class="text-xs font-bold text-gray-400 uppercase">
                        Filières
                    </p>
                    <p class="text-3xl font-black text-emerald-500">
                        {{ stats.total_filieres }}
                    </p>
                </div>
                <div
                    class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm"
                >
                    <p class="text-xs font-bold text-gray-400 uppercase">
                        Dossiers Récents (7j)
                    </p>
                    <p class="text-3xl font-black text-amber-500">
                        +{{ stats.inscriptions_recentes }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
                <div
                    class="lg:col-span-2 bg-white p-6 rounded-xl border border-gray-200 shadow-sm"
                >
                    <h3
                        class="font-bold text-gray-700 mb-6 uppercase text-sm italic"
                    >
                        Répartition Candidats (Session Active)
                    </h3>

                    <div class="space-y-4">
                        <div v-for="item in chartData" :key="item.code">
                            <div
                                class="flex justify-between text-xs font-bold mb-1"
                            >
                                <span>{{ item.code }}</span>
                                <span>{{ item.candidats_count }}</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div
                                    class="bg-indigo-500 h-2 rounded-full"
                                    :style="{
                                        width:
                                            stats.total_candidats > 0
                                                ? (item.candidats_count /
                                                      stats.total_candidats) *
                                                      100 +
                                                  '%'
                                                : '0%',
                                    }"
                                ></div>
                            </div>
                        </div>
                        <div
                            v-if="chartData.length === 0"
                            class="text-xs text-gray-400 italic"
                        >
                            Aucune donnée actuelle.
                        </div>
                    </div>
                </div>

                <div
                    class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm"
                >
                    <h3
                        class="font-bold text-gray-700 mb-6 uppercase text-sm italic"
                    >
                        Derniers Utilisateurs Créés
                    </h3>
                    <div class="flow-root">
                        <ul class="divide-y divide-gray-100">
                            <li
                                v-for="user in recentUsers"
                                :key="user.email"
                                class="py-3"
                            >
                                <p class="text-sm font-bold text-gray-800">
                                    {{ user.prenom }} {{ user.nom }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ user.email }}
                                </p>
                                <p
                                    class="text-[10px] text-gray-400 mt-1 italic"
                                >
                                    Créé le
                                    {{
                                        new Date(
                                            user.created_at,
                                        ).toLocaleDateString()
                                    }}
                                </p>
                            </li>
                            <li
                                v-if="recentUsers.length === 0"
                                class="py-3 text-xs text-gray-400 italic"
                            >
                                Aucun utilisateur inscrit.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div
                class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm"
            >
                <h3
                    class="font-bold text-gray-700 mb-6 uppercase text-sm italic"
                >
                    Historique Dynamique des Sessions Académiques
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100">
                                <th
                                    class="p-4 text-xs font-black text-gray-400 uppercase"
                                >
                                    Session
                                </th>
                                <th
                                    class="p-4 text-xs font-black text-gray-400 uppercase text-center"
                                >
                                    Total Inscrits
                                </th>
                                <th
                                    class="p-4 text-xs font-black text-emerald-500 uppercase text-center"
                                >
                                    Admis
                                </th>
                                <th
                                    class="p-4 text-xs font-black text-red-400 uppercase text-center"
                                >
                                    Rejetés
                                </th>
                                <th
                                    class="p-4 text-xs font-black text-gray-400 uppercase text-right"
                                >
                                    Taux de Réussite
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr
                                v-for="archive in historique"
                                :key="archive.id"
                                class="hover:bg-gray-50 transition-colors"
                            >
                                <td
                                    class="p-4 text-sm font-black text-indigo-600 uppercase"
                                >
                                    {{ archive.nom }}
                                </td>
                                <td
                                    class="p-4 text-sm font-bold text-gray-700 text-center"
                                >
                                    {{ archive.total_inscrits }}
                                </td>
                                <td
                                    class="p-4 text-sm font-black text-emerald-600 text-center"
                                >
                                    {{ archive.total_admis }}
                                </td>
                                <td
                                    class="p-4 text-sm font-bold text-red-500 text-center"
                                >
                                    {{ archive.total_rejetes }}
                                </td>
                                <td
                                    class="p-4 text-sm font-bold text-gray-800 text-right"
                                >
                                    {{
                                        archive.total_inscrits > 0
                                            ? Math.round(
                                                  (archive.total_admis /
                                                      archive.total_inscrits) *
                                                      100,
                                              )
                                            : 0
                                    }}%
                                </td>
                            </tr>
                            <tr v-if="historique.length === 0">
                                <td
                                    colspan="5"
                                    class="p-8 text-center text-xs text-gray-400 uppercase font-bold italic"
                                >
                                    Aucune session trouvée dans le système.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
