<script setup>
import { ref, watch } from "vue";
import { router, Head, Link } from "@inertiajs/vue3";
import EtablAdminLayout from "@/Layouts/EtablAdminLayout.vue";
import Pagination from "@/Components/Pagination.vue";
import debounce from "lodash/debounce";

const props = defineProps({
    candidatures: Object,
    filters: Object,
    statuts: Array,
});

const search = ref(props.filters.search);
const statut = ref(props.filters.statut ?? "ALL");

watch(
    [search, statut],
    debounce(() => {
        router.get(
            route("admin.candidatures.index"),
            {
                search: search.value,
                statut: statut.value === "ALL" ? null : statut.value,
            },
            {
                preserveState: true,
                replace: true,
            },
        );
    }, 300),
);

const getStatusClass = (s) => {
    const classes = {
        SOUMIS: "bg-amber-100 text-amber-700 border-amber-200",
        EN_VERIFICATION: "bg-blue-100 text-blue-700 border-blue-200",
        VALIDE: "bg-green-100 text-green-700 border-green-200",
        REJETE: "bg-red-100 text-red-700 border-red-200",
    };
    return classes[s] || "bg-gray-100 text-gray-700";
};
</script>

<template>
    <Head title="Gestion des Candidatures" />

    <EtablAdminLayout>
        <template #header>
            <h2
                class="font-black text-xl text-gray-800 leading-tight uppercase italic"
            >
                Gestion des Candidatures
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div
                    class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex flex-col md:flex-row gap-4 justify-between items-center"
                >
                    <div class="relative w-full md:w-96">
                        <span
                            class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400"
                        >
                            <i class="fas fa-search"></i>
                        </span>
                        <input
                            v-model="search"
                            type="text"
                            placeholder="Rechercher par nom ou Code Massar..."
                            class="block w-full pl-10 pr-3 py-2 border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl text-sm"
                        />
                    </div>

                    <div class="flex items-center space-x-2 w-full md:w-auto">
                        <span
                            class="text-xs font-black uppercase text-gray-400 italic"
                            >Filtrer par :</span
                        >
                        <select
                            v-model="statut"
                            class="text-sm border-gray-200 rounded-xl focus:ring-indigo-500"
                        >
                            <option value="ALL">Tous les statuts</option>
                            <option v-for="s in statuts" :key="s" :value="s">
                                {{ s }}
                            </option>
                        </select>
                    </div>
                </div>

                <div
                    class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100"
                >
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest"
                                >
                                    Candidat
                                </th>
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest"
                                >
                                    Filière / Établissement
                                </th>
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest"
                                >
                                    Moyenne
                                </th>
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest text-center"
                                >
                                    Statut
                                </th>
                                <th
                                    class="px-6 py-4 text-right text-[10px] font-black text-gray-400 uppercase tracking-widest text-center"
                                >
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <tr
                                v-for="c in candidatures.data"
                                :key="c.id"
                                class="hover:bg-gray-50/50 transition-colors"
                            >
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div
                                            class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-xs uppercase"
                                        >
                                            {{
                                                (
                                                    c.user?.nom ||
                                                    c.user?.email ||
                                                    "CN"
                                                ).substring(0, 2)
                                            }}
                                        </div>
                                        <div class="ml-4">
                                            <div
                                                class="text-sm font-bold text-gray-900"
                                            >
                                                {{ c.user?.nom }}
                                                {{ c.user?.prenom }}
                                            </div>
                                            <div
                                                class="text-[10px] text-gray-400 font-mono"
                                            >
                                                {{ c.code_massar }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div
                                        class="text-xs font-bold text-gray-700"
                                    >
                                        {{ c.filiere.nom }}
                                    </div>
                                    <div
                                        class="text-[10px] text-indigo-500 font-black uppercase italic"
                                    >
                                        {{ c.filiere.etablissement.nom }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="text-sm font-black text-gray-800"
                                        >{{ c.moyenne_bac }}</span
                                    >
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span
                                        :class="[
                                            'px-3 py-1 rounded-full text-[10px] font-black uppercase border-2',
                                            getStatusClass(c.statut),
                                        ]"
                                    >
                                        {{ c.statut }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <Link
                                        :href="
                                            route(
                                                'admin.candidatures.show',
                                                c.id,
                                            )
                                        "
                                        class="inline-flex items-center px-4 py-2 bg-gray-900 text-white rounded-xl font-black text-[10px] uppercase italic hover:bg-indigo-600 transition-all"
                                    >
                                        Examiner
                                        <i
                                            class="fas fa-chevron-right ml-2 text-[8px]"
                                        ></i>
                                    </Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div
                        v-if="candidatures.data.length === 0"
                        class="p-12 text-center text-gray-400 italic uppercase font-bold text-sm"
                    >
                        Aucune candidature trouvée.
                    </div>
                </div>

                <Pagination :links="candidatures.links" />
            </div>
        </div>
    </EtablAdminLayout>
</template>
