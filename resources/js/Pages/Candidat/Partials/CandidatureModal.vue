<script setup>
import { useForm } from "@inertiajs/vue3";
import Modal from "@/Components/Modal.vue";
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import TextInput from "@/Components/TextInput.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";

const props = defineProps({
    show: Boolean,
    filiere: Object,
    candidature: Object,
});

const emit = defineEmits(["close"]);

// Cálculos de datas e anos para validação
const currentYear = new Date().getFullYear();
const minDateNaissance = "1980-01-01";
// Máximo: Hoje menos 15 anos
const maxDateNaissance = new Date(new Date().setFullYear(currentYear - 15))
    .toISOString()
    .split("T")[0];

const form = useForm({
    filiere_id: null,
    code_massar: props.candidature?.code_massar ?? "",
    cin: props.candidature?.cin ?? "",
    date_naissance: props.candidature?.date_naissance
        ? props.candidature.date_naissance.split("T")[0]
        : "",
    annee_bac: props.candidature?.annee_bac?.toString() ?? currentYear,
    serie_bac: props.candidature?.serie_bac ?? "Sciences Physiques",
    moyenne_bac: props.candidature?.moyenne_bac?.toString() ?? "",
    telephone: props.candidature?.telephone ?? "",
    lieu_naissance: props.candidature?.lieu_naissance ?? "",
    nationalite: props.candidature?.nationalite ?? "Marocaine",
    sexe: props.candidature?.sexe ?? "M",
    ville_residence: props.candidature?.ville_residence ?? "",

    doc_cin: null,
    doc_bac: null,
    doc_releve: null,
});

// Validação de ficheiros em tempo real no Frontend (Máx 300 Ko)
const handleFileUpload = (event, fieldName) => {
    const file = event.target.files[0];
    form.clearErrors(fieldName);

    if (file) {
        const maxSizeInBytes = 300 * 1024; // 300 Ko

        // Verifica também a extensão para garantir
        const validTypes = [
            "application/pdf",
            "image/jpeg",
            "image/png",
            "image/jpg",
        ];

        if (!validTypes.includes(file.type)) {
            form.setError(
                fieldName,
                "Format non valide. Seulement PDF, JPG, ou PNG.",
            );
            event.target.value = "";
            form[fieldName] = null;
            return;
        }

        if (file.size > maxSizeInBytes) {
            form.setError(
                fieldName,
                `Le fichier dépasse la taille maximale de 300 Ko.`,
            );
            event.target.value = ""; // Limpa o input
            form[fieldName] = null;
        } else {
            form[fieldName] = file;
        }
    } else {
        form[fieldName] = null;
    }
};

const submit = () => {
    if (props.candidature) {
        form.transform((data) => ({
            ...data,
            _method: "PATCH",
        })).post(route("candidat.candidature.update", props.candidature.id), {
            forceFormData: true,
            onSuccess: () => {
                emit("close");
            },
        });
    } else {
        form.filiere_id = props.filiere.id;
        form.post(route("candidat.candidature.store"), {
            onSuccess: () => {
                form.reset();
                emit("close");
            },
        });
    }
};

const closeModal = () => {
    form.reset();
    form.clearErrors();
    emit("close");
};
</script>

