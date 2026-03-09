<script setup>
import { ref, onMounted, watch } from 'vue';
import { RouterLink } from 'vue-router';
import apiClient from '@/router/request';

const props = defineProps({
  classe: {
    type: Object,
    required: true
  }
});

const feuilles = ref([]);
const loading = ref(true);

const fetchFeuilles = async () => {
    if (!props.classe?.id) return;
    loading.value = true;
    try {
        const response = await apiClient.get(`/classes/${props.classe.id}/feuilles-presence`);
        feuilles.value = response.data;
    } catch (error) {
        console.error("Erreur chargement feuilles de presence:", error);
    } finally {
        loading.value = false;
    }
};

watch(() => props.classe, (newVal) => {
    if (newVal) {
        fetchFeuilles();
    }
}, { immediate: true });
</script>

<template>
    <div class="bg-white rounded-md border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="font-semibold text-slate-800">Feuilles de Presence</h3>
            <span class="text-xs font-medium text-slate-500 bg-gray-100 px-2 py-1 rounded">{{ feuilles.length }} enregistrements</span>
        </div>

        <div v-if="loading" class="p-12 flex justify-center">
             <svg class="animate-spin h-6 w-6 text-cyan-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        </div>

        <div v-else-if="feuilles.length === 0" class="p-12 flex flex-col items-center justify-center text-center">
             <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mb-3">
                 <svg class="w-6 h-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
             </div>
            <p class="text-sm text-slate-500">Aucune feuille de presence pour cette classe</p>
        </div>

        <div v-else class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50">
                        <th class="px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Date & Heure</th>
                        <th class="px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Module</th>
                        <th class="px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Salle</th>
                        <th class="px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider text-center">Etat</th>
                        <th class="px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr v-for="feuille in feuilles" :key="feuille.id" class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-3">
                            <span class="block text-sm font-medium text-slate-800 capitalize">
                                {{ new Date(feuille.created_at).toLocaleDateString('fr-FR', { weekday: 'short', day: 'numeric', month: 'long' }) }}
                            </span>
                            <span class="block text-xs text-slate-400 mt-0.5">
                                {{ feuille.cours?.heure_debut }}h00 - {{ feuille.cours ? feuille.cours.heure_debut + (feuille.cours.duree / 60) : '?' }}h00
                            </span>
                        </td>
                        <td class="px-6 py-3 text-sm text-slate-700">{{ feuille.cours?.module?.nom || 'N/A' }}</td>
                        <td class="px-6 py-3 text-sm text-slate-500">{{ feuille.cours?.salle?.nom || 'N/A' }}</td>
                        <td class="px-6 py-3 text-center">
                            <span
                                :class="[
                                    'inline-flex items-center px-2 py-0.5 rounded text-xs font-medium',
                                    feuille.etat === 'Validee'
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-amber-100 text-amber-700'
                                ]"
                            >
                                <span class="w-1.5 h-1.5 rounded-full mr-1.5" :class="feuille.etat === 'Validee' ? 'bg-green-500' : 'bg-amber-500'"></span>
                                {{ feuille.etat }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-right">
                             <router-link
                                v-if="feuille.etat === 'Validée'"
                                :to="{ name: 'admin-feuille-details', params: { id: feuille.id } }"
                                class="text-sm font-medium text-cyan-600 hover:text-cyan-800 transition-colors"
                            >
                                Consulter
                            </router-link>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
