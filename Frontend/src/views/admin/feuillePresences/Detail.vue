<script setup>
import { ref, onMounted } from "vue";
import { useRoute } from "vue-router";
import apiClient from "@/router/request";

const route = useRoute();
const id = ref(route.params.id || "");
const loading = ref(true);
const error = ref(null);
const feuillePresence = ref(null);
const cours = ref(null);
const module = ref(null);
const professeur = ref(null);
const salle = ref(null);
const etudiants = ref([]);

const fetchFeuillePresence = async () => {
  try {
    loading.value = true;
    const r = await apiClient.get('/feuille-presences/' + id.value + '/details');
    feuillePresence.value = r.data.feuille_presence;
    cours.value = r.data.cours;
    module.value = r.data.module;
    professeur.value = r.data.professeur;
    salle.value = r.data.salle;
    etudiants.value = r.data.etudiants || [];
  } catch (e) { console.error("Erreur:", e); error.value = "Impossible de charger la feuille de presence."; }
  finally { loading.value = false; }
};

const getStatutColor = (statut) => {
  switch (statut) {
    case 'Present': return 'bg-green-100 text-green-700 border-green-200';
    case 'Absent': return 'bg-red-100 text-red-700 border-red-200';
    case 'Retard': return 'bg-yellow-100 text-yellow-700 border-yellow-200';
    default: return 'bg-gray-100 text-gray-600 border-gray-200';
  }
};

onMounted(() => { if (id.value) fetchFeuillePresence(); });
</script>

<template>
  <div class="space-y-6 p-6">
    <div class="flex items-center gap-4 mb-6">
      <router-link to="/admin/feuille-presences" class="p-2 rounded-md border border-gray-200 hover:bg-gray-50 transition-colors" title="Retour">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
      </router-link>
      <h1 class="text-2xl font-bold text-slate-800">Detail de la Feuille de Presence</h1>
    </div>

    <div v-if="loading" class="flex justify-center p-12">
      <svg class="animate-spin h-8 w-8 text-cyan-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/></svg>
    </div>

    <div v-else-if="error" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-md">
      <strong class="font-bold">Erreur!</strong> <span>{{ error }}</span>
    </div>

    <div v-else class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <div class="lg:col-span-1 space-y-6">
        <div class="bg-white rounded-md border border-gray-200 p-6">
          <h2 class="text-lg font-bold text-slate-800 border-b border-gray-200 pb-3 mb-4">Informations du Cours</h2>
          <div class="space-y-4">
            <div>
              <span class="text-xs font-bold uppercase text-slate-400">Module</span>
              <p class="text-slate-800 font-semibold text-lg">{{ module?.nom || 'N/A' }}</p>
            </div>
            <div>
              <span class="text-xs font-bold uppercase text-slate-400">Professeur</span>
              <p class="text-slate-700 font-medium">{{ professeur?.prenom }} {{ professeur?.nom }}</p>
            </div>
            <div>
              <span class="text-xs font-bold uppercase text-slate-400">Classe</span>
              <p class="text-slate-700 font-medium">{{ cours?.classe?.nom }}</p>
            </div>
            <div>
              <span class="text-xs font-bold uppercase text-slate-400">Salle</span>
              <p class="text-slate-700 font-medium">{{ salle?.nom || 'N/A' }}</p>
            </div>
            <div>
              <span class="text-xs font-bold uppercase text-slate-400">Date et Heure</span>
              <p class="text-slate-700 font-medium">{{ new Date(feuillePresence.created_at).toLocaleDateString('fr-FR', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) }}</p>
              <p class="text-slate-500 text-sm">{{ cours?.heure_debut }}h00 - {{ cours ? cours.heure_debut + (cours.duree/60) : '' }}h00</p>
            </div>
            <div>
              <span class="text-xs font-bold uppercase text-slate-400">Statut Feuille</span>
              <span :class="['inline-block mt-1 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide border', feuillePresence.etat === 'Validee' ? 'bg-green-100 text-green-700 border-green-200' : 'bg-yellow-100 text-yellow-700 border-yellow-200']">{{ feuillePresence.etat }}</span>
            </div>
          </div>
        </div>
      </div>

      <div class="lg:col-span-2">
        <div class="bg-white rounded-md border border-gray-200 overflow-hidden">
          <div class="p-5 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
            <h2 class="text-lg font-bold text-slate-800">Liste d'appel</h2>
            <span class="text-sm font-medium text-slate-500 bg-white px-3 py-1 rounded-md border border-gray-200">{{ etudiants.length }} etudiants</span>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-slate-500 tracking-wider">
                  <th class="p-4 font-medium">Code</th>
                  <th class="p-4 font-medium">Prenom</th>
                  <th class="p-4 font-medium">Nom</th>
                  <th class="p-4 font-medium text-center">Statut</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-100">
                <tr v-for="etudiant in etudiants" :key="etudiant.id" class="hover:bg-gray-50 transition-colors">
                  <td class="p-4 text-xs font-mono text-slate-500">{{ etudiant.code }}</td>
                  <td class="p-4"><div class="font-semibold text-slate-700 text-sm">{{ etudiant.prenom }}</div></td>
                  <td class="p-4"><div class="font-semibold text-slate-700 text-sm">{{ etudiant.nom }}</div></td>
                  <td class="p-4 text-center">
                    <span :class="['px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide border', getStatutColor(etudiant.statut)]">{{ etudiant.statut || 'N/A' }}</span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
