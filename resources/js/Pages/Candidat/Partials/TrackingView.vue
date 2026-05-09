<script setup>
import { computed } from "vue";
import { Link, useForm } from "@inertiajs/vue3";

const props = defineProps({
    candidature: Object,
    programme: Object,
});

const emit = defineEmits(["request-edit"]);

const canEdit = computed(() => {
    return ["SOUMIS", "CORRECTION"].includes(props.candidature.statut);
});

const form = useForm({});

const steps = [
    { id: "SOUMIS", label: "Soumission", icon: "fa-paper-plane" },
    { id: "EN_VERIFICATION", label: "Vérification", icon: "fa-search" },
    { id: "VALIDE", label: "Décision Final", icon: "fa-check-circle" },
];

const currentStepIndex = computed(() => {
    const status = props.candidature.statut;
    if (status === "SOUMIS") return 0;
    if (status === "EN_VERIFICATION" || status === "CORRECTION") return 1;
    if (status === "VALIDE" || status === "REJETE") return 2;
    return 0;
});

const cancelCandidature = () => {
    if (
        confirm(
            "Êtes-vous sûr de vouloir annuler votre candidature ? Cette action éteindra votre dossier actuel.",
        )
    ) {
        form.delete(route("candidat.candidature.destroy", props.candidature.id));
    }
};
</script>

