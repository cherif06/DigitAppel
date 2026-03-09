<script setup>
const props = defineProps({
  classe: {
    type: Object,
    required: true
  }
});
</script>

<template>
  <div class="group bg-white rounded-md border border-gray-200 p-5 hover:shadow-md transition-all duration-300 hover:border-cyan-300 flex flex-col justify-between">
    <router-link :to="`/admin/classes/${classe.id}`" class="no-underline">
      <div class="flex justify-between items-start mb-4">
        <div>
          <h2 class="text-xl font-bold text-slate-800 group-hover:text-cyan-600 transition-colors">{{ classe.nom }}</h2>
          <span class="inline-block mt-1 text-xs font-semibold px-2 py-0.5 rounded bg-gray-100 text-slate-500">{{ classe.annee }}</span>
        </div>
        <div class="p-2 bg-cyan-50 rounded-md text-cyan-600">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
          </svg>
        </div>
      </div>

      <div class="space-y-3 pt-4 border-t border-gray-100 mt-2">
        <div class="flex items-center gap-3 text-sm">
          <div class="flex items-center justify-center w-8 h-8 rounded-full bg-cyan-50 text-cyan-600 font-bold shrink-0 text-xs">
            {{ classe.responsable ? classe.responsable.prenom[0] + classe.responsable.nom[0] : '?' }}
          </div>
          <div class="flex flex-col">
            <span class="text-slate-400 text-xs uppercase tracking-wider font-semibold">Responsable</span>
            <span class="font-medium text-slate-700 truncate w-full">
              {{ classe.responsable ? `${classe.responsable.prenom} ${classe.responsable.nom}` : 'Non assigne' }}
            </span>
          </div>
        </div>

        <div class="flex items-center gap-3 text-sm">
          <div class="flex items-center justify-center w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
          </div>
          <div class="flex flex-col">
            <span class="text-slate-400 text-xs uppercase tracking-wider font-semibold">Effectif</span>
            <span class="font-medium text-slate-700">{{ classe.etudiants_count }} Etudiants</span>
          </div>
        </div>
      </div>

      <div class="mt-5 pt-3 flex justify-end">
        <span class="text-sm font-medium text-cyan-600 hover:text-cyan-800 transition-colors flex items-center gap-1 group/btn">
          Gerer la classe
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-transform group-hover/btn:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
          </svg>
        </span>
      </div>
    </router-link>
  </div>
</template>
