<script setup>
import { onMounted, ref, computed } from "vue";
import apiClient from "@/router/request";

const professeurs = ref([]);
const loading = ref(true);
const search = ref("");
const showModal = ref(false);
const editingProf = ref(null);
const form = ref({ nom: "", prenom: "", code: "", numero: "" });
const errors = ref({});

const fetchProfesseurs = async () => {
  loading.value = true;
  try { const r = await apiClient.get("/professeurs"); professeurs.value = r.data; }
  catch (e) { console.error("Erreur:", e); }
  finally { loading.value = false; }
};

const filteredProfesseurs = computed(() => {
  if (!search.value) return professeurs.value;
  const s = search.value.toLowerCase();
  return professeurs.value.filter(p => p.nom.toLowerCase().includes(s) || p.prenom.toLowerCase().includes(s) || p.code.toLowerCase().includes(s) || p.numero.includes(s));
});

const openModal = (prof = null) => {
  errors.value = {};
  if (prof) { editingProf.value = prof; form.value = { ...prof }; }
  else { editingProf.value = null; form.value = { nom: "", prenom: "", code: "", numero: "" }; }
  showModal.value = true;
};
const closeModal = () => { showModal.value = false; editingProf.value = null; form.value = { nom: "", prenom: "", code: "", numero: "" }; };

const saveProf = async () => {
  errors.value = {};
  try {
    if (editingProf.value) await apiClient.put('/professeurs/' + editingProf.value.id, form.value);
    else await apiClient.post("/professeurs", form.value);
    await fetchProfesseurs(); closeModal();
  } catch (e) {
    if (e.response && e.response.status === 422) errors.value = e.response.data.errors;
    else console.error("Erreur:", e);
  }
};

const deleteProf = async (id) => {
  if (!confirm("Supprimer ce professeur ?")) return;
  try { await apiClient.delete('/professeurs/' + id); fetchProfesseurs(); }
  catch (e) { console.error("Erreur:", e); }
};

onMounted(() => { fetchProfesseurs(); });
</script>

<template>
  <div class="space-y-6">
    <div class="flex flex-col md:flex-row justify-between items-center gap-4">
      <h1 class="text-2xl font-bold text-slate-800">Gestion des Professeurs</h1>
      <button @click="openModal()" class="bg-cyan-600 hover:bg-cyan-700 text-white px-4 py-2 rounded-md flex items-center gap-2 text-sm font-medium transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Nouveau Professeur
      </button>
    </div>

    <div class="relative max-w-md">
      <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
      </span>
      <input v-model="search" type="text" placeholder="Rechercher (nom, matricule, tel)..." class="w-full py-2 pl-10 pr-4 rounded-md bg-white border border-gray-200 text-slate-700 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none transition-all text-sm">
    </div>

    <div class="bg-white rounded-md border border-gray-200 overflow-hidden">
      <div v-if="loading" class="p-12 flex justify-center">
        <svg class="animate-spin h-8 w-8 text-cyan-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/></svg>
      </div>
      <table v-else class="w-full text-left border-collapse">
        <thead class="bg-gray-50 text-slate-500 text-xs uppercase font-medium tracking-wider">
          <tr>
            <th class="px-6 py-3">Professeur</th>
            <th class="px-6 py-3">Matricule</th>
            <th class="px-6 py-3">Telephone</th>
            <th class="px-6 py-3">Modules</th>
            <th class="px-6 py-3 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <tr v-if="filteredProfesseurs.length === 0">
            <td colspan="5" class="px-6 py-8 text-center text-slate-400">Aucun professeur trouve.</td>
          </tr>
          <tr v-for="prof in filteredProfesseurs" :key="prof.id" class="hover:bg-gray-50 transition-colors">
            <td class="px-6 py-3">
              <div class="flex items-center gap-3">
                <div class="h-9 w-9 rounded-md bg-cyan-50 text-cyan-600 flex items-center justify-center font-bold text-sm uppercase">{{ prof.prenom.charAt(0) }}{{ prof.nom.charAt(0) }}</div>
                <div>
                  <div class="font-medium text-slate-800 text-sm">{{ prof.prenom }} {{ prof.nom }}</div>
                  <div class="text-xs text-slate-400">Enseignant</div>
                </div>
              </div>
            </td>
            <td class="px-6 py-3 text-slate-600 font-mono text-sm">{{ prof.code }}</td>
            <td class="px-6 py-3 text-slate-600 text-sm">{{ prof.numero }}</td>
            <td class="px-6 py-3 text-slate-600 text-sm">{{ prof.modules_count }}</td>
            <td class="px-6 py-3 text-right space-x-1">
              <button @click="openModal(prof)" class="text-cyan-600 hover:text-cyan-700 p-1.5 rounded-md hover:bg-cyan-50 transition-colors" title="Modifier">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
              </button>
              <button @click="deleteProf(prof.id)" class="text-red-500 hover:text-red-700 p-1.5 rounded-md hover:bg-red-50 transition-colors" title="Supprimer">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Modal -->
    <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40" @click.self="closeModal">
      <div class="bg-white w-full max-w-lg rounded-md border border-gray-200 shadow-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
          <h3 class="text-lg font-semibold text-slate-800">{{ editingProf ? 'Modifier Professeur' : 'Nouveau Professeur' }}</h3>
          <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>
        </div>
        <div class="p-6 space-y-4">
          <div class="grid grid-cols-2 gap-4">
            <div class="space-y-1">
              <label class="text-sm font-medium text-slate-600">Prenom</label>
              <input v-model="form.prenom" type="text" class="w-full px-3 py-2 rounded-md bg-white border border-gray-200 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none text-sm">
              <p v-if="errors.prenom" class="text-xs text-red-500">{{ errors.prenom[0] }}</p>
            </div>
            <div class="space-y-1">
              <label class="text-sm font-medium text-slate-600">Nom</label>
              <input v-model="form.nom" type="text" class="w-full px-3 py-2 rounded-md bg-white border border-gray-200 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none text-sm">
              <p v-if="errors.nom" class="text-xs text-red-500">{{ errors.nom[0] }}</p>
            </div>
          </div>
          <div class="space-y-1">
            <label class="text-sm font-medium text-slate-600">Matricule (Code)</label>
            <input v-model="form.code" type="text" class="w-full px-3 py-2 rounded-md bg-white border border-gray-200 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none text-sm">
            <p v-if="errors.code" class="text-xs text-red-500">{{ errors.code[0] }}</p>
          </div>
          <div class="space-y-1">
            <label class="text-sm font-medium text-slate-600">Telephone</label>
            <input v-model="form.numero" type="text" class="w-full px-3 py-2 rounded-md bg-white border border-gray-200 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none text-sm">
            <p v-if="errors.numero" class="text-xs text-red-500">{{ errors.numero[0] }}</p>
          </div>
        </div>
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end gap-3">
          <button @click="closeModal" class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-gray-200 rounded-md hover:bg-gray-50 transition-colors">Annuler</button>
          <button @click="saveProf" class="px-4 py-2 text-sm font-medium text-white bg-cyan-600 rounded-md hover:bg-cyan-700 transition-colors">{{ editingProf ? 'Enregistrer' : 'Creer' }}</button>
        </div>
      </div>
    </div>
  </div>
</template>
