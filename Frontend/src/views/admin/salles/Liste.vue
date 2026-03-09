<script setup>
import { onMounted, ref } from "vue";
import apiClient from "@/router/request";

const salles = ref([]);
const loading = ref(true);
const showModal = ref(false);
const editingSalle = ref(null);
const form = ref({ nom: "", statut: "libre" });
const errors = ref({});

const statuts = [
  { value: 'libre', label: 'Libre', color: 'bg-green-100 text-green-700' },
  { value: 'occupee', label: 'Occupee', color: 'bg-red-100 text-red-700' },
  { value: 'indisponible', label: 'Indisponible', color: 'bg-gray-100 text-gray-600' },
  { value: 'en maintenance', label: 'En maintenance', color: 'bg-yellow-100 text-yellow-700' }
];

const fetchSalles = async () => {
  loading.value = true;
  try { const r = await apiClient.get("/salles"); salles.value = r.data; }
  catch (e) { console.error("Erreur:", e); }
  finally { loading.value = false; }
};

const openModal = (salle = null) => {
  errors.value = {};
  if (salle) { editingSalle.value = salle; form.value = { nom: salle.nom, statut: salle.statut }; }
  else { editingSalle.value = null; form.value = { nom: "", statut: "libre" }; }
  showModal.value = true;
};

const closeModal = () => { showModal.value = false; editingSalle.value = null; form.value = { nom: "", statut: "libre" }; };

const saveSalle = async () => {
  errors.value = {};
  try {
    if (editingSalle.value) await apiClient.put('/salles/' + editingSalle.value.id, form.value);
    else await apiClient.post("/salles", form.value);
    await fetchSalles(); closeModal();
  } catch (e) {
    if (e.response && e.response.status === 422) errors.value = e.response.data.errors;
    else console.error("Erreur:", e);
  }
};

const deleteSalle = async (id) => {
  if (!confirm("Supprimer cette salle ?")) return;
  try { await apiClient.delete('/salles/' + id); fetchSalles(); }
  catch (e) { console.error("Erreur:", e); }
};

const getStatusColor = (status) => { const s = statuts.find(st => st.value === status); return s ? s.color : 'bg-gray-100 text-gray-600'; };
const getStatusLabel = (status) => { const s = statuts.find(st => st.value === status); return s ? s.label : status; };

onMounted(() => { fetchSalles(); });
</script>

<template>
  <div class="space-y-6">
    <div class="flex justify-between items-center">
      <h1 class="text-2xl font-bold text-slate-800">Gestion des Salles</h1>
      <button @click="openModal()" class="bg-cyan-600 hover:bg-cyan-700 text-white px-4 py-2 rounded-md flex items-center gap-2 text-sm font-medium transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Nouvelle Salle
      </button>
    </div>

    <div v-if="loading" class="flex justify-center p-12">
      <svg class="animate-spin h-8 w-8 text-cyan-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/></svg>
    </div>

    <div v-else-if="salles && salles.length === 0" class="text-center py-12 bg-white rounded-md border border-gray-200 border-dashed">
      <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-cyan-50 mb-4">
        <svg class="w-8 h-8 text-cyan-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
      </div>
      <p class="text-slate-400">Aucune salle configuree.</p>
    </div>

    <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
      <div v-for="salle in salles" :key="salle.id" class="bg-white p-5 rounded-md border border-gray-200 hover:border-cyan-300 hover:shadow-md transition-all flex flex-col justify-between">
        <div class="flex justify-between items-start mb-4">
          <div class="h-10 w-10 rounded-md bg-cyan-50 text-cyan-600 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
          </div>
          <button @click="openModal(salle)" class="text-gray-400 hover:text-cyan-600 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
          </button>
        </div>
        <div>
          <h3 class="font-bold text-base text-slate-800 truncate">{{ salle.nom }}</h3>
          <span :class="['inline-block mt-2 px-2.5 py-0.5 rounded-md text-xs font-medium', getStatusColor(salle.statut)]">{{ getStatusLabel(salle.statut) }}</span>
        </div>
        <div class="mt-4 pt-3 border-t border-gray-100 flex justify-end">
          <button @click="deleteSalle(salle.id)" class="text-sm text-red-500 hover:text-red-700 font-medium">Supprimer</button>
        </div>
      </div>
    </div>

    <!-- Modal -->
    <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40" @click.self="closeModal">
      <div class="bg-white w-full max-w-md rounded-md border border-gray-200 shadow-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
          <h3 class="text-lg font-semibold text-slate-800">{{ editingSalle ? 'Modifier Salle' : 'Nouvelle Salle' }}</h3>
          <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>
        </div>
        <div class="p-6 space-y-4">
          <div class="space-y-1">
            <label class="text-sm font-medium text-slate-600">Nom de la salle</label>
            <input v-model="form.nom" type="text" placeholder="Ex: Salle 101, Amphi A..." class="w-full px-3 py-2 rounded-md bg-white border border-gray-200 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none text-sm">
            <p v-if="errors.nom" class="text-xs text-red-500">{{ errors.nom[0] }}</p>
          </div>
          <div class="space-y-1">
            <label class="text-sm font-medium text-slate-600">Statut</label>
            <select v-model="form.statut" class="w-full px-3 py-2 rounded-md bg-white border border-gray-200 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none text-sm text-slate-700">
              <option v-for="status in statuts" :key="status.value" :value="status.value">{{ status.label }}</option>
            </select>
            <p v-if="errors.statut" class="text-xs text-red-500">{{ errors.statut[0] }}</p>
          </div>
        </div>
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end gap-3">
          <button @click="closeModal" class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-gray-200 rounded-md hover:bg-gray-50 transition-colors">Annuler</button>
          <button @click="saveSalle" class="px-4 py-2 text-sm font-medium text-white bg-cyan-600 rounded-md hover:bg-cyan-700 transition-colors">{{ editingSalle ? 'Enregistrer' : 'Creer' }}</button>
        </div>
      </div>
    </div>
  </div>
</template>
