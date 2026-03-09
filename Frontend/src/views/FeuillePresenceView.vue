<script setup>
import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import apiClient from "@/router/request";

const router = useRouter();
const route = useRoute();
const token = ref(route.params.token || "");
const loading = ref(true);
const saving = ref(false);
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
    const r = await apiClient.get('/feuille-presences/' + token.value);
    feuillePresence.value = r.data.feuille_presence;
    cours.value = r.data.cours;
    module.value = r.data.module;
    professeur.value = r.data.professeur;
    salle.value = r.data.salle;
    etudiants.value = r.data.etudiants || [];
  } catch (e) { console.error("Erreur:", e); error.value = "Impossible de charger la feuille de presence."; }
  finally { loading.value = false; }
};

const updateStatut = (id, statut) => { const e = etudiants.value.find(x => x.id === id); if (e) e.statut = statut; };

const submitPresence = async () => {
  try {
    saving.value = true;
    if (!etudiants.value.every(e => e.statut === 'Present' || e.statut === 'Absent')) { alert("Veuillez definir le statut de tous les etudiants."); return; }
    await apiClient.put('/feuille-presences/' + token.value, { etudiants: etudiants.value.map(e => ({ id: e.id, statut: e.statut })) });
    alert("Feuille de presence validee avec succes !"); router.push({ name: 'home' });
  } catch (e) { console.error("Erreur:", e); alert("Erreur lors de la validation."); }
  finally { saving.value = false; }
};

const getStatutColor = (statut) => {
  switch (statut) {
    case 'Present': return 'text-green-700 font-mono font-semibold text-lg';
    case 'Absent': return 'text-red-700 font-mono font-semibold text-lg';
    default: return 'text-gray-500';
  }
};

onMounted(() => { if (token.value) fetchFeuillePresence(); else router.push({ name: 'home' }); });
</script>

<template>
  <div class="min-h-screen bg-gray-100 p-6 flex flex-col items-center">

    <div v-if="loading" class="flex justify-center items-center h-64">
      <svg class="animate-spin h-10 w-10 text-cyan-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/></svg>
    </div>

    <div v-else-if="error" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-md">
      <strong class="font-bold">Erreur!</strong> <span>{{ error }}</span>
    </div>

    <div v-else class="w-full max-w-4xl space-y-8">

      <div class="bg-white rounded-md p-6 border border-gray-200">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
          <div>
            <h1 class="text-2xl font-bold text-slate-800">{{ module.nom || 'Module Inconnu' }}</h1>
            <p class="text-slate-500 mt-1">{{ professeur.prenom }} {{ professeur.nom }} - {{ salle.nom }}</p>
          </div>
          <div class="text-right">
            <div class="text-sm text-slate-400">Date et Heure</div>
            <div class="font-semibold text-slate-800">{{ new Date().toLocaleDateString('fr-FR', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) }}</div>
            <div class="text-sm font-medium text-cyan-600">{{ cours.heure_debut }}h00 - {{ cours ? cours.heure_debut + (cours.duree/60) : '' }}h00</div>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-md overflow-hidden border border-gray-200">
        <div class="p-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
          <h2 class="font-semibold text-slate-800">Liste des etudiants ({{ etudiants.length }})</h2>
          <div class="text-sm text-slate-400">Cochez la presence</div>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-slate-500 tracking-wider">
                <th class="p-3 font-medium">Code</th>
                <th class="p-3 font-medium">Prenom</th>
                <th class="p-3 font-medium">Nom</th>
                <th class="p-3 font-medium text-center">Emargements</th>
                <th class="p-3 font-medium text-right">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              <tr v-for="etudiant in etudiants" :key="etudiant.id" class="hover:bg-gray-50 transition-colors">
                <td class="p-3 text-slate-500 text-sm">{{ etudiant.code }}</td>
                <td class="p-3"><div class="font-medium text-slate-700 text-sm">{{ etudiant.prenom }}</div></td>
                <td class="p-3"><div class="font-medium text-slate-700 text-sm">{{ etudiant.nom }}</div></td>
                <td class="p-3 text-center">
                  <span :class="getStatutColor(etudiant.statut)">{{ etudiant.statut == 'Present' ? 'P' : etudiant.statut === 'Absent' ? 'A' : '' }}</span>
                </td>
                <td class="p-3 text-right">
                  <div class="flex justify-end gap-2">
                    <button @click="updateStatut(etudiant.id, 'Present')" :class="['p-1.5 rounded-md transition-colors', etudiant.statut === 'Present' ? 'bg-green-100 text-green-700 ring-2 ring-green-500' : 'bg-gray-100 text-gray-400 hover:bg-green-50 hover:text-green-600']" title="Present">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    </button>
                    <button @click="updateStatut(etudiant.id, 'Absent')" :class="['p-1.5 rounded-md transition-colors', etudiant.statut === 'Absent' ? 'bg-red-100 text-red-700 ring-2 ring-red-500' : 'bg-gray-100 text-gray-400 hover:bg-red-50 hover:text-red-600']" title="Absent">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="flex justify-end gap-4 pt-4">
        <button @click="fetchFeuillePresence" class="px-6 py-3 rounded-md border border-gray-200 text-slate-600 font-medium hover:bg-gray-50 transition-colors" :disabled="saving">Annuler / Recharger</button>
        <button @click="submitPresence" class="px-8 py-3 rounded-md bg-cyan-600 text-white font-bold hover:bg-cyan-700 transition-colors disabled:opacity-75 disabled:cursor-not-allowed flex items-center gap-2" :disabled="saving">
          <svg v-if="saving" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/></svg>
          <span>{{ saving ? 'Validation...' : 'Valider la feuille de presence' }}</span>
        </button>
      </div>

    </div>
  </div>
</template>
