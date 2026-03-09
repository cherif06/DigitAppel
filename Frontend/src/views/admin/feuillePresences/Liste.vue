<script setup>
import { onMounted, ref, computed } from "vue";
import apiClient from "@/router/request";

const feuilles = ref([]);
const loading = ref(true);
const searchTerm = ref("");
const selectedDate = ref("");

const fetchFeuilles = async () => {
  try { const r = await apiClient.get("/feuille-presences"); feuilles.value = r.data; }
  catch (e) { console.error("Erreur chargement:", e); }
  finally { loading.value = false; }
};

const filteredFeuilles = computed(() => {
  return feuilles.value.filter(f => {
    const s = searchTerm.value.toLowerCase();
    const match = (f.cours?.module?.nom || '').toLowerCase().includes(s) || (f.cours?.classe?.nom || '').toLowerCase().includes(s);
    let matchDate = true;
    if (selectedDate.value) { matchDate = new Date(f.created_at).toISOString().split('T')[0] === selectedDate.value; }
    return match && matchDate;
  });
});

onMounted(() => { fetchFeuilles(); });
</script>

<template>
  <div class="space-y-6 p-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center bg-white p-5 rounded-md border border-gray-200 gap-6">
      <div>
        <h1 class="text-2xl font-bold text-slate-800">Historique des Presences</h1>
        <p class="text-slate-500 mt-1">Consultez et gerez les feuilles de presence validees</p>
      </div>
      <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
        <input v-model="selectedDate" type="date" class="px-3 py-2 rounded-md border border-gray-200 bg-white text-slate-700 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none transition-all text-sm">
        <div class="relative w-full sm:w-auto">
          <input v-model="searchTerm" type="text" placeholder="Rechercher..." class="pl-10 pr-4 py-2 rounded-md border border-gray-200 bg-white text-slate-700 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none transition-all w-full sm:w-64 text-sm">
          <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
      </div>
    </div>

    <div v-if="loading" class="flex justify-center py-12">
      <svg class="animate-spin h-8 w-8 text-cyan-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/></svg>
    </div>

    <div v-else-if="!filteredFeuilles || filteredFeuilles.length === 0" class="flex flex-col items-center justify-center py-16 bg-white rounded-md border border-gray-200 border-dashed">
      <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-cyan-50 mb-4">
        <svg class="w-8 h-8 text-cyan-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
      </div>
      <h3 class="text-lg font-medium text-slate-800">Aucune feuille trouvee</h3>
      <p class="text-slate-400 mt-1">Modifiez vos filtres ou attendez de nouvelles validations.</p>
    </div>

    <div v-else class="bg-white rounded-md border border-gray-200 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-slate-500 tracking-wider">
              <th class="p-4 font-medium pl-6">Date et Heure</th>
              <th class="p-4 font-medium">Cours / Module</th>
              <th class="p-4 font-medium">Classe</th>
              <th class="p-4 font-medium text-center">Etat</th>
              <th class="p-4 font-medium text-right pr-6">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            <tr v-for="feuille in filteredFeuilles" :key="feuille.id" class="hover:bg-gray-50 transition-colors">
              <td class="p-4 pl-6">
                <span class="block text-sm font-semibold text-slate-800 capitalize">{{ new Date(feuille.created_at).toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long' }) }}</span>
                <span class="block text-xs text-slate-400 mt-0.5">{{ feuille.cours?.heure_debut }}h00 - {{ feuille.cours ? feuille.cours.heure_debut + (feuille.cours.duree / 60) : '?' }}h00</span>
              </td>
              <td class="p-4">
                <div class="font-semibold text-slate-700">{{ feuille.cours?.module?.nom || 'Module Inconnu' }}</div>
              </td>
              <td class="p-4">
                <span class="inline-block px-2.5 py-1 bg-slate-100 text-slate-600 rounded-md text-xs font-bold uppercase tracking-wider border border-slate-200">{{ feuille.cours?.classe?.nom || '?' }}</span>
              </td>
              <td class="p-4 text-center">
                <span :class="['px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide border inline-flex items-center gap-1.5', feuille.etat === 'Validée' ? 'bg-green-50 text-green-700 border-green-200' : 'bg-yellow-50 text-yellow-700 border-yellow-200']">
                  <span class="w-1.5 h-1.5 rounded-full" :class="feuille.etat === 'Validée' ? 'bg-green-500' : 'bg-yellow-500'"></span>
                  {{ feuille.etat || 'En cours' }}
                </span>
              </td>
              <td class="p-4 text-right pr-6">
                <router-link v-if="feuille.etat === 'Validée'" :to="{ name: 'admin-feuille-details', params: { id: feuille.id } }" class="inline-flex items-center px-3 py-1.5 rounded-md text-cyan-600 hover:bg-cyan-50 transition-colors text-sm font-medium">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                  Consulter
                </router-link>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="px-6 py-3 border-t border-gray-100 bg-gray-50 flex items-center justify-between text-sm text-slate-500">
        <span>Affichage de {{ filteredFeuilles.length }} resultats</span>
      </div>
    </div>
  </div>
</template>
