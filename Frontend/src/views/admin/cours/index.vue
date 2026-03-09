<script setup>
import { onMounted, ref, computed } from "vue";
import apiClient from "@/router/request";

const baseUrl = "http://localhost:5173/";
const coursToday = ref([]);
const coursUpcoming = ref([]);
const loading = ref(true);
const todayDate = ref(new Date().toLocaleDateString('fr-FR', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }));
const upcomingDate = ref(new Date(Date.now() + 24 * 60 * 60 * 1000).toLocaleDateString('fr-FR', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }));
const filter = ref('today');
const openChoiceModal = ref(false);
const selectedCours = ref(null);

const currentCoursList = computed(() => filter.value === 'today' ? coursToday.value : coursUpcoming.value);
const currentDateDisplay = computed(() => filter.value === 'today' ? todayDate.value : upcomingDate.value);
const setFilter = (f) => { filter.value = f; };

const fetchUpcomingCours = async () => {
  try { loading.value = true; const r = await apiClient.get("/cours/upcoming"); coursUpcoming.value = r.data; }
  catch (e) { console.error("Erreur chargement cours a venir:", e); }
  finally { loading.value = false; }
};
const fetchTodayCours = async () => {
  try { loading.value = true; const r = await apiClient.get("/cours/today"); coursToday.value = r.data; }
  catch (e) { console.error("Erreur chargement cours:", e); }
  finally { loading.value = false; }
};

const sendFeuille = async (coursId, numero) => {
  try {
    const r = await apiClient.post('/feuille-presences', { cours_id: coursId });
    const link = baseUrl + 'feuille-presences/' + r.data.token;
    window.open('https://wa.me/' + numero + '?text=' + encodeURIComponent('Cours de ' + r.data.module_name + ' de ' + r.data.horaire + '. Voici la feuille de presence : ' + link));
  } catch (e) { console.error("Erreur envoi feuille:", e); alert("Erreur lors de l'envoi."); }
};

const getStatusColor = (statut) => {
  switch (statut) {
    case 'En cours': return 'bg-green-100 text-green-700 border-green-200';
    case 'Termine': return 'bg-gray-100 text-gray-600 border-gray-200';
    case 'Annule': return 'bg-red-100 text-red-700 border-red-200';
    default: return 'bg-cyan-100 text-cyan-700 border-cyan-200';
  }
};

const formatTime = (startHour, dur) => {
  const end = startHour * 60 + dur;
  return startHour + 'h00 - ' + Math.floor(end/60) + 'h' + (end%60).toString().padStart(2,'0');
};

const openModal = (cours) => { selectedCours.value = cours; openChoiceModal.value = true; };

onMounted(() => { fetchTodayCours(); fetchUpcomingCours(); });
</script>

