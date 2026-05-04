<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import Modal from "@/Components/Modal.vue";
import TextInput from "@/Components/TextInput.vue";
import InputError from "@/Components/InputError.vue";
import { Head, Link, useForm, router } from "@inertiajs/vue3";
import { ref } from "vue";
//import { route } from "vendor/tightenco/ziggy/src/js";

const props = defineProps({ etablissements: Array });

// État du modal
const isAddingEtab = ref(false);
const isEditing = ref(false);
const selectedEtab = ref(null);

// Formulaire réactive
const form = useForm({
    nom: "",
    code: "",
    logo: "",
});

const openCreateModal = () => {
    isEditing.value = false;
    selectedEtab.value = null;
    form.reset();
    form.clearErrors();
    isAddingEtab.value = true;
};

const openEditModal = (etab) => {
    isEditing.value = true;
    selectedEtab.value = etab;
    form.nom = etab.nom;
    form.code = etab.code;
    form.logo = etab.logo;
    form.clearErrors();
    isAddingEtab.value = true;
};

const submit = () => {
    if (isEditing.value) {
        form.put(
            route("superadmin.etablissements.update", selectedEtab.value.id),
            {
                onSuccess: () => {
                    isAddingEtab.value = false;
                    form.reset();
                },
            },
        );
    } else {
        form.post(route("superadmin.etablissements.store"), {
            onSuccess: () => {
                isAddingEtab.value = false;
                form.reset();
            },
        });
    }
};

const toggleStatus = (id) => {
    router.patch(
        route("superadmin.etablissements.toggle", id),
        {},
        { preserveScroll: true },
    );
};

const deleteEtab = (id) => {
    if (confirm("Voulez-vous vraiment supprimer cet établissement?")) {
        router.delete(route("superadmin.etablissements.destroy", id));
    }
};
</script>

<template>
    <Head title="Gestion Établissements" />

    <AdminLayout>
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-2xl font-bold text-gray-800">Établissements</h1>
            <!-- Trigger du Modal -->
            <PrimaryButton @click="openCreateModal"
                >+ Ajouter Établissement</PrimaryButton
            >
        </div>

        <!-- Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div
                v-for="etab in etablissements"
                :key="etab.id"
                class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition"
            >
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <!-- Logique du logo -->
                        <div
                            class="w-16 h-16 rounded-lg overflow-hidden flex items-center justify-center border bg-gray-50"
                        >
                            <img
                                v-if="etab.logo"
                                :src="etab.logo"
                                :alt="etab.nom"
                                class="object-cover w-full h-full"
                            />
                            <div
                                v-else
                                class="text-xl font-bold text-indigo-900 bg-indigo-50 w-full h-full flex items-center justify-center uppercase"
                            >
                                {{ etab.code.substring(0, 2) }}
                            </div>
                        </div>

                        <label
                            class="relative inline-flex items-center cursor-pointer"
                        >
                            <input
                                type="checkbox"
                                :checked="etab.est_actif"
                                @change="toggleStatus(etab.id)"
                                class="sr-only peer"
                            />
                            <div
                                class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-900"
                            ></div>
                        </label>
                    </div>

                    <h3
                        class="text-lg font-bold text-gray-900 truncate"
                        :title="etab.nom"
                    >
                        {{ etab.nom }}
                    </h3>
                    <p class="text-sm text-gray-500 font-mono">
                        {{ etab.code }}
                    </p>

                    <div class="mt-6 flex flex-wrap gap-2 border-t pt-4">
                        <Link
                            :href="route('superadmin.filieres.index', etab.id)"
                            class="text-xs bg-indigo-50 text-indigo-700 px-3 py-2 rounded-md hover:bg-indigo-100 font-semibold transition"
                        >
                            Lister Filières
                        </Link>
                        <button
                            @click="openEditModal(etab)"
                            class="text-xs bg-gray-50 text-gray-600 px-3 py-2 rounded-md hover:bg-gray-100 font-semibold transition"
                        >
                            Modifier
                        </button>
                        <button
                            @click="deleteEtab(etab.id)"
                            class="text-xs text-red-600 hover:underline"
                        >
                            Supprimer
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal pour "Ajouter Établissement" -->
        <Modal :show="isAddingEtab" @close="isAddingEtab = false">
            <div class="p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">
                    {{
                        isEditing
                            ? "Modifier Établissement"
                            : "Nouvel Établissement"
                    }}
                </h2>

                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700"
                            >Nom d'Établissement</label
                        >
                        <TextInput
                            v-model="form.nom"
                            class="mt-1 block w-full"
                            placeholder="Ex: Faculté des Sciences"
                        />
                        <InputError :message="form.errors.nom" class="mt-1" />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700"
                                >Sigle (Code)</label
                            >
                            <TextInput
                                v-model="form.code"
                                class="mt-1 block w-full"
                                placeholder="Ex: FST"
                            />
                            <InputError
                                :message="form.errors.code"
                                class="mt-1"
                            />
                        </div>
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700"
                                >URL du logo (Optionnel)</label
                            >
                            <TextInput
                                v-model="form.logo"
                                class="mt-1 block w-full"
                                placeholder="https://..."
                            />
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end gap-3">
                        <button
                            type="button"
                            @click="isAddingEtab = false"
                            class="text-gray-600 hover:underline"
                        >
                            Annuler
                        </button>
                        <PrimaryButton :processing="form.processing"
                            >Enregistrer</PrimaryButton
                        >
                    </div>
                </form>
            </div>
        </Modal>
    </AdminLayout>
</template>
