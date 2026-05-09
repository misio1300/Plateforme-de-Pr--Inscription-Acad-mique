<script setup>
import DeleteUserForm from '@/Pages/Profile/Partials/DeleteUserForm.vue';
import UpdatePasswordForm from '@/Pages/Profile/Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from '@/Pages/Profile/Partials/UpdateProfileInformationForm.vue';
import { Head, Link } from '@inertiajs/vue3';
import EtablAdminLayout from '@/Layouts/EtablAdminLayout.vue';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});
</script>

<template>
    <Head title="Profile" />

    <EtablAdminLayout>
        <template #header>
            <nav
                class="flex text-sm text-gray-500 mb-4 bg-white p-3 rounded-lg shadow-sm w-fit border"
            >
                <Link
                    :href="route('admin.candidatures.index')"
                    class="hover:text-indigo-900 transition"
                    > Candidatures </Link
                >
                <span class="mx-2">/</span>
                <span class="font-bold text-gray-800">Profile</span>
            </nav>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                <div
                    class="bg-white p-4 shadow sm:rounded-lg sm:p-8"
                >
                    <UpdateProfileInformationForm
                        :must-verify-email="mustVerifyEmail"
                        :status="status"
                        class="max-w-xl"
                    />
                </div>

                <div
                    class="bg-white p-4 shadow sm:rounded-lg sm:p-8"
                >
                    <UpdatePasswordForm class="max-w-xl" />
                </div>

                <div
                    class="bg-white p-4 shadow sm:rounded-lg sm:p-8"
                >
                    <DeleteUserForm class="max-w-xl" />
                </div>
            </div>
        </div>
    </EtablAdminLayout>
</template>
