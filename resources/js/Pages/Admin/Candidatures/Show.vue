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

const handleDecision = (newStatus) => {
    if (newStatus === "VALIDE") {
        Swal.fire({
            title: "Valider ce dossier ?",
            text: "Le statut de la candidature passera en 'Validé'.",
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#16a34a",
            cancelButtonColor: "#6b7280",
            confirmButtonText: "Oui, valider",
            cancelButtonText: "Annuler",
        }).then((result) => {
            if (result.isConfirmed) {
                form.statut = "VALIDE";
                form.put(
                    route(
                        "admin.candidatures.status.update",
                        props.candidature.id,
                    ),
                );
            }
        });
    } else if (newStatus === "REJETE") {
        Swal.fire({
            title: "Motif du Rejet",
            text: "Veuillez spécifier la raison du rejet de cette candidature :",
            input: "textarea",
            inputPlaceholder: "Ex: Le document CIN est illisible...",
            inputAttributes: {
                "aria-label": "Motif du rejet",
            },
            showCancelButton: true,
            confirmButtonColor: "#dc2626",
            cancelButtonColor: "#6b7280",
            confirmButtonText: "Rejeter définitivement",
            cancelButtonText: "Annuler",
            inputValidator: (value) => {
                if (!value) {
                    return "Vous devez obligatoirement fournir un motif de rejet !";
                }
            },
        }).then((result) => {
            if (result.isConfirmed) {
                form.statut = "REJETE";
                form.motif_rejet = result.value;
                form.put(
                    route(
                        "admin.candidatures.status.update",
                        props.candidature.id,
                    ),
                );
            }
        });
    }
};

const openDocument = (doc) => {
    selectedDoc.value = doc; 
    window.open(`/storage/${doc.chemin_fichier}`, "_blank");
};
</script>

