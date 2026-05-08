<script setup>
import { Link } from "@inertiajs/vue3";

defineProps({
    links: Array,
});
</script>

<template>
    <div
        v-if="links.length > 3"
        class="flex flex-wrap justify-center mt-8 space-x-1"
    >
        <template v-for="(link, key) in links" :key="key">
            <div
                v-if="link.url === null"
                class="px-4 py-2 text-sm leading-4 text-gray-400 border rounded-xl"
                v-html="link.label"
            />

            <Link
                v-else
                :href="link.url"
                class="px-4 py-2 text-sm leading-4 border rounded-xl hover:bg-white focus:border-indigo-500 focus:text-indigo-500 transition-all"
                :class="{ 'bg-gray-900 text-white font-black': link.active }"
                v-html="link.label"
            />
        </template>
    </div>
</template>
