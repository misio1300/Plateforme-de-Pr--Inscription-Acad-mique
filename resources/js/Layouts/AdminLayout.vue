<script setup>
import { Link } from "@inertiajs/vue3";
import { ref } from "vue";
import Swal from "sweetalert2";
import { watch } from "vue";
import { usePage } from "@inertiajs/vue3";

const page = usePage();

const Toast = Swal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener("mouseenter", Swal.stopTimer);
        toast.addEventListener("mouseleave", Swal.resumeTimer);
    },
});

watch(
    () => page.props.flash.success,
    (message) => {
        if (message) {
            Toast.fire({
                icon: "success",
                title: message,
            });
        }
    },
);

watch(
    () => page.props.flash.error,
    (message) => {
        if (message) {
            Toast.fire({
                icon: "error",
                title: message,
            });
        }
    },
);

const isSidebarOpen = ref(true);
</script>

<template>
    <div class="flex h-screen bg-gray-100">
        <!-- Sidebar lateral (SuperAdmin) -->
        <aside
            :class="isSidebarOpen ? 'w-64' : 'w-20'"
            class="flex flex-col h-full bg-slate-800 text-white transition-all duration-300 shadow-xl"
        >
            <div
                class="p-4 font-bold text-sm border-b border-indigo-800 flex items-center justify-center h-25 text-center"
            >
                <span
                    v-if="isSidebarOpen"
                    class="tracking-widest uppercase bg-gray-300"
                    ><Link href="/">
                        <img
                            src="https://www.uh1.ac.ma/wp-content/uploads/2021/04/loogo.png"
                            class="w-full h-full object-cover"
                            alt="University"
                        /> </Link
                ></span>
                <span v-else>PI</span>
            </div>

            <!-- Navigation basée sur les cas d'utilisation -->
            <nav class="mt-6 flex flex-col gap-2 px-2">
                <!-- Cas d'utilisation: Consulter les statistiques globales -->
                <Link
                    :href="route('superadmin.dashboard.index')"
                    class="p-3 rounded-lg hover:bg-indigo-800 flex items-center gap-3 transition"
                >
                    <span class="text-xl"></span>
                    <span v-if="isSidebarOpen" class="font-medium text-sm"
                        >Statistiques Globales</span
                    >
                </Link>

                <!-- Cas d'utilisation: Gérer les comptes admin -->
                <Link
                    :href="route('superadmin.admins.index')"
                    class="p-3 rounded-lg hover:bg-indigo-800 flex items-center gap-3 transition"
                >
                    <span class="text-xl"></span>
                    <span v-if="isSidebarOpen" class="font-medium text-sm"
                        >Comptes Administrateurs</span
                    >
                </Link>

                <!-- Cas d'utilisation: Configurer établissements et filières -->
                <Link
                    :href="route('superadmin.etablissements.index')"
                    class="p-3 rounded-lg hover:bg-indigo-800 flex items-center gap-3 transition"
                >
                    <span class="text-xl"></span>
                    <span v-if="isSidebarOpen" class="font-medium text-sm"
                        >Établissements & Filières</span
                    >
                </Link>
                <Link
                    :href="route('superadmin.cloture.index')"
                    class="p-3 rounded-lg hover:bg-indigo-800 flex items-center gap-3 transition"
                >
                    <span class="text-xl"></span>
                    <span v-if="isSidebarOpen" class="font-medium text-sm"
                        >Clôture de Session</span
                    >
                </Link>
            </nav>
            <!-- ... resto da navegação ... -->

            <div class="mt-auto border-t border-gray-200 pt-4 pb-2">
                <!-- Mon Compte -->
                <Link
                    :href="route('profile.edit')"
                    class="flex items-center px-4 py-2 text-sm font-bold text-gray-600 hover:bg-indigo-50 hover:text-indigo-600 transition-colors uppercase italic"
                >
                    <svg
                        class="w-5 h-5 mr-3"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                        />
                    </svg>
                    <div v-if="isSidebarOpen">Mon Compte</div>
                </Link>

                <!-- Déconnexion -->
                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="w-full flex items-center px-4 py-2 text-sm font-bold text-red-600 hover:bg-red-50 transition-colors uppercase italic"
                >
                    <svg
                        class="w-5 h-5 mr-3"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"
                        />
                    </svg>
                    <div v-if="isSidebarOpen">Déconnexion</div>
                </Link>
            </div>
        </aside>

        <!-- Zone du contenu principal -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <header
                class="h-16 bg-white shadow-sm flex items-center px-6 justify-between"
            >
                <button
                    @click="isSidebarOpen = !isSidebarOpen"
                    class="text-gray-500 hover:text-indigo-900 transition"
                >
                    ☰
                </button>
                <div class="flex items-center gap-3">
                    <div class="text-sm font-semibold text-gray-700">
                        <slot name="header" />
                    </div>
                </div>
            </header>

            <main
                class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6"
            >
                <!-- Les pages Vue -->
                <slot />
            </main>
        </div>
    </div>
</template>
