<script setup>
import { ref } from 'vue';
import CandidatLayout from '@/Layouts/CandidatLayout.vue';
import SelectionView from './Partials/SelectionView.vue';
import TrackingView from './Partials/TrackingView.vue';
import CandidatureModal from './Partials/CandidatureModal.vue';

const props = defineProps({
    mode: String,
    etablissements: Array,
    candidature: Object,
    programme: Object
});

const isModalOpen = ref(false);
const selectedFiliere = ref(null);

const openRegistration = (filiere) => {
    selectedFiliere.value = filiere;
    isModalOpen.value = true;
};
</script>

<template>
    <CandidatLayout>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <SelectionView 
                    v-if="mode === 'SELECTION'" 
                    :etablissements="etablissements" 
                    @select="openRegistration"
                />

                <TrackingView 
                    v-else 
                    :candidature="candidature" 
                    :programme="programme"
                />

            </div>
        </div>

        <CandidatureModal 
            :show="isModalOpen" 
            :filiere="selectedFiliere"
            @close="isModalOpen = false"
        />
    </CandidatLayout>
</template>