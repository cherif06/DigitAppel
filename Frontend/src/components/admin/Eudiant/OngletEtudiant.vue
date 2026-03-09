<script setup>
import { ref } from "vue";
import apiClient from "@/router/request";

const props = defineProps({
    classe: { type: Object, required: true }
});

const emit = defineEmits(['removeStudent', 'addStudent']);
const showAddStudentModal = ref(false);

const studentForm = ref({
  prenom: '', nom: '', code: '', numero: '', birthdate: '', gender: 'homme', classe_id: props.classe.id
});

const addStudent = async () => {
    try {
        await apiClient.post('/etudiants', { ...studentForm.value, classe_id: props.classe.id });
        showAddStudentModal.value = false;
        studentForm.value = { prenom: '', nom: '', code: '', numero: '', birthdate: '', gender: 'homme', classe_id: props.classe.id };
        emit('addStudent');
    } catch (error) {
        console.error('Error adding student:', error);
    }
};

const removeStudent = async (studentId) => {
    if (!confirm('Etes-vous sur de vouloir retirer cet etudiant ?')) return;
    try {
        await apiClient.delete(`/etudiants/${studentId}`);
        emit('removeStudent');
    } catch (error) {
        console.error('Error removing student:', error);
    }
};
</script>

<template>
  <div>
    <div class="space-y-4">
        <div class="flex justify-end">
            <button @click="showAddStudentModal = true" class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white rounded-md text-sm font-medium flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Ajouter un etudiant
            </button>
        </div>

        <div class="bg-white rounded-md border border-gray-200 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 text-slate-600 text-xs uppercase font-semibold">
                    <tr>
                        <th class="px-6 py-3">Nom complet</th>
                        <th class="px-6 py-3">Matricule</th>
                        <th class="px-6 py-3">Telephone</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr v-if="!classe.etudiants || classe.etudiants.length === 0">
                        <td colspan="4" class="px-6 py-8 text-center text-slate-400">Aucun etudiant dans cette classe.</td>
                    </tr>
                    <tr v-for="etudiant in classe.etudiants" :key="etudiant.id" class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-3 font-medium text-slate-800">
                            {{ etudiant.prenom }} {{ etudiant.nom }}
                            <span v-if="etudiant.id === classe.responsable_id" class="inline-block ml-2 px-2 py-0.5 text-[10px] bg-cyan-100 text-cyan-700 rounded font-semibold">RESPONSABLE</span>
                        </td>
                        <td class="px-6 py-3 text-slate-500 font-mono text-sm">{{ etudiant.code || '-' }}</td>
                        <td class="px-6 py-3 text-slate-500">{{ etudiant.numero || '-' }}</td>
                        <td class="px-6 py-3 text-right">
                            <button @click="removeStudent(etudiant.id)" class="text-red-500 hover:text-red-700 p-1 rounded hover:bg-red-50 transition-colors" title="Retirer">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div v-if="showAddStudentModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40" @click.self="showAddStudentModal = false">
        <div class="bg-white rounded-md shadow-xl w-full max-w-lg border border-gray-200 p-6 space-y-4">
            <h3 class="text-lg font-bold text-slate-800">Ajouter un etudiant</h3>
            <div class="grid grid-cols-2 gap-4">
                <input v-model="studentForm.prenom" placeholder="Prenom" class="w-full p-2.5 rounded-md border border-gray-300 bg-white text-slate-700 focus:border-cyan-500 focus:ring-cyan-500" />
                <input v-model="studentForm.nom" placeholder="Nom" class="w-full p-2.5 rounded-md border border-gray-300 bg-white text-slate-700 focus:border-cyan-500 focus:ring-cyan-500" />
                <input v-model="studentForm.code" placeholder="Matricule" class="w-full p-2.5 rounded-md border border-gray-300 bg-white text-slate-700 focus:border-cyan-500 focus:ring-cyan-500" />
                <input v-model="studentForm.numero" placeholder="Telephone" class="w-full p-2.5 rounded-md border border-gray-300 bg-white text-slate-700 focus:border-cyan-500 focus:ring-cyan-500" />
                <input v-model="studentForm.birthdate" type="date" class="w-full p-2.5 rounded-md border border-gray-300 bg-white text-slate-700 focus:border-cyan-500 focus:ring-cyan-500" />
                <select v-model="studentForm.gender" class="w-full p-2.5 rounded-md border border-gray-300 bg-white text-slate-700 focus:border-cyan-500 focus:ring-cyan-500">
                    <option value="homme">Homme</option>
                    <option value="femme">Femme</option>
                </select>
            </div>
            <div class="flex justify-end gap-3 mt-4">
                <button @click="showAddStudentModal = false" class="px-4 py-2 text-slate-600 bg-gray-100 rounded-md hover:bg-gray-200">Annuler</button>
                <button @click="addStudent" class="px-4 py-2 text-white bg-cyan-600 rounded-md hover:bg-cyan-700">Ajouter</button>
            </div>
        </div>
    </div>
  </div>
</template>
