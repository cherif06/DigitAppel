<script setup>
import { ref, reactive } from "vue";
import apiClient from "@/router/request";

const emit = defineEmits(["addNewClasse"]);

const isModalOpen = ref(false);
const isSubmitting = ref(false);

const form = reactive({
  nom: "",
  annee: ""
});

const openModal = () => {
  form.nom = "";
  const currentYear = new Date().getFullYear();
  form.annee = `${currentYear}-${currentYear + 1}`;
  isModalOpen.value = true;
};

const closeModal = () => {
  isModalOpen.value = false;
};

const createClass = async () => {
  if (!form.nom || !form.annee) return;
  isSubmitting.value = true;
  try {
    const response = await apiClient.post("/classes", form);
    const newClass = response.data;
    newClass.etudiants_count = 0;
    newClass.responsable = null;
    emit("addNewClasse", newClass);
    closeModal();
  } catch (error) {
    console.error("Error creating class:", error);
  } finally {
    isSubmitting.value = false;
  }
};
</script>

<template>
  <button @click="openModal" class="inline-flex items-center px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-medium rounded-md transition-colors">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
    </svg>
    Nouvelle Classe
  </button>

  <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40" @click.self="closeModal">
    <div class="bg-white rounded-md shadow-xl w-full max-w-md overflow-hidden border border-gray-200">
      <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
        <h3 class="text-lg font-bold text-slate-800">Nouvelle Classe</h3>
        <button @click="closeModal" class="text-gray-400 hover:text-gray-600 focus:outline-none">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <div class="p-6 space-y-4">
        <div>
          <label for="nom" class="block text-sm font-medium text-slate-700 mb-1">Nom de la classe</label>
          <input v-model="form.nom" type="text" id="nom" class="w-full rounded-md border border-gray-300 bg-white text-slate-700 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 sm:text-sm p-2.5" placeholder="Ex: L3 Genie Logiciel" autofocus />
        </div>
        <div>
          <label for="annee" class="block text-sm font-medium text-slate-700 mb-1">Annee Scolaire</label>
          <select v-model="form.annee" id="annee" class="w-full rounded-md border border-gray-300 bg-white text-slate-700 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 sm:text-sm p-2.5">
            <option disabled value="">Selectionner une annee</option>
            <option v-for="year in [new Date().getFullYear() - 1, new Date().getFullYear(), new Date().getFullYear() + 1]" :key="year" :value="`${year}-${year + 1}`">{{ year }}-{{ year + 1 }}</option>
          </select>
        </div>
      </div>

      <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end gap-3">
        <button @click="closeModal" class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-gray-300 rounded-md hover:bg-gray-50">Annuler</button>
        <button @click="createClass" :disabled="isSubmitting || !form.nom || !form.annee" class="px-4 py-2 text-sm font-medium text-white bg-cyan-600 rounded-md hover:bg-cyan-700 disabled:opacity-50 disabled:cursor-not-allowed flex items-center">
          <svg v-if="isSubmitting" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          Creer
        </button>
      </div>
    </div>
  </div>
</template>
