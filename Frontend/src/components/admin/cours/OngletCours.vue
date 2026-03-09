<script setup>
import { ref } from 'vue';
import apiClient from '@/router/request';

const props = defineProps({
    classe: Object,
    courses: Array,
    professeurs: Array,
    salles: Array
});

const emits = defineEmits(['addCourse', 'removeCourse']);
const courseErrors = ref({});
const showAddCourseModal = ref(false);

const days = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
const hours = Array.from({length: 14}, (_, i) => i + 8);

const courseForm = ref({
  classe_id: props.classe.id, module_id: '', salle_id: '', jour: 'Lundi', heure_debut: 8, duree: 120, statut: 'En attente'
});

const addCourse = async () => {
    courseErrors.value = {};
    try {
        await apiClient.post('/cours', courseForm.value);
        showAddCourseModal.value = false;
        emits('addCourse');
        courseForm.value = { classe_id: props.classe.id, module_id: '', salle_id: '', jour: 'Lundi', heure_debut: 8, duree: 120, statut: 'En attente' };
    } catch (error) {
        if(error.response && error.response.data.errors) {
            courseErrors.value = error.response.data.errors;
        } else { console.error(error); }
    }
}

const deleteCourse = async (id) => {
    if(!confirm("Supprimer ce cours ?")) return;
    try {
        await apiClient.delete(`/cours/${id}`);
        emits('removeCourse');
    } catch (e) { console.error(e); }
}