<template>
    <div class="space-y-6 animate-in fade-in duration-700">
        <div
            class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col md:flex-row justify-between items-center"
        >
            <div class="flex items-center space-x-4">
                <div class="p-4 bg-indigo-50 rounded-full text-indigo-600">
                    <i class="fas fa-file-alt text-2xl"></i>
                </div>
                <div>
                    <h2
                        class="text-xl font-black text-gray-800 uppercase italic leading-tight"
                    >
                        Candidature #{{ candidature.id }}
                    </h2>
                    <p
                        class="text-sm text-gray-500 font-bold uppercase tracking-tighter"
                    >
                        {{ candidature.filiere.nom }} —
                        {{ candidature.filiere.etablissement.nom }}
                    </p>
                </div>
            </div>

            <div
                class="mt-4 md:mt-0 px-4 py-2 rounded-full font-black text-xs uppercase italic border-2"
                :class="{
                    'bg-amber-50 border-amber-200 text-amber-700':
                        candidature.statut === 'SOUMIS',
                    'bg-blue-50 border-blue-200 text-blue-700':
                        candidature.statut === 'EN_VERIFICATION',
                    'bg-green-50 border-green-200 text-green-700':
                        candidature.statut === 'VALIDE',
                    'bg-red-50 border-red-200 text-red-700':
                        candidature.statut === 'REJETE',
                }"
            >
                {{ candidature.statut }}
            </div>
        </div>

        <div class="bg-white p-10 rounded-2xl shadow-sm border border-gray-100">
            <div
                class="relative flex justify-between items-center max-w-3xl mx-auto"
            >
                <div
                    class="absolute h-1 bg-gray-100 w-full top-1/2 -translate-y-1/2 z-0"
                ></div>
                <div
                    class="absolute h-1 bg-indigo-500 transition-all duration-500 top-1/2 -translate-y-1/2 z-0"
                    :style="{
                        width:
                            (currentStepIndex / (steps.length - 1)) * 100 + '%',
                    }"
                ></div>

                <div
                    v-for="(step, index) in steps"
                    :key="step.id"
                    class="relative z-10 flex flex-col items-center"
                >
                    <div
                        class="w-10 h-10 rounded-full flex items-center justify-center transition-all duration-300"
                        :class="
                            index <= currentStepIndex
                                ? 'bg-indigo-600 text-white scale-110 shadow-lg'
                                : 'bg-white border-4 border-gray-100 text-gray-300'
                        "
                    >
                        <i :class="['fas', step.icon, 'text-sm']"></i>
                    </div>
                    <span
                        class="absolute -bottom-8 text-[10px] font-black uppercase tracking-widest whitespace-nowrap"
                        :class="
                            index <= currentStepIndex
                                ? 'text-indigo-600'
                                : 'text-gray-300'
                        "
                    >
                        {{ step.label }}
                    </span>
                </div>
            </div>
        </div>
        <div class="space-y-6 animate-in fade-in duration-700">
            <div class="space-y-4">
                <button
                    v-if="canEdit"
                    @click="$emit('request-edit')"
                    class="w-full p-4 bg-indigo-600 text-white rounded-2xl font-black text-xs uppercase italic hover:bg-indigo-700 transition-all flex items-center justify-center shadow-lg shadow-indigo-100"
                >
                    <i class="fas fa-edit mr-2"></i> Modifier mon Dossier
                </button>
            </div>
        </div>
        <div
            v-if="
                candidature.statut === 'CORRECTION' ||
                candidature.statut === 'REJETE'
            "
            class="mb-6 p-4 rounded-xl border-l-4 shadow-sm"
            :class="
                candidature.statut === 'CORRECTION'
                    ? 'bg-amber-50 border-amber-500'
                    : 'bg-red-50 border-red-500'
            "
        >
            <div class="flex">
                <i
                    :class="[
                        'fas',
                        candidature.statut === 'CORRECTION'
                            ? 'fa-tools text-amber-600'
                            : 'fa-times-circle text-red-600',
                        'mt-1 mr-3 text-lg',
                    ]"
                ></i>
                <div>
                    <h4
                        class="text-sm font-black uppercase italic"
                        :class="
                            candidature.statut === 'CORRECTION'
                                ? 'text-amber-800'
                                : 'text-red-800'
                        "
                    >
                        {{
                            candidature.statut === "CORRECTION"
                                ? "Notes de Correction"
                                : "Motif du Rejet"
                        }}
                    </h4>
                    <p
                        class="text-xs font-bold mt-1 text-gray-700 leading-relaxed"
                    >
                        {{
                            candidature.motif_rejet ||
                            "Aucun détail supplémentaire fourni par l'administration."
                        }}
                    </p>
                </div>
            </div>
        </div>

        <div v-if="candidature.statut === 'VALIDE'" class="mb-6">
            <a
                :href="route('candidat.candidature.download', candidature.id)"
                target="_blank" class="w-full p-6 bg-green-600 text-white rounded-2xl font-black text-sm uppercase italic hover:bg-green-700 transition-all flex items-center justify-center shadow-lg shadow-green-100"
            >
                <i class="fas fa-file-download mr-3 text-xl"></i>
                Télécharger L'ATTESTATION DE DÉPÔT DE DOSSIER (PDF)
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white p-6 rounded-2xl border border-gray-100">
                    <h3
                        class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-4 italic"
                    >
                        Résumé du Dossier
                    </h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 bg-gray-50 rounded-xl">
                            <span
                                class="text-[10px] text-gray-400 uppercase font-bold"
                                >Code Massar</span
                            >
                            <p class="font-bold text-gray-700">
                                {{ candidature.code_massar }}
                            </p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-xl">
                            <span
                                class="text-[10px] text-gray-400 uppercase font-bold"
                                >Moyenne BAC</span
                            >
                            <p class="font-bold text-gray-700">
                                {{ candidature.moyenne_bac }} / 20
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-gray-100">
                    <h3
                        class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-4 italic"
                    >
                        Programme Prévu
                    </h3>
                    <div
                        v-for="(modules, semestre) in programme"
                        :key="semestre"
                        class="mb-4"
                    >
                        <h4
                            class="text-sm font-black text-indigo-600 mb-2 underline decoration-2"
                        >
                            {{ semestre }}
                        </h4>
                        <ul class="grid grid-cols-1 md:grid-cols-2 gap-2">
                            <li
                                v-for="mod in modules"
                                :key="mod"
                                class="text-xs font-bold text-gray-600 flex items-center"
                            >
                                <i
                                    class="fas fa-caret-right mr-2 text-indigo-300"
                                ></i>
                                {{ mod }}
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <button
                    v-if="candidature.statut === 'SOUMIS' || candidature.statut === 'REJETE' || candidature.statut === 'CORRECTION'"
                    @click="cancelCandidature"
                    class="w-full p-4 bg-white border-2 border-red-100 text-red-500 rounded-2xl font-black text-xs uppercase italic hover:bg-red-50 transition-all flex items-center justify-center"
                >
                    <i class="fas fa-trash-alt mr-2"></i> Annuler la Candidature
                </button>

                <div v-if="candidature.statut === 'SOUMIS' || candidature.statut === 'EN_VERIFICATION' || candidature.statut === 'VALIDE'" class="bg-indigo-900 p-6 rounded-2xl text-white">
                    <h3 class="font-black italic uppercase text-sm mb-2">
                        Note Importante
                    </h3>
                    <div v-if="candidature.statut === 'SOUMIS'">
                        <p
                            class="text-[10px] opacity-80 leading-relaxed uppercase"
                        >
                            Votre dossier est soumise. Une notification vous
                            sera envoyée dès qu'un administrateur aura validé
                            vos documents.
                        </p>
                    </div>
                    <div v-if="candidature.statut === 'EN_VERIFICATION'">
                        <p
                            class="text-[10px] opacity-80 leading-relaxed uppercase"
                        >
                            Votre dossier est actuellement en cours de
                            traitement. Une notification vous sera envoyée dès
                            qu'un administrateur aura validé vos documents.
                        </p>
                    </div>
                    <div v-if="candidature.statut === 'VALIDE'">
                        L'administrateur a validé votre dossier. Veuillez
                        télécharger l'attestation de dépôt de dossier.
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
