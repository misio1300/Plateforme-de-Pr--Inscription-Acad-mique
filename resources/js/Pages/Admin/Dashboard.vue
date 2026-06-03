<script setup>
import { ref, watch } from "vue";
import { router } from "@inertiajs/vue3";
import EtablAdminLayout from "@/Layouts/EtablAdminLayout.vue";

const props = defineProps({
    admin: Object,
    sessions: Array,
    selectedSession: [String, Number],
    stats: Object,
    chartData: Array,
    historique: Array,
});

const currentSessionId = ref(props.selectedSession);

watch(currentSessionId, (newSessionId) => {
    router.get(
        window.location.pathname,
        { session_id: newSessionId },
        { preserveState: true, replace: true },
    );
});
</script>

<template>
    <EtablAdminLayout>
        <template #header>
            <div
                class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 w-full"
            >
                <div>
                    <h2
                        class="font-black text-xl text-gray-800 leading-tight uppercase italic"
                    >
                        Tableau de Bord Analytique
                    </h2>
                    <p
                        class="text-xs text-gray-500 font-bold uppercase tracking-wider mt-1"
                    >
                        Espace Administration — {{ admin.name }}
                    </p>
                </div>

                <!-- Dropdown de Sessão Académica -->
                <div
                    class="flex items-center space-x-2 bg-white p-2 rounded-xl shadow-sm border border-gray-100"
                >
                    <label
                        for="session_filter"
                        class="text-[10px] font-black uppercase text-gray-400 tracking-wider pl-2"
                    >
                        Saison:
                    </label>
                    <select
                        id="session_filter"
                        v-model="currentSessionId"
                        class="border-0 bg-transparent text-xs font-black text-indigo-600 uppercase focus:ring-0 cursor-pointer"
                    >
                        <option value="tous">
                            Toutes les Sessions (Global)
                        </option>
                        <option
                            v-for="session in sessions"
                            :key="session.id"
                            :value="session.id"
                        >
                            {{ session.nom }}
                            {{ session.est_actif ? "([En Cours])" : "" }}
                        </option>
                    </select>
                </div>
            </div>
        </template>

        <div class="py-12 space-y-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Grid de Cartões Estatísticos -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Total Filières -->
                <div
                    class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between"
                >
                    <div>
                        <span
                            class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-1"
                            >Filières Actives</span
                        >
                        <span
                            class="text-3xl font-black text-gray-800 italic leading-none"
                            >{{ stats.total_filieres }}</span
                        >
                    </div>
                    <div class="p-3 bg-indigo-50 rounded-xl text-indigo-600">
                        <i class="fas fa-graduation-cap text-xl"></i>
                    </div>
                </div>

                <!-- Total Inscriptions -->
                <div
                    class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between"
                >
                    <div>
                        <span
                            class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-1"
                            >Candidatures Totales</span
                        >
                        <span
                            class="text-3xl font-black text-indigo-600 italic leading-none"
                            >{{ stats.total_candidatures }}</span
                        >
                    </div>
                    <div class="p-3 bg-indigo-50 rounded-xl text-indigo-600">
                        <i class="fas fa-folder-open text-xl"></i>
                    </div>
                </div>

                <!-- Candidatures Annulées (Soft Deletes / Desistências) -->
                <div
                    class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between"
                >
                    <div>
                        <span
                            class="text-[10px] font-black text-red-400 uppercase tracking-widest block mb-1"
                            >Dossiers Annulés</span
                        >
                        <span
                            class="text-3xl font-black text-red-600 italic leading-none"
                            >{{ stats.candidatures_annulees }}</span
                        >
                    </div>
                    <div class="p-3 bg-red-50 rounded-xl text-red-500">
                        <i class="fas fa-user-slash text-xl"></i>
                    </div>
                </div>

                <!-- Inscriptions Récentes (Últimos 7 dias) -->
                <div
                    class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between"
                >
                    <div>
                        <span
                            class="text-[10px] font-black text-green-400 uppercase tracking-widest block mb-1"
                            >Flux (7 Derniers Jours)</span
                        >
                        <span
                            class="text-3xl font-black text-green-600 italic leading-none"
                            >+{{ stats.inscriptions_recentes }}</span
                        >
                    </div>
                    <div class="p-3 bg-green-50 rounded-xl text-green-500">
                        <i class="fas fa-chart-line text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Secção de Gráfico e Histórico Curto -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div
                    class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm lg:col-span-2"
                >
                    <div class="mb-6">
                        <h3
                            class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] italic"
                        >
                            Performance Logistique des Filières
                        </h3>
                        <p class="text-xs text-gray-500 font-medium mt-1">
                            Volume de demandes d'inscription reçues par
                            spécialité.
                        </p>
                    </div>

                    <div v-if="chartData.length > 0" class="space-y-4">
                        <div
                            v-for="item in chartData"
                            :key="item.code"
                            class="space-y-1"
                        >
                            <div
                                class="flex justify-between text-xs font-bold text-gray-700"
                            >
                                <span class="truncate max-w-xs uppercase">{{
                                    item.code
                                }}</span>
                                <span class="font-black italic text-indigo-600"
                                    >{{ item.candidats_count }} candidats</span
                                >
                            </div>
                            <div
                                class="w-full bg-gray-50 h-3 rounded-full overflow-hidden border border-gray-100 p-[2px]"
                            >
                                <div
                                    class="bg-gradient-to-r from-indigo-500 to-indigo-600 h-full rounded-full transition-all duration-1000"
                                    :style="{
                                        width:
                                            stats.total_candidatures > 0
                                                ? (item.candidats_count /
                                                      stats.total_candidatures) *
                                                      100 +
                                                  '%'
                                                : '0%',
                                    }"
                                ></div>
                            </div>
                        </div>
                    </div>
                    <div
                        v-else
                        class="h-48 flex flex-col items-center justify-center border-2 border-dashed border-gray-100 rounded-xl text-gray-400 text-xs font-bold uppercase"
                    >
                        <i
                            class="fas fa-chart-bar text-2xl mb-2 text-gray-200"
                        ></i>
                        Aucune donnée d'inscription pour cette période
                    </div>
                </div>

                <div
                    class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between relative overflow-hidden"
                >
                    <!-- Ícone de fundo decorativo em cinza muito claro, quase invisível -->
                    <div
                        class="absolute -right-10 -bottom-10 opacity-5 text-[120px] text-gray-400 font-black italic select-none"
                    >
                        i
                    </div>

                    <div>
                        <!-- Título em cinza escuro corporativo -->
                        <h3
                            class="font-bold text-xs uppercase tracking-wider text-gray-700 mb-4"
                        >
                            Piliers du Système Admin
                        </h3>

                        <!-- Lista com texto em cinza de leitura confortável (text-gray-600) -->
                        <ul class="space-y-3 text-xs text-gray-600">
                            <!-- Primeiro Item -->
                            <li class="flex items-start">
                                <!-- Ícone verde-esmeralda ajustado para fundo claro -->
                                <i
                                    class="fas fa-check-circle text-emerald-600 mt-0.5 mr-2 shrink-0"
                                ></i>
                                <p>
                                    Les statistiques affichées ici englobent
                                    <span class="font-semibold text-gray-900"
                                        >tous les flux historiques</span
                                    >, y compris les dossiers retirés par les
                                    étudiants.
                                </p>
                            </li>

                            <!-- Segundo Item -->
                            <li class="flex items-start">
                                <!-- Ícone âmbar ajustado para fundo claro -->
                                <i
                                    class="fas fa-exclamation-triangle text-amber-600 mt-0.5 mr-2 shrink-0"
                                ></i>
                                <p>
                                    L'onglet de gestion de dossiers ("Gérer")
                                    n'affiche que les
                                    <span class="font-semibold text-gray-900"
                                        >flux actifs et vivants</span
                                    >
                                    de la session en cours.
                                </p>
                            </li>
                        </ul>
                    </div>

                    <!-- Linha de rodapé discreta com borda suave -->
                    <div
                        class="mt-6 pt-4 border-t border-gray-200 text-[10px] uppercase tracking-wider font-semibold text-gray-400"
                    >
                        Établissement ID Scoped: #{{ admin.etablissement_id }}
                    </div>
                </div>
            </div>

            <!-- Tabela Cronológica de Histórico de Sessões Académicas -->
            <div
                class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden"
            >
                <div class="p-6 border-b border-gray-50">
                    <h3
                        class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] italic"
                    >
                        Rétrospective Chronologique des Sessions
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="bg-gray-50 border-b border-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-wider"
                            >
                                <th class="p-4 pl-6">Saison Académique</th>
                                <th class="p-4 text-center">Inscrits Finaux</th>
                                <th class="p-4 text-center">
                                    Dossiers Validés
                                </th>
                                <th class="p-4 text-center">
                                    Dossiers Rejetés
                                </th>
                                <th class="p-4 pr-6 text-right">
                                    Statut Session
                                </th>
                            </tr>
                        </thead>
                        <tbody
                            class="divide-y divide-gray-50 text-xs font-bold text-gray-600"
                        >
                            <tr
                                v-for="row in historique"
                                :key="row.id"
                                class="hover:bg-gray-50/50 transition-colors"
                            >
                                <td
                                    class="p-4 pl-6 font-black uppercase text-gray-800"
                                >
                                    {{ row.nom }}
                                </td>
                                <td
                                    class="p-4 text-center font-black text-indigo-600"
                                >
                                    {{ row.total_inscrits }}
                                </td>
                                <td class="p-4 text-center text-green-600">
                                    {{ row.total_admis }}
                                </td>
                                <td class="p-4 text-center text-red-500">
                                    {{ row.total_rejetes }}
                                </td>
                                <td class="p-4 pr-6 text-right">
                                    <span
                                        class="inline-block px-3 py-1 rounded-full text-[9px] font-black uppercase italic tracking-wider"
                                        :class="
                                            row.est_actif
                                                ? 'bg-green-50 text-green-700 border border-green-200'
                                                : 'bg-gray-100 text-gray-400'
                                        "
                                    >
                                        {{
                                            row.est_actif
                                                ? "Active / Ouverte"
                                                : "Clôturée"
                                        }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </EtablAdminLayout>
</template>
