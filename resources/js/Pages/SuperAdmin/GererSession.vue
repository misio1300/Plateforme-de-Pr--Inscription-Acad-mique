<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    session: Object,
    flash: Object
});

// Formatação para preencher o input datetime-local nativo do HTML5
const formatToDatetimeLocal = (dateString) => {
    if (!dateString) return '';
    const d = new Date(dateString);
    return d.toISOString().slice(0, 16);
};

const form = useForm({
    date_debut: formatToDatetimeLocal(props.session?.date_debut),
    date_fin: formatToDatetimeLocal(props.session?.date_fin),
});

const submitModifierDates = () => {
    form.put(route('superadmin.session.update', props.session.id), {
        preserveScroll: true,
        onSuccess: () => {
            // Sucesso tratado via Inertia Flash
        }
    });
};
</script>

<template>
    <Head title="Gérer la Session Académique" />

    <AdminLayout>
        <template #header>
            Gestion du Calendrier de Recrutement
        </template>

        <div class="max-w-3xl mx-auto py-8 px-4">
            <div v-if="!session" class="bg-amber-50 border border-amber-200 p-6 rounded-xl text-center">
                <p class="text-sm font-bold text-amber-800 uppercase">Aucune session active ou planifiée trouvée.</p>
                <p class="text-xs text-amber-600 mt-1">La session sera initialisée automatiquement par le système le 1er Janvier.</p>
            </div>

            <div v-else class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-6 bg-gray-50 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-xl font-black text-gray-800 uppercase italic tracking-wide">
                            {{ session.nom }}
                        </h1>
                        <p class="text-xs text-gray-400 font-bold uppercase mt-0.5">Identifiant de session: #{{ session.id }}</p>
                    </div>
                    <div>
                        <span :class="session.est_actif 
                            ? 'bg-emerald-50 text-emerald-700 border-emerald-200' 
                            : 'bg-red-50 text-red-700 border-red-200'"
                            class="px-4 py-2 rounded-full text-xs font-black uppercase tracking-wider border">
                            Session {{ session.est_actif ? 'Ouverte' : 'Fermée' }}
                        </span>
                    </div>
                </div>

                <form @submit.prevent="submitModifierDates" class="p-6 space-y-6">
                    <div v-if="flash?.success" class="p-4 bg-emerald-50 text-emerald-800 text-xs font-bold rounded-lg border border-emerald-100 uppercase">
                        {{ flash.success }}
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black uppercase text-gray-400 mb-2 tracking-wider">
                                Date et Heure d'Ouverture
                            </label>
                            <input 
                                type="datetime-local" 
                                v-model="form.date_debut"
                                class="w-full border-gray-200 rounded-xl focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm font-medium shadow-sm"
                                :class="{'border-red-300': form.errors.date_debut}"
                            />
                            <p v-if="form.errors.date_debut" class="text-xs text-red-500 font-bold mt-1 uppercase">{{ form.errors.date_debut }}</p>
                        </div>

                        <div>
                            <label class="block text-xs font-black uppercase text-gray-400 mb-2 tracking-wider">
                                Date et Heure de Fermeture
                            </label>
                            <input 
                                type="datetime-local" 
                                v-model="form.date_fin"
                                class="w-full border-gray-200 rounded-xl focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm font-medium shadow-sm"
                                :class="{'border-red-300': form.errors.date_fin}"
                            />
                            <p v-if="form.errors.date_fin" class="text-xs text-red-500 font-bold mt-1 uppercase">{{ form.errors.date_fin }}</p>
                        </div>
                    </div>

                    <div class="bg-blue-50 border border-blue-100 p-4 rounded-xl flex items-start gap-3">
                        <div class="text-blue-600 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <p class="text-[11px] text-blue-700 font-bold uppercase italic leading-relaxed">
                            Ajustement Exceptionnel: La modification de ces paramètres redéfinira immédiatement les fenêtres d'accès pour les candidats. Le robot d'automatisation se synchronisera sur ces nouvelles valeurs.
                        </p>
                    </div>

                    <div class="flex justify-end pt-4 border-t border-gray-50">
                        <button 
                            type="submit" 
                            :disabled="form.processing"
                            class="px-6 py-3 bg-gray-900 text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-indigo-600 disabled:bg-gray-300 transition-colors shadow-sm"
                        >
                            {{ form.processing ? 'Mise à jour...' : 'Enregistrer les modifications' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>