<template>
  <div class="space-y-6 p-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
      <div>
        <h1 class="text-2xl font-bold text-slate-800">Cours à venir</h1>
        <p class="text-slate-500 mt-1">Envoyez les feuilles de presence aux professeurs ou responsables via WhatsApp</p>
      </div>
      <div class="flex gap-2">
        <button @click="setFilter('today')" :class="['px-4 py-2 rounded-md text-sm font-medium border flex items-center gap-2 transition-colors', filter === 'today' ? 'bg-cyan-50 border-cyan-300 text-cyan-700' : 'bg-white border-gray-200 text-slate-600 hover:bg-gray-50']">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" :class="filter === 'today' ? 'text-cyan-500' : 'text-gray-400'" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
          Aujourd'hui
        </button>
        <button @click="setFilter('upcoming')" :class="['px-4 py-2 rounded-md text-sm font-medium border flex items-center gap-2 transition-colors', filter === 'upcoming' ? 'bg-cyan-50 border-cyan-300 text-cyan-700' : 'bg-white border-gray-200 text-slate-600 hover:bg-gray-50']">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" :class="filter === 'upcoming' ? 'text-cyan-500' : 'text-gray-400'" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          Demain
        </button>
      </div>
    </div>

    <div class="mb-4">
      <span class="text-sm text-slate-600 font-semibold capitalize">{{ currentDateDisplay }}</span>
    </div>

    <div v-if="loading" class="flex justify-center p-12">
      <svg class="animate-spin h-8 w-8 text-cyan-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/></svg>
    </div>

    <div v-else-if="!currentCoursList || currentCoursList.length === 0" class="text-center py-16 bg-white rounded-md border border-gray-200 border-dashed">
      <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-cyan-50 mb-4">
        <svg class="w-8 h-8 text-cyan-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      </div>
      <h3 class="text-lg font-medium text-slate-800">Aucun cours {{ filter === 'today' ? "aujourd'hui" : "demain" }}</h3>
      <p class="text-slate-400 mt-1">Il n'y a pas de cours programmes pour cette journee.</p>
    </div>

    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
      <div v-for="cours in currentCoursList" :key="cours.id" class="group bg-white rounded-md border border-gray-200 hover:border-cyan-300 hover:shadow-md transition-all overflow-hidden flex flex-col relative">
        <div :class="cours.has_feuille_presence ? 'bg-green-500' : 'bg-red-500'" class="absolute left-0 top-0 bottom-0 w-1"></div>
        <div class="p-4 border-b border-gray-100 flex justify-between items-start bg-gray-50">
          <div>
            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold tracking-wider uppercase bg-slate-100 text-slate-600 mb-1">{{ cours.classe?.nom || 'Classe inconnue' }}</span>
            <h3 class="font-bold text-base text-slate-800 line-clamp-1" :title="cours.module?.nom">{{ cours.module?.nom || 'Module inconnu' }}</h3>
          </div>
          <span :class="getStatusColor(cours.statut)" class="px-2 py-0.5 rounded text-[10px] font-bold border uppercase tracking-wide">{{ cours.statut }}</span>
        </div>
        <div class="p-4 grow space-y-3">
          <div class="flex items-center text-slate-600">
            <svg class="w-4 h-4 mr-3 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="text-sm font-semibold">{{ formatTime(cours.heure_debut, cours.duree) }}</span>
          </div>
          <div class="flex items-center text-slate-600">
            <svg class="w-4 h-4 mr-3 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            <span class="text-sm">{{ cours.salle?.nom || 'Salle non assignee' }}</span>
          </div>
          <div class="flex items-center text-slate-600">
            <svg class="w-4 h-4 mr-3 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            <span class="text-sm">{{ cours.module?.professeur?.prenom }} {{ cours.module?.professeur?.nom }}</span>
          </div>
        </div>
        <div class="p-3 bg-gray-50 border-t border-gray-100 flex justify-center">
          <button @click="openModal(cours)" class="w-full text-center px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-medium rounded-md transition-colors flex items-center justify-center gap-2">
            {{ cours.has_feuille_presence ? 'Reenvoyer la fiche' : 'Envoyer la fiche' }}
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
          </button>
        </div>
      </div>
    </div>

    <!-- Choice Modal -->
    <div v-if="openChoiceModal && selectedCours" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40" @click.self="openChoiceModal = false">
      <div class="bg-white w-full max-w-sm rounded-md border border-gray-200 shadow-lg p-6">
        <h3 class="text-lg font-semibold text-slate-800 pb-4">Envoyer la feuille de presence a :</h3>
        <div class="flex flex-col gap-3">
          <button @click="sendFeuille(selectedCours.id, selectedCours.module.professeur.numero); openChoiceModal = false" class="w-full text-left px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-medium rounded-md transition-colors flex items-center justify-between">
            <span>Professeur</span>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
          </button>
          <button @click="sendFeuille(selectedCours.id, selectedCours.classe.responsable.numero); openChoiceModal = false" class="w-full text-left px-4 py-2 bg-slate-600 hover:bg-slate-700 text-white text-sm font-medium rounded-md transition-colors flex items-center justify-between">
            <span>Responsable de classe</span>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