<template>
    <Head :title="'Examen: ' + candidature.user.nom" />

    <EtablAdminLayout>
        <template #header>
            <h2
                class="font-black text-xl text-gray-800 uppercase italic leading-tight"
            >
                {{ candidature.filiere.nom }}
            </h2>
            <div
                class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mt-2"
            >
                <nav
                    class="flex text-xs text-gray-500 bg-white p-3 rounded-xl shadow-sm border border-gray-100 font-bold uppercase tracking-tight"
                >
                    <Link
                        :href="route('admin.candidatures.index')"
                        class="hover:text-indigo-600 transition"
                    >
                        Candidatures
                    </Link>
                    <span class="mx-2">/</span>
                    <span class="text-gray-800 font-black">
                        Dossier #{{ candidature.id }} —
                        {{ candidature.user?.nom }}
                        {{ candidature.user?.prenom }}
                    </span>
                </nav>

                <span
                    class="px-4 py-2 bg-indigo-50 border border-indigo-100 text-indigo-700 rounded-full text-xs font-black uppercase italic shadow-sm"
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
                        class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 space-y-8"
                    >
                        <div>
                            <h3
                                class="text-xs font-black uppercase text-indigo-600 tracking-widest mb-4 italic"
                            >
                                Informations Personnelles
                            </h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <p
                                        class="text-[10px] text-gray-400 uppercase font-black"
                                    >
                                        Nom Complet
                                    </p>
                                    <p
                                        class="text-sm font-bold text-gray-800 uppercase"
                                    >
                                        {{ candidature.user?.nom }}
                                        {{ candidature.user?.prenom }}
                                    </p>
                                </div>
                                <div>
                                    <p
                                        class="text-[10px] text-gray-400 uppercase font-black"
                                    >
                                        Genre (Sexe)
                                    </p>
                                    <p
                                        class="text-sm font-bold text-gray-800 uppercase"
                                    >
                                        {{ candidature.sexe }}
                                    </p>
                                </div>
                                <div>
                                    <p
                                        class="text-[10px] text-gray-400 uppercase font-black"
                                    >
                                        Date & Lieu de Naissance
                                    </p>
                                    <p class="text-sm font-bold text-gray-800">
                                        {{ candidature.date_naissance }} à
                                        {{ candidature.lieu_naissance }}
                                    </p>
                                </div>
                                <div>
                                    <p
                                        class="text-[10px] text-gray-400 uppercase font-black"
                                    >
                                        Nationalité
                                    </p>
                                    <p
                                        class="text-sm font-bold text-gray-800 uppercase"
                                    >
                                        {{ candidature.nationalite }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <hr class="border-gray-100" />

                        <div>
                            <h3
                                class="text-xs font-black uppercase text-indigo-600 tracking-widest mb-4 italic"
                            >
                                Coordonnées & Résidence
                            </h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <p
                                        class="text-[10px] text-gray-400 uppercase font-black"
                                    >
                                        Téléphone
                                    </p>
                                    <p class="text-sm font-bold text-gray-800">
                                        {{ candidature.telephone }}
                                    </p>
                                </div>
                                <div>
                                    <p
                                        class="text-[10px] text-gray-400 uppercase font-black"
                                    >
                                        Ville de Résidence
                                    </p>
                                    <p
                                        class="text-sm font-bold text-gray-800 uppercase"
                                    >
                                        {{ candidature.ville_residence }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <hr class="border-gray-100" />

                        <div>
                            <h3
                                class="text-xs font-black uppercase text-indigo-600 tracking-widest mb-4 italic"
                            >
                                Profil Académique (Baccalauréat)
                            </h3>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">
                                <div>
                                    <p
                                        class="text-[10px] text-gray-400 uppercase font-black"
                                    >
                                        Code Massar
                                    </p>
                                    <p
                                        class="text-sm font-bold text-gray-800 font-mono"
                                    >
                                        {{ candidature.code_massar }}
                                    </p>
                                </div>
                                <div>
                                    <p
                                        class="text-[10px] text-gray-400 uppercase font-black"
                                    >
                                        CIN
                                    </p>
                                    <p
                                        class="text-sm font-bold text-gray-800 font-mono uppercase"
                                    >
                                        {{ candidature.cin }}
                                    </p>
                                </div>
                                <div>
                                    <p
                                        class="text-[10px] text-gray-400 uppercase font-black"
                                    >
                                        Année & Série
                                    </p>
                                    <p
                                        class="text-sm font-bold text-gray-800 uppercase"
                                    >
                                        {{ candidature.annee_bac }} —
                                        {{ candidature.serie_bac }}
                                    </p>
                                </div>
                                <div>
                                    <p
                                        class="text-[10px] text-gray-400 uppercase font-black"
                                    >
                                        Moyenne BAC
                                    </p>
                                    <p
                                        class="text-lg font-black text-indigo-600"
                                    >
                                        {{ candidature.moyenne_bac }} / 20
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        v-if="candidature.motif_rejet"
                        class="bg-red-50 p-6 rounded-3xl border border-red-100 text-xs text-red-800 font-bold"
                    >
                        <i class="fas fa-exclamation-circle mr-2"></i> Motif du
                        rejet historique : "{{
                            candidature.motif_rejet
                        }}"
                    </div>

                    <div
                        v-if="candidature.statut === 'EN_VERIFICATION'"
                        class="flex flex-col sm:flex-row gap-4"
                    >
                        <button
                            @click="handleDecision('VALIDE')"
                            :disabled="form.processing"
                            class="px-8 py-4 bg-green-600 text-white rounded-2xl font-black text-xs uppercase italic hover:bg-green-700 shadow-lg shadow-green-100 transition-all flex-1"
                        >
                            <i class="fas fa-check-circle mr-2"></i> Valider la
                            Candidature
                        </button>

                        <button
                            @click="handleDecision('REJETE')"
                            :disabled="form.processing"
                            class="px-8 py-4 bg-red-600 text-white rounded-2xl font-black text-xs uppercase italic hover:bg-red-700 shadow-lg shadow-red-100 transition-all flex-1"
                        >
                            <i class="fas fa-times-circle mr-2"></i> Rejeter
                            Définitivement
                        </button>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3
                        class="text-xs font-black uppercase text-gray-400 tracking-wider italic px-2"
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
                                class="h-10 w-10 bg-gray-50 rounded-xl flex items-center justify-center text-gray-400 group-hover:bg-indigo-50 group-hover:text-indigo-500 transition-colors"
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
                                    class="text-xs font-black text-gray-700 uppercase italic truncate max-w-[160px]"
                                >
                                    {{ doc.type }}
                                </p>
                                <p
                                    class="text-[10px] text-gray-400 uppercase font-bold tracking-tight"
                                >
                                    Cliquez pour inspecter
                                </p>
                            </div>
                        </div>
                        <i
                            class="fas fa-external-link-alt text-[10px] text-gray-300 group-hover:text-indigo-500 transition-colors"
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
