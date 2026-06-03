<script setup>
import { computed } from "vue";
import { Link, useForm } from "@inertiajs/vue3";

const props = defineProps({
    candidature: Object,
});

const emit = defineEmits(["request-edit"]);

const canEdit = computed(() => {
    return ["SOUMIS"].includes(props.candidature.statut);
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
    if (status === "EN_VERIFICATION") return 1;
    if (status === "VALIDE" || status === "REJETE") return 2;
    return 0;
});

const cancelCandidature = () => {
    if (
        confirm(
            "Êtes-vous sûr de vouloir annuler votre candidature ? Cette action éteindra votre dossier actuel.",
        )
    ) {
        form.delete(
            route("candidat.candidature.destroy", props.candidature.id),
        );
    }
};
</script>

<template>
    <div class="space-y-6 animate-in fade-in duration-700">
        <div
            class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col md:flex-row justify-between items-center"
        >
            <div class="flex items-center space-x-4">
                <!--<div class="p-4 bg-indigo-50 rounded-full text-indigo-600">
                    <i class="fas fa-file-alt text-2xl"></i>
                </div>-->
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
                class="mt-4 md:mt-0 px-2.5 py-1 rounded-md font-semibold text-[11px] uppercase tracking-wider border"
                :class="{
                    'bg-amber-50 border-amber-200 text-amber-800':
                        candidature.statut === 'SOUMIS',
                    'bg-blue-50 border-blue-200 text-blue-800':
                        candidature.statut === 'EN_VERIFICATION',
                    'bg-emerald-50 border-emerald-200 text-emerald-800':
                        candidature.statut === 'VALIDE',
                    'bg-red-50 border-red-200 text-red-800':
                        candidature.statut === 'REJETE',
                }"
            >
                {{
                    candidature.statut === "SOUMIS"
                        ? "Soumis"
                        : candidature.statut === "EN_VERIFICATION"
                          ? "En Vérification"
                          : candidature.statut === "VALIDE"
                            ? "Validé"
                            : candidature.statut === "REJETE"
                              ? "Rejeté"
                              : candidature.statut
                }}
            </div>
        </div>

        <div
            class="flex flex-col md:flex-row md:items-center justify-between gap-6 w-full pb-10"
        >
            <div
                class="flex-1 bg-white p-10 rounded-2xl shadow-sm border border-gray-100"
            >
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
                                (currentStepIndex / (steps.length - 1)) * 100 +
                                '%',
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
                <div class="flex items-center justify-end gap-3 w-full">
                    <button
                        v-if="canEdit"
                        @click="$emit('request-edit')"
                        class="inline-flex items-center justify-center h-9 px-4 bg-gray-800 text-white rounded-lg font-medium text-xs hover:bg-gray-700 transition-all shadow-sm hover:shadow whitespace-nowrap"
                    >
                        <i class="fas fa-edit mr-2 text-xs text-slate-300"></i>
                        Modifier mon Dossier
                    </button>

                    <button
                        v-if="
                            candidature.statut === 'SOUMIS' ||
                            candidature.statut === 'REJETE'
                        "
                        @click="cancelCandidature"
                        class="inline-flex items-center justify-center h-9 px-4 bg-white border border-slate-200 text-slate-600 rounded-lg font-medium text-xs hover:border-red-200 hover:bg-red-50 hover:text-red-600 transition-all shadow-sm whitespace-nowrap"
                    >
                        <i
                            class="fas fa-trash-alt mr-2 text-xs text-slate-400 group-hover:text-red-500"
                        ></i>
                        Annuler la Candidature
                    </button>
                </div>
            </div>
        </div>

        <div
            v-if="candidature.statut === 'REJETE'"
            class="mb-6 p-5 bg-red-50/60 border-l-4 border-red-500 rounded-r-xl shadow-sm"
        >
            <div class="flex items-start">
                <i
                    class="fas fa-times-circle text-red-500 mt-0.5 mr-3 text-base"
                ></i>

                <div>
                    <h4
                        class="text-xs font-bold text-red-900 uppercase tracking-wider"
                    >
                        Motif du Rejet
                    </h4>

                    <p
                        class="text-xs text-red-800 font-medium mt-1.5 leading-relaxed"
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
                target="_blank"
                class="inline-flex items-center justify-center h-10 px-5 bg-emerald-600 text-white rounded-lg font-medium text-xs uppercase tracking-wider hover:bg-emerald-700 transition-all shadow-sm whitespace-nowrap"
            >
                <i
                    class="fas fa-file-download mr-2 text-sm text-emerald-100"
                ></i>
                Télécharger l'Attestation d'Inscription (PDF)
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
                    <!--où se trouverá le bouton pour download pdf !-->
                    <a
                        :href="
                            route(
                                'candidat.programme.download',
                                candidature.filiere.id,
                            )
                        "
                        target="_blank"
                        class="inline-flex items-center justify-center bg-gray-800 text-white text-xs font-black px-4 py-2.5 rounded-lg hover:bg-gray-700 transition-all uppercase italic shadow-md whitespace-nowrap"
                    >
                        <i class="fas fa-file-download mr-2 text-sm"></i>
                        Télécharger le Programme (PDF)
                    </a>
                </div>
            </div>

            <div class="space-y-4">
                <div
                    v-if="
                        ['SOUMIS', 'EN_VERIFICATION', 'VALIDE'].includes(
                            candidature.statut,
                        )
                    "
                    class="bg-slate-50 border-l-4 border-slate-700 p-5 rounded-r-xl shadow-sm"
                >
                    <h3
                        class="font-bold text-xs text-slate-800 uppercase tracking-wider mb-2 flex items-center"
                    >
                        <i
                            class="fas fa-info-circle mr-2 text-slate-500 text-sm"
                        ></i>
                        Note Importante
                    </h3>

                    <div
                        class="text-xs text-slate-600 leading-relaxed font-medium"
                    >
                        <div v-if="candidature.statut === 'SOUMIS'">
                            <p>
                                Votre dossier a été
                                <span class="font-semibold text-slate-900"
                                    >soumis</span
                                >
                                avec succès. Une notification vous sera envoyée
                                dès qu'un administrateur aura validé vos
                                documents.
                            </p>
                        </div>

                        <div v-if="candidature.statut === 'EN_VERIFICATION'">
                            <p>
                                Votre dossier est actuellement
                                <span class="font-semibold text-slate-900"
                                    >en cours de traitement</span
                                >. Une notification vous sera envoyée dès qu'un
                                administrateur aura validé vos documents.
                            </p>
                        </div>

                        <div v-if="candidature.statut === 'VALIDE'">
                            <p
                                class="text-emerald-700 bg-emerald-50/50 p-2 rounded border border-emerald-100 inline-block"
                            >
                                <i class="fas fa-check-circle mr-1.5"></i>
                                L'administrateur a
                                <span class="font-semibold">validé</span> votre
                                dossier. Veuillez télécharger l'attestation
                                d'inscription ci-dessous.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
