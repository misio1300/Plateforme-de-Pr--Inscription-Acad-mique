<script setup>
import { ref, computed } from 'vue';
import CandidatLayout from '@/Layouts/CandidatLayout.vue';
import SelectionView from '@/Pages/Candidat/Partials/SelectionView.vue';
import TrackingView from '@/Pages/Candidat/Partials/TrackingView.vue';
import CandidatureModal from '@/Pages/Candidat/Partials/CandidatureModal.vue';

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

                        @select-filiere="openModal"
                    />
                </div>

                
                <div v-else>
                    <TrackingView :candidature="candidature" 
                        :programme="programme" 
                        @request-edit="openModal()" />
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