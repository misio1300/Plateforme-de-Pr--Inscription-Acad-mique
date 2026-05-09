<script setup>
import { ref, watch } from "vue";
import { router, Head, Link } from "@inertiajs/vue3";
import EtablAdminLayout from "@/Layouts/EtablAdminLayout.vue";
import Pagination from "@/Components/Pagination.vue";
import debounce from "lodash/debounce";

const props = defineProps({
    candidatures: Object,
    filters: Object,
});

const search = ref(props.filters.search);

watch(
    search,
    debounce((value) => {
        router.get(
            route("admin.candidatures.admis"),
            { search: value },
            { preserveState: true, replace: true },
        );
    }, 300),
);
</script>

<template>
    <Head title="Candidats Admis" />

    <EtablAdminLayout>
        <template #header>
            <nav
                class="flex text-sm text-gray-500 mb-4 bg-white p-3 rounded-lg shadow-sm w-fit border"
            >
                <Link
                    :href="route('admin.candidatures.index')"
                    class="hover:text-indigo-900 transition"
                    >Candidatures</Link
                >
                <span class="mx-2">/</span>
                <span class="font-bold text-gray-800">Candidats Admis</span>
            </nav>
            <div
                class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4"
            >

                <a
                    :href="route('admin.candidatures.export')"
                    class="inline-flex items-center px-6 py-3 bg-green-600 text-white rounded-2xl font-black text-xs uppercase italic hover:bg-green-700 transition-all shadow-lg shadow-green-100"
                >
                    <i class="fas fa-file-excel mr-2 text-lg"></i>
                    Exporter la liste (Excel)
                </a>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div
                    class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm"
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
                            placeholder="Rechercher un admis..."
                            class="block w-full pl-10 pr-3 py-2 border-gray-200 focus:border-green-500 focus:ring-green-500 rounded-xl text-sm"
                        />
                    </div>
                </div>

                <div
                    class="bg-white overflow-hidden shadow-sm rounded-3xl border border-gray-100"
                >
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50/50">
                            <tr>
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase italic"
                                >
                                    Candidat
                                </th>
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase italic"
                                >
                                    Filière
                                </th>
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase italic"
                                >
                                    Code Massar
                                </th>
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase italic text-center"
                                >
                                    Note
                                </th>
                                <th
                                    class="px-6 py-4 text-right text-[10px] font-black text-gray-400 uppercase italic"
                                >
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <tr
                                v-for="c in candidatures.data"
                                :key="c.id"
                                class="hover:bg-green-50/30 transition-colors"
                            >
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div
                                        class="text-sm font-bold text-gray-900"
                                    >
                                        {{ c.user.nom }} {{ c.user.prenom }}
                                    </div>
                                    <div
                                        class="text-[10px] text-gray-400 uppercase"
                                    >
                                        {{ c.user.email }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div
                                        class="text-[11px] font-black text-indigo-600 uppercase italic"
                                    >
                                        {{ c.filiere.nom }}
                                    </div>
                                </td>
                                <td
                                    class="px-6 py-4 font-mono text-xs text-gray-600"
                                >
                                    {{ c.code_massar }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span
                                        class="text-sm font-black text-gray-900"
                                        >{{ c.moyenne_bac }}</span
                                    >
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <Link
                                        :href="
                                            route(
                                                'admin.candidatures.show',
                                                c.id,
                                            )
                                        "
                                        class="text-gray-400 hover:text-indigo-600 transition-all"
                                    >
                                        <i class="fas fa-eye"></i>
                                    </Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div
                        v-if="candidatures.data.length === 0"
                        class="p-12 text-center text-gray-300 font-black uppercase italic italic text-sm"
                    >
                        Aucun candidat admis pour le moment.
                    </div>
                </div>

                <Pagination :links="candidatures.links" />
            </div>
        </div>
    </EtablAdminLayout>
</template>
