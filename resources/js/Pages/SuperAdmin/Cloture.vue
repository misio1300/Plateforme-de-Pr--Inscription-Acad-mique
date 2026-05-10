<template>
    <AdminLayout>
        <nav
            class="flex text-sm text-gray-500 mb-4 bg-white p-3 rounded-lg shadow-sm w-fit border"
        >
            <Link
                :href="route('superadmin.dashboard.index')"
                class="hover:text-indigo-900 transition"
                >Accueil</Link
            >
            <span class="mx-2">/</span>
            <span class="font-bold text-gray-800">Clôture de Session</span>
        </nav>
        <div class="max-w-4xl mx-auto py-12 px-4">
            <div
                class="bg-red-50 border-2 border-red-200 rounded-3xl p-8 space-y-6"
            >
                <div class="flex items-center space-x-4 text-red-600">
                    <i class="fas fa-exclamation-triangle text-4xl"></i>
                    <h1 class="text-2xl font-black uppercase italic">
                        Zone de Danger: Clôture de Session
                    </h1>
                </div>

                <div
                    class="bg-white rounded-2xl p-6 shadow-sm space-y-4 text-sm text-gray-600"
                >
                    <h2 class="font-bold text-gray-900 uppercase">
                        Que se passe-t-il à la fermeture de la session ?
                    </h2>
                    <ul class="list-disc pl-5 space-y-2">
                        <li>
                            <strong>Génération de Backup:</strong> Un fichier
                            .sql et un .zip des documents sont créés.
                        </li>
                        <li>
                            <strong>Purge des Données:</strong> Toutes les
                            candidatures actuelles sont supprimées de la base
                            active.
                        </li>
                        <li>
                            <strong>Réinitialisation:</strong> Le système est
                            prêt pour l'année universitaire suivante.
                        </li>
                    </ul>
                </div>

                <div class="flex flex-col items-center space-y-4">
                    <p
                        class="text-xs text-red-500 font-bold uppercase italic text-center"
                    >
                        Attention : Assurez-vous que les administrateurs
                        d'établissements ont déjà téléchargé l'export Excel
                        final avant de continuer.
                    </p>

                    <button
                        @click="handleCloture"
                        class="w-full py-4 bg-red-600 text-white rounded-2xl font-black text-sm uppercase italic hover:bg-red-700 transition-all shadow-xl shadow-red-100"
                    >
                        Démarrer la Clôture Totale
                    </button>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import Swal from "sweetalert2";
import { router, Link } from "@inertiajs/vue3";
import AdminLayout from "@/Layouts/AdminLayout.vue";

const handleCloture = () => {
    Swal.fire({
        title: "ACTION NUCLÉAIRE",
        text: 'Tapez "CONFIRMER" pour effacer toutes les données de la session.',
        input: "text",
        inputPlaceholder: "CONFIRMER",
        icon: "error",
        showCancelButton: true,
        confirmButtonColor: "#ef4444",
        confirmButtonText: "CLÔTURER DÉFINITIVEMENT",
        preConfirm: (value) => {
            if (value !== "CONFIRMER") {
                Swal.showValidationMessage("Vous devez taper CONFIRMER");
            }
        },
    }).then((result) => {
        if (result.isConfirmed) {
            router.post(route("superadmin.cloture.run"));
        }
    });
};
</script>
