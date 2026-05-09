<script setup>
import { Link } from "@inertiajs/vue3";
import { ref } from "vue";
import Swal from "sweetalert2";
import { watch, onMounted } from "vue";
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

const getAcademicYear = () => {
    const now = new Date();
    const month = now.getMonth();
    const currentYear = now.getFullYear();

    const startYear = month >= 7 ? currentYear : currentYear - 1;
    const endYear = startYear + 1;

    return `${startYear}/${endYear}`;
};
const showingNavigationDropdown = ref(false);
</script>

<template>
    <div class="min-h-screen bg-slate-50">
        <!-- Navbar Superieure style Academique -->
        <nav class="bg-gray-800 text-white shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <div class="flex items-center gap-4">
                        <span class="font-bold text-lg tracking-wider"
                            >PLATEFORME PRÉ-INSCRIPTION</span
                        >
                    </div>

                    <div class="hidden sm:flex items-center space-x-4">
                        <span class="text-indigo-200 text-sm italic"
                            >Session: {{ getAcademicYear() }}</span
                        >
                        <div class="h-8 w-px bg-indigo-700 mx-2"></div>
                        <div class="flex items-center space-x-4">
                            <Link
                                :href="route('profile.edit')"
                                class="text-xs font-black uppercase text-gray-500 hover:text-indigo-600 transition-colors italic"
                            >
                                Mon Profil
                            </Link>

                            <Link
                                :href="route('logout')"
                                method="post"
                                as="button"
                                class="text-xs font-black uppercase text-red-500 hover:text-red-700 transition-colors italic"
                            >
                                Déconnexion
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <header class="bg-white border-b border-gray-200 py-4 mb-6">
            <div class="max-w-7xl mx-auto px-4 text-center">
                <slot name="header" />
            </div>
        </header>

        <!-- Contenu des phases -->
        <main class="max-w-7xl mx-auto pb-12 px-4 sm:px-6 lg:px-8">
            <div
                class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200"
            >
                <slot />
            </div>
        </main>
    </div>
</template>
