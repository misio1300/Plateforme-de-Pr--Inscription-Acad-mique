<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import Modal from "@/Components/Modal.vue";
import TextInput from "@/Components/TextInput.vue";
import InputError from "@/Components/InputError.vue";
import { Head, Link, useForm, router } from "@inertiajs/vue3";
import { ref } from "vue";

const props = defineProps({
    etablissement: Object,
    filieres: Array,
});

// État pour controler le modal
const showModal = ref(false);
const isEditing = ref(false);
const selectedFiliere = ref(null);

const form = useForm({
    nom: "",
});

// pour création
const openCreateModal = () => {
    isEditing.value = false;
    selectedFiliere.value = null;
    form.reset();
    form.clearErrors();
    showModal.value = true;
};

// pour édition
const openEditModal = (filiere) => {
    isEditing.value = true;
    selectedFiliere.value = filiere;
    form.nom = filiere.nom;
    form.clearErrors();
    showModal.value = true;
};

const submit = () => {
    if (isEditing.value) {
        form.put(
            route("superadmin.filieres.update", selectedFiliere.value.id),
            {
                onSuccess: () => closeModal(),
            },
        );
    } else {
        form.post(route("superadmin.filieres.store", props.etablissement.id), {
            onSuccess: () => closeModal(),
        });
    }
};

const closeModal = () => {
    showModal.value = false;
    form.reset();
};

const toggleFiliere = (id) => {
    router.patch(
        route("superadmin.filieres.toggle", id),
        {},
        {
            preserveScroll: true,
        },
    );
};

const deleteFiliere = (id) => {
    if (
        confirm(
            "Supprimer cette filière? Cela peut affecter les inscriptions en cours.",
        )
    ) {
        router.delete(route("superadmin.filieres.destroy", id));
    }
};
</script>

<template>
    <Head :title="`Filières - ${etablissement.code}`" />

    <AdminLayout>
        <div class="mb-8">
            <nav
                class="flex text-sm text-gray-500 mb-4 bg-white p-3 rounded-lg shadow-sm w-fit border"
            >
                <Link
                    :href="route('superadmin.etablissements.index')"
                    class="hover:text-indigo-900 transition"
                    >Établissements</Link
                >
                <span class="mx-2">/</span>
                <span class="font-bold text-gray-800">{{
                    etablissement.nom
                }}</span>
            </nav>

            <div class="flex justify-between items-center">
                <div>
                    <h1
                        class="text-2xl font-black text-gray-800 uppercase tracking-tight"
                    >
                        Gestion des Filières
                    </h1>
                    <p class="text-gray-500 text-sm">
                        Établissement:
                        <span class="font-mono font-bold">{{
                            etablissement.code
                        }}</span>
                    </p>
                </div>
                <PrimaryButton @click="openCreateModal">
                    + Ajouter une Filière
                </PrimaryButton>
            </div>
        </div>

        <div
            class="bg-white shadow-sm rounded-xl border border-gray-200 overflow-hidden"
        >
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <!-- ... table headers ... -->
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    <tr v-for="filiere in filieres" :key="filiere.id">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">
                            {{ filiere.nom }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <button
                                @click="toggleFiliere(filiere.id)"
                                :class="
                                    filiere.est_actif
                                        ? 'bg-green-50 text-green-900 border-green-200'
                                        : 'bg-gray-100 text-gray-500 border-gray-200'
                                "
                                class="px-4 py-1 rounded-full text-[10px] font-black uppercase border transition hover:opacity-80"
                            >
                                {{ filiere.est_actif ? "Active" : "Inactive" }}
                            </button>
                        </td>
                        <td class="px-6 py-4 text-right text-sm font-medium">
                            <button
                                @click="openEditModal(filiere)"
                                class="text-indigo-400 hover:text-indigo-900 font-bold mr-4 transition"
                            >
                                Modifier
                            </button>
                            <button
                                @click="deleteFiliere(filiere.id)"
                                class="text-red-400 hover:text-red-600 font-bold"
                            >
                                Supprimer
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Modal :show="showModal" @close="closeModal">
            <div class="p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-6">
                    {{ isEditing ? "Modifier la Filière" : "Nouvelle Filière" }}
                </h2>

                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700"
                            >Nom du cursus</label
                        >
                        <TextInput
                            v-model="form.nom"
                            class="mt-1 block w-full"
                            required
                        />
                        <InputError :message="form.errors.nom" class="mt-1" />
                    </div>

                    <div class="mt-6 flex justify-end gap-3">
                        <button
                            type="button"
                            @click="closeModal"
                            class="text-sm text-gray-500 hover:underline"
                        >
                            Annuler
                        </button>
                        <PrimaryButton :processing="form.processing">
                            {{ isEditing ? "Mettre à jour" : "Enregistrer" }}
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </Modal>
    </AdminLayout>
</template>