const getCourseStyle = (course) => {
    const dayIndex = days.indexOf(course.jour);
    if (dayIndex === -1) return {};
    const startHour = course.heure_debut;
    const durationHours = course.duree / 60;
    const rowStart = (startHour - 8) + 2;
    return {
        gridColumnStart: dayIndex + 2,
        gridRowStart: rowStart,
        gridRowEnd: `span ${durationHours}`
    };
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex justify-between items-center">
            <h3 class="font-bold text-lg text-slate-800">Emploi du temps</h3>
            <button @click="showAddCourseModal = true" class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white rounded-md text-sm font-medium flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Ajouter un cours
            </button>
        </div>

        <div class="bg-white rounded-md shadow-sm border border-gray-200 overflow-auto">
            <div class="min-w-[800px] p-4">
                 <div class="grid grid-cols-[60px_repeat(6,1fr)] grid-rows-[30px_repeat(14,35px)]">
                     <div class="row-start-1 col-start-1 border-b border-r border-gray-200 bg-gray-50"></div>
                     <div v-for="(day, index) in days" :key="day" class="row-start-1 text-center font-semibold text-xs uppercase py-2 bg-gray-50 border-b border-gray-200 flex items-center justify-center text-slate-600" :style="{ gridColumnStart: index + 2 }">{{ day }}</div>
                     <div v-for="(hour, index) in hours" :key="hour" class="text-right pr-2 text-xs text-slate-400 font-medium py-2 border-r border-gray-200" :style="{ gridRowStart: index + 2 }">{{ hour }}h</div>

                     <template v-for="col in 6" :key="'col-'+col">
                        <div :style="{ gridColumnStart: col + 1, gridRowStart: 2, gridRowEnd: 16 }" class="pointer-events-none border-r border-dashed border-gray-300 h-full w-full"></div>
                     </template>
                     <template v-for="row in 14" :key="'row-'+row">
                         <div :style="{ gridColumnStart: 2, gridColumnEnd: 8, gridRowStart: row + 1 }" class="pointer-events-none border-b border-dashed border-gray-300 w-full h-full"></div>
                     </template>

                     <div v-for="course in courses" :key="course.id" class="bg-gray-700 border-l-4 border-cyan-600 p-2 m-0 text-xs flex flex-col justify-start overflow-hidden relative group hover:z-10 hover:shadow-lg transition-all rounded-r" :class="{'opacity-50': course.statut === 'Annule'}" :style="getCourseStyle(course)">
                          <div class="font-bold text-white truncate">{{ course.module?.nom }}</div>
                          <div class="text-white truncate text-[10px]">{{ course.salle?.nom }}</div>
                          <div class="text-white opacity-70 text-[10px]">{{ course.heure_debut }}h - {{ course.heure_debut + course.duree/60 }}h</div>
                          <button @click.stop="deleteCourse(course.id)" title="Supprimer" class="absolute top-1 right-1 opacity-0 group-hover:opacity-100 bg-red-500 text-white rounded-full size-5 p-0.5 flex items-center justify-center hover:bg-red-600 transition-opacity">
                              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                          </button>
                     </div>
                 </div>
            </div>
        </div>

        <div v-if="showAddCourseModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40" @click.self="showAddCourseModal = false">
            <div class="bg-white rounded-md shadow-xl w-full max-w-lg border border-gray-200 p-6 space-y-4">
                <h3 class="text-lg font-bold text-slate-800">Programmer un cours</h3>

                <div v-if="courseErrors.classe_conflict" class="p-3 bg-red-50 text-red-700 rounded-md text-sm border border-red-200">{{ courseErrors.classe_conflict[0] }}</div>
                <div v-if="courseErrors.salle_conflict" class="p-3 bg-red-50 text-red-700 rounded-md text-sm border border-red-200">{{ courseErrors.salle_conflict[0] }}</div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="col-span-2">
                         <label class="block text-sm font-medium text-slate-600 mb-1">Module</label>
                         <select v-model="courseForm.module_id" class="w-full p-2.5 rounded-md border border-gray-300 bg-white text-slate-700 focus:border-cyan-500 focus:ring-cyan-500">
                            <option value="" disabled>Selectionner un module</option>
                            <option v-for="mod in classe.modules" :key="mod.id" :value="mod.id">{{ mod.nom }} <span v-if="mod.professeur">({{ mod.professeur.nom }})</span></option>
                         </select>
                         <p v-if="courseErrors.module_id" class="text-xs text-red-500 mt-1">{{ courseErrors.module_id[0] }}</p>
                    </div>
                     <div class="col-span-2">
                         <label class="block text-sm font-medium text-slate-600 mb-1">Salle</label>
                         <select v-model="courseForm.salle_id" class="w-full p-2.5 rounded-md border border-gray-300 bg-white text-slate-700 focus:border-cyan-500 focus:ring-cyan-500" :class="{'border-red-500': courseErrors.salle_conflict}">
                            <option value="" disabled>Selectionner une salle</option>
                            <option v-for="salle in salles" :key="salle.id" :value="salle.id">{{ salle.nom }} ({{ salle.capacite }} places)</option>
                         </select>
                         <p v-if="courseErrors.salle_id" class="text-xs text-red-500 mt-1">{{ courseErrors.salle_id[0] }}</p>
                    </div>
                    <div>
                         <label class="block text-sm font-medium text-slate-600 mb-1">Jour</label>
                         <select v-model="courseForm.jour" class="w-full p-2.5 rounded-md border border-gray-300 bg-white text-slate-700 focus:border-cyan-500 focus:ring-cyan-500">
                            <option v-for="day in days" :key="day" :value="day">{{ day }}</option>
                         </select>
                         <p v-if="courseErrors.jour" class="text-xs text-red-500 mt-1">{{ courseErrors.jour[0] }}</p>
                    </div>
                    <div>
                         <label class="block text-sm font-medium text-slate-600 mb-1">Heure de debut</label>
                         <select v-model="courseForm.heure_debut" class="w-full p-2.5 rounded-md border border-gray-300 bg-white text-slate-700 focus:border-cyan-500 focus:ring-cyan-500" :class="{'border-red-500': courseErrors.heure_debut}">
                            <option v-for="h in hours" :key="h" :value="h">{{ h }}h00</option>
                         </select>
                         <p v-if="courseErrors.heure_debut" class="text-xs text-red-500 mt-1">{{ courseErrors.heure_debut[0] }}</p>
                    </div>
                    <div class="col-span-2">
                         <label class="block text-sm font-medium text-slate-600 mb-1">Duree (h)</label>
                         <div class="flex gap-2">
                            <button v-for="h in [1, 2, 3, 4]" :key="h" @click="courseForm.duree = h * 60" :class="[courseForm.duree === h * 60 ? 'bg-cyan-600 text-white border-cyan-600' : 'bg-white text-slate-600 border-gray-300 hover:bg-gray-50']" class="flex-1 py-2 px-4 rounded-md border text-sm font-medium transition-colors">{{ h }}h</button>
                         </div>
                         <p v-if="courseErrors.duree" class="text-xs text-red-500 mt-1">{{ courseErrors.duree[0] }}</p>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <button @click="showAddCourseModal = false" class="px-4 py-2 text-slate-600 bg-gray-100 rounded-md hover:bg-gray-200 transition-colors">Annuler</button>
                    <button @click="addCourse" class="px-4 py-2 text-white bg-cyan-600 rounded-md hover:bg-cyan-700 transition-colors">Enregistrer</button>
                </div>
            </div>
        </div>
    </div>
</template>
