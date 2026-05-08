<script setup>
import { ref, computed } from 'vue';
import CandidatLayout from '@/Layouts/CandidatLayout.vue';
import SelectionView from '@/Pages/Candidat/Partials/SelectionView.vue';
import TrackingView from '@/Pages/Candidat/Partials/TrackingView.vue';
import CandidatureModal from '@/Pages/Candidat/Partials/CandidatureModal.vue';

const isModalOpen = ref(false);
const selectedFiliere = ref(null);

const openRegistration = (filiere) => {
    selectedFiliere.value = filiere;
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
    selectedFiliere.value = null;
};

const props = defineProps({
    mode: String,
    etablissements: Array,
    candidature: Object,
    programme: Object
});

const selectedEtab = ref(null);

const selectEtab = (etab) => selectedEtab.value = etab;
const resetSelection = () => selectedEtab.value = null;

</script>

<template>
    <CandidatLayout>
        <template #header>
            <h2 class="font-black text-xl text-gray-800 leading-tight uppercase italic">
                {{ mode === 'SELECTION' ? 'Portail de Candidature' : 'Suivi de Dossier' }}
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <div v-if="mode === 'SELECTION'">
                    <SelectionView 
                        :etablissements="etablissements" 
                        :selectedEtab="selectedEtab"
                        @select-etab="selectEtab"
                        @back="resetSelection"

                        @select-filiere="openRegistration"
                    />
                </div>

                
                <div v-else>
                    <TrackingView :candidature="candidature" :programme="programme" />
                </div>

            </div>
        </div>
        <CandidatureModal 
            :show="isModalOpen" 
            :filiere="selectedFiliere"
            @close="closeModal"
        />
    </CandidatLayout>
</template>