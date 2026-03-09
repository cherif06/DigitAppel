<script setup>
import { ref } from "vue";
import apiClient from "@/router/request";

const props = defineProps({
  classe: { type: Object, required: true }
});

const updateResponsable = async () => {
  if (!props.classe.responsable_id) return;
  try {
    await apiClient.put(`/classes/${props.classe.id}`, { responsable_id: props.classe.responsable_id });
  } catch (error) {
    console.error('Error updating responsible:', error);
  }
};
</script>

<template>
  <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white p-6 rounded-md border border-gray-200">
    <div>
      <h1 class="text-2xl font-bold text-slate-800">{{ classe.nom }}</h1>
      <p class="text-slate-500 text-sm mt-1">Annee : {{ classe.annee }}</p>
    </div>
    <div class="flex flex-col gap-2 w-full md:w-auto">
      <label class="text-sm font-medium text-slate-600">Responsable de classe</label>
      <select v-model="classe.responsable_id" @change="updateResponsable" class="rounded-md border border-gray-300 bg-white text-slate-700 p-2.5 min-w-[200px] focus:border-cyan-500 focus:ring-cyan-500">
        <option :value="null">Aucun responsable</option>
        <option v-for="etudiant in classe.etudiants" :key="etudiant.id" :value="etudiant.id">{{ etudiant.prenom }} {{ etudiant.nom }}</option>
      </select>
    </div>
  </div>
</template>
