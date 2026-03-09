<script setup>
import { onMounted, ref } from "vue";
import apiClient from "@/router/request";
import ClasseCard from "@/components/admin/classe/ClasseCard.vue";
import AddModal from "@/components/admin/classe/AddModal.vue";

const classes = ref([]);
const loading = ref(true);

const addNewClasse = (newClasse) => {
  classes.value.unshift(newClasse);
};

onMounted(async () => {
  try {
    const response = await apiClient.get("/classes/stats/etudiant-count");
    classes.value = response.data;
  } catch (error) {
    console.error("Error fetching classes:", error);
  } finally {
    loading.value = false;
  }
});
</script>

<template>
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
      <h1 class="text-2xl font-bold text-slate-800">Gestion des Classes</h1>
      <AddModal @addNewClasse="addNewClasse" />
    </div>

    <div v-if="loading" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div v-for="n in 6" :key="n" class="bg-white rounded-md p-6 border border-gray-200 animate-pulse h-40">
        <div class="h-6 bg-gray-200 rounded w-1/3 mb-4"></div>
        <div class="h-4 bg-gray-200 rounded w-1/2 mb-2"></div>
        <div class="h-4 bg-gray-200 rounded w-1/4"></div>
      </div>
    </div>

    <div v-else-if="classes.length === 0" class="flex flex-col items-center justify-center py-12 bg-white rounded-md border border-gray-200 border-dashed">
      <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-cyan-50 text-cyan-600 mb-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
        </svg>
      </div>
      <h3 class="text-lg font-medium text-slate-800">Aucune classe trouvee</h3>
      <p class="text-slate-400 mt-1">Commencez par creer une nouvelle classe.</p>
    </div>

    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <ClasseCard v-for="classe in classes" :key="classe.id" :classe="classe" />
    </div>
  </div>
</template>
