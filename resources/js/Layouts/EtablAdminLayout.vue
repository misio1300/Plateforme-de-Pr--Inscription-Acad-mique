<script setup>
import { Link } from "@inertiajs/vue3";
import { ref } from "vue";
import Swal from "sweetalert2";
import { watch, onMounted } from "vue";
import { usePage } from "@inertiajs/vue3";
import ApplicationLogo from "@/Components/ApplicationLogo.vue";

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
const etablissement = "Faculté des Sciences et Techniques(par ex)";
</script>

<template>
    <div class="flex h-screen bg-gray-50">
        <!-- Sidebar avec couleur different du celle de Sadmin -->
        <aside
            :class="isSidebarOpen ? 'w-64' : 'w-20'"
            class="flex flex-col h-full bg-slate-700 text-white transition-all duration-300"
        >
            <div class="p-4 border-b border-slate-600">
                <span v-if="isSidebarOpen" class="font-bold"
                    ><Link :href="route('admin.dashboard.index')">
                        <ApplicationLogo></ApplicationLogo> </Link
                ></span>
                <span v-else>UHP</span>
            </div>
            <nav class="mt-4">
                <Link
                    :href="route('admin.dashboard.index')"
                    class="p-4 hover:bg-slate-600 flex items-center gap-3"
                >
                    <span></span>
                    <span v-if="isSidebarOpen">Statistiques Établissement</span>
                </Link>
                <Link
                    :href="route('admin.candidatures.index')"
                    class="p-4 hover:bg-slate-600 flex items-center gap-3"
                >
                    <span></span> <span v-if="isSidebarOpen">Candidatures</span>
                </Link>
                <Link
                    :href="route('admin.candidatures.admis')"
                    class="p-4 hover:bg-slate-600 flex items-center gap-3"
                >
                    <span></span>
                    <span v-if="isSidebarOpen">Exporter Les Admis</span>
                </Link>
            </nav>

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

        <div class="flex-1 flex flex-col overflow-hidden">
            <header
                class="h-30 bg-white border-b flex items-center px-6 justify-between"
            >
                <div class="flex flex-col gap-4">
                    <div class="flex gap-4">
                        <button
                            @click="isSidebarOpen = !isSidebarOpen"
                            class="text-gray-500 text-xl"
                        >
                            ☰
                        </button>
                    </div>
                    <div>
                        <slot name="header" />
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-auto p-6">
                <slot />
            </main>
        </div>
    </div>
</template>
