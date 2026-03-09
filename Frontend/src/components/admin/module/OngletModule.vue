<script setup>
import { ref, watch } from "vue";
import apiClient from "@/router/request";

const props = defineProps({
    classe: Object,
    professeurs: Array
});

const emits = defineEmits(['addModule', 'removeModule']);
const showAddModuleModal = ref(false);
const moduleDuree = ref(30);

watch(moduleDuree, (newVal) => {
    moduleForm.value.duree = moduleDuree.value * 60;
});

const moduleForm = ref({
  nom: '', duree: moduleDuree.value * 60, classe_id: props.classe.id, professeur_id: null
});

const addModule = async () => {
    try {
        await apiClient.post('/modules', { ...moduleForm.value, classe_id: props.classe.id });
        showAddModuleModal.value = false;
        moduleForm.value = { nom: '', duree: moduleDuree.value, classe_id: props.classe.id, professeur_id: null };
        emits('addModule');
    } catch (error) {
        console.error('Error adding module:', error);
    }
};

const removeModule = async (moduleId) => {
    if (!confirm('Supprimer ce module ?')) return;
    try {
        await apiClient.delete(`/modules/${moduleId}`);
        emits('removeModule');
    } catch (error) {
        console.error('Error removing module:', error);
    }
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex justify-end">
            <button @click="showAddModuleModal = true" class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white rounded-md text-sm font-medium flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Creer un module
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div v-if="!classe.modules || classe.modules.length === 0" class="col-span-full py-12 text-center bg-white rounded-md border border-gray-200 border-dashed">
                <p class="text-slate-400">Aucun module associe.</p>
            </div>

            <div v-for="module in classe.modules" :key="module.id" class="bg-white p-5 rounded-md border border-gray-200 flex flex-col justify-between hover:shadow-sm transition-shadow">
                <div>
                    <h3 class="font-bold text-lg text-slate-800">{{ module.nom }}</h3>
                    <p class="text-sm text-slate-500">Duree: {{ module.duree / 60 }}h</p>
                    <p v-if="module.professeur" class="text-sm font-medium text-slate-700 mt-2 flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        {{ module.professeur.prenom }} {{ module.professeur.nom }}
                    </p>
                </div>
                <div class="flex justify-end mt-4 pt-4 border-t border-gray-100">
                     <button @click="removeModule(module.id)" class="text-red-500 hover:text-red-700 text-sm font-medium">Supprimer</button>
                </div>
            </div>
        </div>

        <div v-if="showAddModuleModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40" @click.self="showAddModuleModal = false">
            <div class="bg-white rounded-md shadow-xl w-full max-w-md border border-gray-200 p-6 space-y-4">
                <h3 class="text-lg font-bold text-slate-800">Nouveau Module</h3>
                <div class="space-y-3">
                    <input v-model="moduleForm.nom" placeholder="Nom du module" class="w-full p-2.5 rounded-md border border-gray-300 bg-white text-slate-700 focus:border-cyan-500 focus:ring-cyan-500" />
                    <div class="flex items-center gap-2">
                        <label class="text-sm text-slate-600">Duree (h):</label>
                        <input v-model="moduleDuree" type="number" min="1" class="w-24 p-2.5 rounded-md border border-gray-300 bg-white text-slate-700 focus:border-cyan-500 focus:ring-cyan-500" />
                    </div>
                    <div>
                        <label class="text-sm font-medium text-slate-600 block mb-1">Professeur responsable</label>
                        <select v-model="moduleForm.professeur_id" class="w-full p-2.5 rounded-md border border-gray-300 bg-white text-slate-700 focus:border-cyan-500 focus:ring-cyan-500">
                            <option :value="null">Selectionner un professeur</option>
                            <option v-for="prof in professeurs" :key="prof.id" :value="prof.id">{{ prof.prenom }} {{ prof.nom }} ({{ prof.code }})</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-4">
                    <button @click="showAddModuleModal = false" class="px-4 py-2 text-slate-600 bg-gray-100 rounded-md hover:bg-gray-200">Annuler</button>
                    <button @click="addModule" class="px-4 py-2 text-white bg-cyan-600 rounded-md hover:bg-cyan-700">Creer</button>
                </div>
            </div>
        </div>
    </div>
</template>