<template>
    <Modal :show="show" @close="closeModal" max-width="4xl">
        <div class="p-8">
            <div class="mb-6 border-b pb-4">
                <h2 class="text-2xl font-black text-gray-800 uppercase italic">
                    Dossier de Candidature
                </h2>
                <p class="text-sm text-indigo-600 font-bold" v-if="filiere">
                    Filière : {{ filiere.nom }}
                </p>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-3">
                        <h3
                            class="text-xs font-black text-gray-400 uppercase tracking-widest"
                        >
                            Informations Personnelles
                        </h3>
                    </div>

                    <div>
                        <InputLabel for="code_massar" value="Code Massar" />
                        <TextInput
                            id="code_massar"
                            v-model="form.code_massar"
                            type="text"
                            class="mt-1 block w-full uppercase"
                            required
                            minlength="10"
                            maxlength="10"
                            pattern="^[a-zA-Z][0-9]{9}$"
                            title="Doit commencer par une lettre suivie de 9 chiffres"
                        />
                        <InputError :message="form.errors.code_massar" />
                    </div>

                    <div>
                        <InputLabel for="cin" value="N° CIN" />
                        <TextInput
                            id="cin"
                            v-model="form.cin"
                            type="text"
                            class="mt-1 block w-full uppercase"
                            required
                            minlength="4"
                            maxlength="10"
                            pattern="^[a-zA-Z]{1,2}[0-9]{4,8}$"
                            title="Ex: AB123456"
                        />
                        <InputError :message="form.errors.cin" />
                    </div>

                    <div>
                        <InputLabel
                            for="date_naissance"
                            value="Date de Naissance"
                        />
                        <TextInput
                            id="date_naissance"
                            v-model="form.date_naissance"
                            type="date"
                            class="mt-1 block w-full"
                            required
                            :min="minDateNaissance"
                            :max="maxDateNaissance"
                        />
                        <InputError :message="form.errors.date_naissance" />
                    </div>

                    <div>
                        <InputLabel for="sexe" value="Sexe" />
                        <select
                            id="sexe"
                            v-model="form.sexe"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500"
                            required
                        >
                            <option value="M">Masculin</option>
                            <option value="F">Féminin</option>
                        </select>
                        <InputError :message="form.errors.sexe" />
                    </div>

                    <div>
                        <InputLabel for="nationalite" value="Nationalité" />
                        <TextInput
                            id="nationalite"
                            v-model="form.nationalite"
                            type="text"
                            class="mt-1 block w-full capitalize"
                            required
                            minlength="2"
                            maxlength="50"
                            pattern="^[a-zA-ZÀ-ÿ\s\-]+$"
                        />
                        <InputError :message="form.errors.nationalite" />
                    </div>

                    <div>
                        <InputLabel
                            for="lieu_naissance"
                            value="Lieu de Naissance"
                        />
                        <TextInput
                            id="lieu_naissance"
                            v-model="form.lieu_naissance"
                            type="text"
                            class="mt-1 block w-full capitalize"
                            placeholder="Ex: Casablanca"
                            required
                            minlength="2"
                            maxlength="100"
                            pattern="^[a-zA-ZÀ-ÿ\s\-]+$"
                        />
                        <InputError :message="form.errors.lieu_naissance" />
                    </div>

                    <div>
                        <InputLabel
                            for="ville_residence"
                            value="Ville de Résidence"
                        />
                        <TextInput
                            id="ville_residence"
                            v-model="form.ville_residence"
                            type="text"
                            class="mt-1 block w-full capitalize"
                            placeholder="Ex: Rabat"
                            required
                            minlength="2"
                            maxlength="100"
                            pattern="^[a-zA-ZÀ-ÿ\s\-]+$"
                        />
                        <InputError :message="form.errors.ville_residence" />
                    </div>

                    <div>
                        <InputLabel for="telephone" value="Téléphone" />
                        <TextInput
                            id="telephone"
                            v-model="form.telephone"
                            type="tel"
                            class="mt-1 block w-full"
                            placeholder="Ex: 0612345678"
                            required
                            pattern="^(?:\+212|0)[567]\d{8}$"
                            title="Format: 06XXXXXXXX, 07XXXXXXXX ou +2126XXXXXXXX"
                        />
                        <InputError :message="form.errors.telephone" />
                    </div>
                </div>

                <div
                    class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-gray-50 p-4 rounded-lg"
                >
                    <div class="md:col-span-3">
                        <h3
                            class="text-xs font-black text-gray-400 uppercase tracking-widest"
                        >
                            Cursus Académique (BAC)
                        </h3>
                    </div>

                    <div>
                        <InputLabel for="annee_bac" value="Année du BAC" />
                        <TextInput
                            id="annee_bac"
                            v-model="form.annee_bac"
                            type="number"
                            class="mt-1 block w-full"
                            required
                            min="2020"
                            :max="currentYear"
                        />
                        <InputError :message="form.errors.annee_bac" />
                    </div>

                    <div>
                        <InputLabel for="serie_bac" value="Série du BAC" />
                        <select
                            v-model="form.serie_bac"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500"
                            required
                        >
                            <option value="Sciences Physiques">
                                Sciences Physiques
                            </option>
                            <option value="SVT">SVT</option>
                            <option value="Sciences Maths">
                                Sciences Maths
                            </option>
                            <option value="Economie">Economie</option>
                        </select>
                        <InputError :message="form.errors.serie_bac" />
                    </div>

                    <div>
                        <InputLabel
                            for="moyenne_bac"
                            value="Moyenne Générale"
                        />
                        <TextInput
                            id="moyenne_bac"
                            v-model="form.moyenne_bac"
                            type="number"
                            step="0.01"
                            class="mt-1 block w-full"
                            required
                            min="10"
                            max="20"
                        />
                        <InputError :message="form.errors.moyenne_bac" />
                    </div>
                </div>

                <div class="space-y-4">
                    <h3
                        class="text-xs font-black text-gray-400 uppercase tracking-widest"
                    >
                        Justificatifs (PDF/JPG, Max 300 Ko)
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <InputLabel value="Copie CIN" />
                            <input
                                type="file"
                                accept=".pdf,.jpg,.jpeg,.png"
                                @change="(e) => handleFileUpload(e, 'doc_cin')"
                                class="mt-1 text-xs"
                                :required="!props.candidature"
                            />
                            <InputError :message="form.errors.doc_cin" />
                        </div>
                        <div>
                            <InputLabel value="Diplôme BAC" />
                            <input
                                type="file"
                                accept=".pdf,.jpg,.jpeg,.png"
                                @change="(e) => handleFileUpload(e, 'doc_bac')"
                                class="mt-1 text-xs"
                                :required="!props.candidature"
                            />
                            <InputError :message="form.errors.doc_bac" />
                        </div>
                        <div>
                            <InputLabel value="Relevé de Notes" />
                            <input
                                type="file"
                                accept=".pdf,.jpg,.jpeg,.png"
                                @change="
                                    (e) => handleFileUpload(e, 'doc_releve')
                                "
                                class="mt-1 text-xs"
                                :required="!props.candidature"
                            />
                            <InputError :message="form.errors.doc_releve" />
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end mt-6 space-x-4">
                    <button
                        type="button"
                        @click="closeModal"
                        class="text-sm font-bold text-gray-500 uppercase hover:underline"
                    >
                        Annuler
                    </button>
                    <PrimaryButton
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                    >
                        {{
                            props.candidature
                                ? "Enregistrer les modifications"
                                : "Confirmer la Candidature"
                        }}
                    </PrimaryButton>
                </div>
            </form>
        </div>
    </Modal>
</template>
