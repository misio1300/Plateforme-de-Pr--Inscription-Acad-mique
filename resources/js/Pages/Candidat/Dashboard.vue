<script setup>
import { ref, computed } from "vue";
import CandidatLayout from "@/Layouts/CandidatLayout.vue";
import SelectionView from "@/Pages/Candidat/Partials/SelectionView.vue";
import TrackingView from "@/Pages/Candidat/Partials/TrackingView.vue";
import CandidatureModal from "@/Pages/Candidat/Partials/CandidatureModal.vue";

const isModalOpen = ref(false);
const selectedFiliere = ref(null);

const openModal = (filiere = null) => {
    selectedFiliere.value = filiere || props.candidature?.filiere;
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
};

const props = defineProps({
    mode: String,
    candidature: Object,
    sessionOuverte: Boolean,
    infoSession: Object,
    message: String,
    etablissements: Array,
});

const selectedEtab = ref(null);

const selectEtab = (etab) => (selectedEtab.value = etab);
const resetSelection = () => (selectedEtab.value = null);
</script>

<template>
    <CandidatLayout>
        <template #header>
            <h2
                class="font-black text-xl text-gray-800 leading-tight uppercase italic"
            >
                {{
                    mode === "SELECTION"
                        ? "Portail de Candidature"
                        : mode === "TRACKING"
                          ? "Suivi de Dossier"
                          : "Espace Candidat"
                }}
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div
                    v-if="mode === 'CANCELED'"
                    class="bg-red-50/60 border-l-4 border-red-500 p-5 rounded-r-xl shadow-sm animate-in fade-in duration-300"
                >
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mt-0.5">
                            <svg
                                class="h-5 w-5 text-red-500"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"
                                />
                            </svg>
                        </div>

                        <div class="ml-3.5">
                            <h3
                                class="text-xs font-bold text-red-900 uppercase tracking-wider"
                            >
                                Candidature Annulée
                            </h3>

                            <div
                                class="mt-1.5 text-xs text-red-800 font-medium leading-relaxed"
                            >
                                <p>{{ message }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    v-else-if="mode === 'CLOSED'"
                    class="bg-amber-50/60 border-l-4 border-amber-500 p-5 rounded-r-xl shadow-sm animate-in fade-in duration-300"
                >
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mt-0.5">
                            <i class="fas fa-lock text-amber-500 text-sm"></i>
                        </div>

                        <div class="ml-3.5">
                            <h3
                                class="text-xs font-bold text-amber-950 uppercase tracking-wider"
                            >
                                Inscriptions Fermées
                            </h3>

                            <div
                                class="mt-1.5 text-xs text-amber-900 font-medium leading-relaxed space-y-1.5"
                            >
                                <p>
                                    Les inscriptions pour la session académique
                                    ne sont pas actives actuellement.
                                </p>
                                <p
                                    v-if="infoSession"
                                    class="text-amber-950/80 text-[11px] bg-amber-100/50 px-2 py-1 rounded inline-block font-semibold border border-amber-200/60"
                                >
                                    Dernière session :
                                    {{ infoSession.annee_universitaire }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-else-if="mode === 'SELECTION'">
                    <SelectionView
                        :etablissements="etablissements"
                        :selectedEtab="selectedEtab"
                        @select-etab="selectEtab"
                        @back="resetSelection"
                        @select-filiere="openModal"
                    />
                </div>

                <div v-else>
                    <TrackingView
                        :candidature="candidature"
                        @request-edit="openModal()"
                    />
                </div>
            </div>
        </div>
        <CandidatureModal
            :show="isModalOpen"
            :filiere="selectedFiliere"
            :candidature="candidature"
            @close="closeModal"
        />
    </CandidatLayout>
</template>
