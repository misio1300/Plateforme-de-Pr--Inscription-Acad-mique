<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import Modal from "@/Components/Modal.vue";
import TextInput from "@/Components/TextInput.vue";
import InputError from "@/Components/InputError.vue";
import { Head, useForm, router } from "@inertiajs/vue3";
import { ref } from "vue";

const props = defineProps({
    admins: Array,
    etablissements: Array,
});

const isModalOpen = ref(false);
const isEditing = ref(false);
const selectedAdmin = ref(null);

const form = useForm({
    nom: "",
    prenom: "",
    email: "",
    password: "",
    etablissement_id: "",
});

const closeModal = () => {
    isModalOpen.value = false;
    form.reset();
};

const openCreateModal = () => {
    isEditing.value = false;
    selectedAdmin.value = null;
    form.reset();
    form.clearErrors();
    isModalOpen.value = true;
};

const openEditModal = (admin) => {
    isEditing.value = true;
    selectedAdmin.value = admin;
    form.nom = admin.nom;
    form.prenom = admin.prenom;
    form.email = admin.email;
    form.etablissement_id = admin.etablissement_id;
    form.password = "";
    form.clearErrors();
    isModalOpen.value = true;
};

const submit = () => {
    if (isEditing.value) {
        form.put(route("superadmin.admins.update", selectedAdmin.value.id), {
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route("superadmin.admins.store"), {
            onSuccess: () => closeModal(),
        });
    }
};

const deleteAdmin = (id) => {
    if (confirm("Révocquer l'accès de cet administrateur ?")) {
        router.delete(route("superadmin.admins.destroy", id));
    }
};
</script>

<template>
    <Head title="Comptes Administrateurs" />

    <AdminLayout>
        <div class="mb-8 flex justify-between items-center">
            <h1
                class="text-2xl font-black text-gray-800 uppercase tracking-tight"
            >
                Comptes Administrateurs
            </h1>
            <PrimaryButton @click="openCreateModal"
                >+ Nouvel Administrateur</PrimaryButton
            >
        </div>

        <div
            class="bg-white shadow-sm rounded-xl border border-gray-200 overflow-hidden"
        >
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th
                            class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase"
                        >
                            Nom Complet & Email
                        </th>
                        <th
                            class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase"
                        >
                            Affectation (Établissement)
                        </th>
                        <th
                            class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase"
                        >
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    <tr
                        v-for="admin in admins"
                        :key="admin.id"
                        class="hover:bg-gray-50"
                    >
                        <td class="px-6 py-4">
                            <div class="text-sm font-bold text-gray-900">
                                {{ admin.prenom}} {{admin.nom }}
                            </div>
                            <div class="text-sm text-gray-500">
                                {{ admin.email }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span
                                v-if="admin.etablissement"
                                class="px-3 py-1 bg-indigo-50 text-indigo-700 font-bold text-xs rounded-md border border-indigo-100"
                            >
                                {{ admin.etablissement.code }} -
                                {{ admin.etablissement.nom }}
                            </span>
                            <span
                                v-else
                                class="text-red-500 text-xs font-bold italic"
                                >Non affecté</span
                            >
                        </td>
                        <td class="px-6 py-4 text-right text-sm font-medium">
                            <button
                                @click="openEditModal(admin)"
                                class="text-indigo-600 hover:text-indigo-900 mr-4 font-bold"
                            >
                                Modifier
                            </button>
                            <button
                                @click="deleteAdmin(admin.id)"
                                class="text-red-400 hover:text-red-600 font-bold"
                            >
                                Supprimer
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Modal -->
        <Modal :show="isModalOpen" @close="closeModal">
            <div class="p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-6">
                    {{
                        isEditing
                            ? "Modifier le compte"
                            : "Créer un administrateur"
                    }}
                </h2>

                <form @submit.prevent="submit" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 uppercase italic"
                                >Nom</label
                            >
                            <TextInput
                                v-model="form.nom"
                                class="mt-1 block w-full"
                                required
                            />
                            <InputError
                                :message="form.errors.nom"
                                class="mt-1"
                            />
                        </div>
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 uppercase italic"
                                >Prénom</label
                            >
                            <TextInput
                                v-model="form.prenom"
                                class="mt-1 block w-full"
                                required
                            />
                            <InputError
                                :message="form.errors.prenom"
                                class="mt-1"
                            />
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700"
                            >Adresse Email</label
                        >
                        <TextInput
                            type="email"
                            v-model="form.email"
                            class="mt-1 block w-full"
                            required
                        />
                        <InputError :message="form.errors.email" class="mt-1" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">
                            Mot de passe
                            <span
                                v-if="isEditing"
                                class="text-gray-400 text-xs font-normal"
                                >(Laisser vide pour ne pas changer)</span
                            >
                        </label>
                        <TextInput
                            type="password"
                            v-model="form.password"
                            class="mt-1 block w-full"
                            :required="!isEditing"
                        />
                        <InputError
                            :message="form.errors.password"
                            class="mt-1"
                        />
                    </div>

                    <div>
                        <label
                            class="block text-sm font-medium text-gray-700 mb-1"
                            >Affectation (Établissement)</label
                        >
                        <select
                            v-model="form.etablissement_id"
                            :disabled="isEditing"
                            :class="{
                                'bg-gray-100 cursor-not-allowed opacity-75':
                                    isEditing,
                            }"
                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1"
                        >
                            <option value="" disabled>Sélectionnez...</option>
                            <option
                                v-for="etab in etablissements"
                                :key="etab.id"
                                :value="etab.id"
                            >
                                {{ etab.code }} - {{ etab.nom }}
                            </option>
                        </select>
                        <InputError
                            :message="form.errors.etablissement_id"
                            class="mt-1"
                        />
                        <p
                            v-if="isEditing"
                            class="text-[10px] text-amber-600 mt-1 font-bold"
                        >
                            L'établissement ne peut pas être modifié après la
                            création du compte.
                        </p>
                    </div>

                    <div class="mt-8 flex justify-end gap-3">
                        <button
                            type="button"
                            @click="closeModal"
                            class="text-sm text-gray-500 hover:underline"
                        >
                            Annuler
                        </button>
                        <PrimaryButton :processing="form.processing">
                            {{
                                isEditing ? "Mettre à jour" : "Créer le compte"
                            }}
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </Modal>
    </AdminLayout>
</template>
