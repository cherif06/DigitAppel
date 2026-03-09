<script setup>
import { onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';
import apiClient from '@/router/request';

import Header from '@/components/admin/classe/Header.vue';
import NavigationTab from '@/components/admin/classe/NavigationTab.vue';
import OngletEtudiant from '@/components/admin/Eudiant/OngletEtudiant.vue';
import OngletModule from '@/components/admin/module/OngletModule.vue';
import OngletCours from '@/components/admin/cours/OngletCours.vue';
import OngletFeuillePresence from '@/components/admin/feuillePresence/OngletFeuillePresence.vue';

const route = useRoute();
const classeId = route.params.id;

const loading = ref(true);
const activeTab = ref('students');
const classe = ref(null);
const courses = ref([]);
const professeurs = ref([]);
const salles = ref([]);

const fetchClasseData = async () => {
  loading.value = true;
  try {
    const res = await apiClient.get(`/classes/${classeId}`);
    classe.value = res.data;
  } catch (error) {
    console.error('Error fetching class details:', error);
  } finally {
    loading.value = false;
  }
};

const fetchProfesseurs = async () => {
    try { const response = await apiClient.get("/professeurs"); professeurs.value = response.data; }
    catch (error) { console.error("Erreur chargement professeurs:", error); }
};

const fetchSalles = async () => {
    try { const response = await apiClient.get("/salles"); salles.value = response.data; }
    catch (error) { console.error("Erreur chargement salles:", error); }
};

const fetchCours = async () => {
    try { const response = await apiClient.get(`/classes/${classeId}/cours`); courses.value = response.data; }
    catch (error) { console.error("Erreur chargement cours:", error); }
};

onMounted(() => { fetchClasseData(); fetchProfesseurs(); fetchSalles(); fetchCours(); });
</script>

<template>
  <div v-if="loading" class="flex justify-center p-12">
    <svg class="animate-spin h-8 w-8 text-cyan-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
    </svg>
  </div>

  <div v-else-if="classe" class="space-y-6">
    <Header :classe="classe"/>
    <NavigationTab :classe="classe" v-model:activeTab="activeTab"/>
    <OngletEtudiant :classe="classe" v-show="activeTab === 'students'" @removeStudent="fetchClasseData" @addStudent="fetchClasseData"/>
    <OngletModule :classe="classe" :professeurs="professeurs" v-show="activeTab === 'modules'" @addModule="fetchClasseData" @removeModule="fetchClasseData"/>
    <OngletCours :classe="classe" :courses="courses" :professeurs="professeurs" :salles="salles" v-show="activeTab === 'courses'" @addCourse="fetchCours" @removeCourse="fetchCours"/>
    <OngletFeuillePresence :classe="classe" v-show="activeTab === 'feuilles'"/>
  </div>

  <div v-else class="text-center py-12">
    <h2 class="text-xl font-bold text-red-500">Classe introuvable</h2>
    <p class="text-slate-500">Retourner a la liste des classes.</p>
  </div>
</template>
