<script setup>
import { ref } from "vue";
import { useForm, Head, Link } from "@inertiajs/vue3";
import EtablAdminLayout from "@/Layouts/EtablAdminLayout.vue";
import Swal from "sweetalert2";
const props = defineProps({
    candidature: Object,
});

const form = useForm({
    statut: props.candidature.statut,
    motif_rejet: props.candidature.motif_rejet || "",
});

const selectedDoc = ref(null);

const submitDecision = (newStatus) => {
    form.statut = newStatus;
    form.put(route("admin.candidatures.status.update", props.candidature.id));
};

const openDocument = (doc) => {
    selectedDoc.ref = doc;
    window.open(`/storage/${doc.chemin_fichier}`, "_blank");
};
</script>

<template>
    <Head :title="'Examen: ' + candidature.user.nom" />

    <EtablAdminLayout>
        <template #header>
            <h2 class="font-semibold text-gray-700">
                {{ candidature.filiere.nom }}
            </h2>
            <div class="flex justify-between items-center gap-4">
                <div class="flex items-center space-x-4">
                    <nav
                        class="flex text-sm text-gray-500 mb-4 bg-white p-3 rounded-lg shadow-sm w-fit border"
                    >
                        <Link
                            :href="route('admin.candidatures.index')"
                            class="hover:text-indigo-900 transition"
                            >Candidatures</Link
                        >
                        <span class="mx-2">/</span>
                        <span class="font-bold text-gray-800"
                            >Dossier #{{ candidature.id }} -
                            {{ candidature.user?.nom }}
                            {{ candidature.user?.prenom }}</span
                        >
                    </nav>
                </div>
                <span
                    class="px-4 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-black uppercase italic"
                >
                    Statut Actuel: {{ candidature.statut }}
                </span>
            </div>
        </template>

        <div class="py-12">
            <div
                class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-8"
            >
                <div class="lg:col-span-2 space-y-6">
                    <div
                        class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100"
                    >
                        <h3
                            class="text-sm font-black uppercase text-indigo-500 mb-6 italic"
                        >
                            Informations Personnelles
                        </h3>

                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <p
                                    class="text-[10px] text-gray-400 uppercase font-black"
                                >
                                    Code Massar
                                </p>
                                <p class="text-sm font-bold text-gray-800">
                                    {{ candidature.code_massar }}
                                </p>
                            </div>
                            <div>
                                <p
                                    class="text-[10px] text-gray-400 uppercase font-black"
                                >
                                    CIN
                                </p>
                                <p class="text-sm font-bold text-gray-800">
                                    {{ candidature.cin }}
                                </p>
                            </div>
                            <div>
                                <p
                                    class="text-[10px] text-gray-400 uppercase font-black"
                                >
                                    Date de Naissance
                                </p>
                                <p class="text-sm font-bold text-gray-800">
                                    {{ candidature.date_naissance }}
                                </p>
                            </div>
                            <div>
                                <p
                                    class="text-[10px] text-gray-400 uppercase font-black"
                                >
                                    Moyenne BAC
                                </p>
                                <p class="text-lg font-black text-indigo-600">
                                    {{ candidature.moyenne_bac }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div
                        v-if="
                            form.statut === 'REJETE' ||
                            form.statut === 'CORRECTION' ||
                            candidature.statut === 'CORRECTION'
                        "
                        class="bg-amber-50 p-6 rounded-3xl border-2 border-dashed border-amber-200"
                    >
                        <label
                            class="block text-xs font-black uppercase text-amber-700 mb-2 italic"
                        >
                            Motif de Rejet ou Instructions de Correction
                        </label>
                        <textarea
                            v-model="form.motif_rejet"
                            rows="4"
                            class="w-full border-none bg-white rounded-2xl focus:ring-amber-500 text-sm shadow-inner"
                            placeholder="Ex: La photo du CIN n'est pas lisible, veuillez la renvoyer..."
                        ></textarea>
                        <div
                            v-if="form.errors.motif_rejet"
                            class="text-red-500 text-xs mt-1 font-bold"
                        >
                            {{ form.errors.motif_rejet }}
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div
                            v-if="
                                candidature.statut === 'CORRECTION' ||
                                candidature.statut === 'EN_VERIFICATION'
                            "
                        >
                            <button
                                @click="submitDecision('VALIDE')"
                                :disabled="form.processing"
                                class="px-8 py-4 bg-green-600 text-white rounded-2xl font-black text-xs uppercase italic hover:bg-green-700 shadow-lg shadow-green-100 transition-all flex-1"
                            >
                                <i class="fas fa-check-circle mr-2"></i> Valider
                                la Candidature
                            </button>
                        </div>
                        <div v-if="candidature.statut === 'EN_VERIFICATION'">
                            <button
                                @click="submitDecision('CORRECTION')"
                                :disabled="form.processing"
                                class="px-8 py-4 bg-amber-500 text-white rounded-2xl font-black text-xs uppercase italic hover:bg-amber-600 shadow-lg shadow-amber-100 transition-all flex-1"
                            >
                                <i class="fas fa-tools mr-2"></i> Demander
                                Correction
                            </button>
                        </div>
                        <div v-if="candidature.statut === 'EN_VERIFICATION'">
                            <button
                                @click="submitDecision('REJETE')"
                                :disabled="form.processing"
                                class="px-8 py-4 bg-red-600 text-white rounded-2xl font-black text-xs uppercase italic hover:bg-red-700 shadow-lg shadow-red-100 transition-all flex-1"
                            >
                                <i class="fas fa-times-circle mr-2"></i> Rejeter
                                Définitivement
                            </button>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3
                        class="text-sm font-black uppercase text-gray-400 italic px-2"
                    >
                        Pièces Justificatives
                    </h3>

                    <div
                        v-for="doc in candidature.documents"
                        :key="doc.id"
                        @click="openDocument(doc)"
                        class="group bg-white p-4 rounded-2xl border border-gray-100 shadow-sm hover:border-indigo-500 cursor-pointer transition-all flex items-center justify-between"
                    >
                        <div class="flex items-center">
                            <div
                                class="h-10 w-10 bg-gray-50 rounded-xl flex items-center justify-center text-gray-400 group-hover:bg-indigo-50 group-hover:text-indigo-500"
                            >
                                <i
                                    :class="
                                        doc.type.includes('IMAGE')
                                            ? 'fas fa-image'
                                            : 'fas fa-file-pdf'
                                    "
                                ></i>
                            </div>
                            <div class="ml-4">
                                <p
                                    class="text-xs font-black text-gray-700 uppercase italic"
                                >
                                    {{ doc.type }}
                                </p>
                                <p class="text-[10px] text-gray-400 uppercase">
                                    Cliquez pour voir
                                </p>
                            </div>
                        </div>
                        <i
                            class="fas fa-external-link-alt text-[10px] text-gray-300 group-hover:text-indigo-500"
                        ></i>
                    </div>

                    <div
                        v-if="candidature.documents.length === 0"
                        class="text-center p-8 border-2 border-dashed border-gray-100 rounded-3xl"
                    >
                        <p
                            class="text-xs font-bold text-gray-300 uppercase italic"
                        >
                            Aucun document téléversé
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </EtablAdminLayout>
</template>
