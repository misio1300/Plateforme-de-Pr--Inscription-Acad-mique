<script setup>
import { Link } from "@inertiajs/vue3";
</script>

<template>
    <div class="relative min-h-screen flex items-center justify-center">
        <!-- BACKGROUND IMAGE -->
        <div class="absolute inset-0">
            <img
                src="https://www.uh1.ac.ma/wp-content/uploads/2021/04/loogo.png"
                class="w-full h-full object-cover"
                alt="University"
            />
        </div>

        <!-- GRADIENT OVERLAY -->
        <div
            class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/50 to-transparent"
        ></div>

        <!-- CONTENT -->
        <div class="relative z-10 max-w-4xl px-6 text-white">
            <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
                Plateforme de Pré-inscription Académique
            </h1>

            <p class="text-lg md:text-xl text-gray-200 mb-8 max-w-xl">
                Inscrivez-vous facilement à des programmes universitaires,
                suivez vos progrès et préparez votre avenir.
            </p>

            <div class="flex gap-4 flex-wrap">
                <Link
                    :href="route('login')"
                    class="px-6 py-3 bg-blue-600 hover:bg-blue-700 rounded-xl font-semibold transition"
                >
                    Connexion
                </Link>

                <Link
                    :href="route('register')"
                    class="px-6 py-3 bg-white text-black hover:bg-gray-200 rounded-xl font-semibold transition"
                >
                    Créer un compte
                </Link>
            </div>
        </div>
    </div>
</template>
