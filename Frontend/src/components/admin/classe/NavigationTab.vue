<script setup>
const props = defineProps({
  classe: { type: Object, required: true },
  activeTab: { type: String, default: "students" }
});
const emit = defineEmits(["update:activeTab"]);
</script>

<template>
  <div class="border-b border-gray-200">
    <nav class="-mb-px flex gap-6">
      <button @click="emit('update:activeTab', 'students')" :class="[ activeTab === 'students' ? 'border-cyan-600 text-cyan-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-gray-300' ]" class="whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm transition-colors">
        Etudiants ({{ classe.etudiants ? classe.etudiants.length : 0 }})
      </button>
      <button @click="emit('update:activeTab', 'modules')" :class="[ activeTab === 'modules' ? 'border-cyan-600 text-cyan-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-gray-300' ]" class="whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm transition-colors">
        Modules ({{ classe.modules ? classe.modules.length : 0 }})
      </button>
      <button @click="emit('update:activeTab', 'courses')" :class="[ activeTab === 'courses' ? 'border-cyan-600 text-cyan-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-gray-300' ]" class="whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm transition-colors">
        Cours (Planning)
      </button>
      <button @click="emit('update:activeTab', 'feuilles')" :class="[ activeTab === 'feuilles' ? 'border-cyan-600 text-cyan-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-gray-300' ]" class="whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm transition-colors">
        Feuilles de Presence
      </button>
    </nav>
  </div>
</template>
