<script setup>
defineProps({
    etablissements: Array,
    selectedEtab: Object,
});

const emit = defineEmits(["select-etab", "back"]);
</script>

<template>
    <div>
        <div v-if="!selectedEtab">
            <div class="mb-6">
                <h3 class="text-lg font-bold text-gray-700">
                    Choisissez un établissement
                </h3>
                <p class="text-sm text-gray-500">
                    Sélectionnez l'institution où vous souhaitez postuler.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div
                    v-for="etab in etablissements"
                    :key="etab.id"
                    @click="emit('select-etab', etab)"
                    class="bg-white p-6 rounded-xl border-2 border-transparent hover:border-indigo-500 shadow-sm cursor-pointer transition-all group"
                >
                    <div class="flex items-center justify-between mb-4">
                        <span
                            class="bg-indigo-100 text-indigo-700 text-xs font-black px-2 py-1 rounded"
                        >
                            {{ etab.code }}
                        </span>
                        <div
                            class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center group-hover:bg-indigo-50"
                        >
                            <img
                                v-if="etab.logo"
                                :src="etab.logo"
                                :alt="etab.nom"
                                class="object-cover w-full h-full"
                            />
                        </div>
                    </div>
                    <h4
                        class="font-black text-gray-800 uppercase italic leading-tight"
                    >
                        {{ etab.nom }}
                    </h4>
                </div>
            </div>
        </div>

        <div
            v-else
            class="animate-in fade-in slide-in-from-right-4 duration-300"
        >
            <button
                @click="emit('back')"
                class="mb-4 text-indigo-600 font-bold text-sm hover:underline flex items-center"
            >
                ← Retour aux établissements
            </button>

            <div
                class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden"
            >
                <div
                    class="p-6 border-b border-gray-100 bg-gray-50 flex justify-between items-center"
                >
                    <div>
                        <h3 class="font-black text-gray-800 uppercase italic">
                            {{ selectedEtab.nom }}
                        </h3>
                        <p
                            class="text-xs text-gray-500 uppercase tracking-widest"
                        >
                            Filières disponibles pour l'année en cours
                        </p>
                    </div>
                </div>

                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th
                                class="px-6 py-3 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest"
                            >
                                Code
                            </th>
                            <th
                                class="px-6 py-3 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest"
                            >
                                Filière
                            </th>
                            <th class="px-6 py-3 text-right"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr
                            v-for="filiere in selectedEtab.filieres"
                            :key="filiere.id"
                            class="hover:bg-gray-50 transition-colors"
                        >
                            <td
                                class="px-6 py-4 text-xs font-mono text-gray-500"
                            >
                                {{ filiere.code }}
                            </td>
                            <td
                                class="px-6 py-4 text-sm font-bold text-gray-700"
                            >
                                {{ filiere.nom }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div
                                    class="flex items-center justify-end gap-3"
                                >                                    <button
                                        @click="
                                            $emit('select-filiere', filiere)
                                        "
                                        class="bg-indigo-600 text-white text-xs font-black px-4 py-2.5 rounded-lg hover:bg-indigo-700 transition-all uppercase italic whitespace-nowrap"
                                    >
                                        Soumettre
                                    </button>

                                    <a
                                        :href="
                                            route(
                                                'candidat.programme.download',
                                                filiere.id,
                                            )
                                        "
                                        target="_blank"
                                        class="bg-gray-800 text-white text-xs font-black px-4 py-2.5 rounded-lg hover:bg-gray-700 transition-all uppercase italic flex items-center shadow-md whitespace-nowrap"
                                    >
                                        <i
                                            class="fas fa-file-download mr-2 text-sm"
                                        ></i>
                                        Télécharger le Programme (PDF)
                                    </a>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
