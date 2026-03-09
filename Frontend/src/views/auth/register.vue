<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";
import { useAuthStore } from "@/stores/authStore";

const router = useRouter();
const authStore = useAuthStore();

const form = ref({
  nom: "",
  prenom: "",
  gender: "homme",
  code: "",
  numero: "",
  email: "",
  password: "",
  password_confirmation: "",
  role: "admin",
});

const loading = ref(false);
const errors = ref({});
const globalError = ref(null);

const submit = async () => {
  errors.value = {};
  globalError.value = null;
  loading.value = true;
  try {
    await authStore.register(form.value);
    router.push({ name: "login" });
  } catch (e) {
    if (e.response?.status === 422) {
      errors.value = e.response.data.errors || {};
    } else {
      globalError.value = "Une erreur est survenue. Veuillez réessayer.";
    }
  } finally {
    loading.value = false;
  }
};
</script>

<template>
  <div class="min-h-screen bg-gray-100 flex items-center justify-center p-4">
    <div class="w-full max-w-2xl">

      <!-- Logo -->
      <div class="text-center mb-8">
        <div class="inline-flex items-center gap-2">
          <div class="w-10 h-10 rounded-md bg-cyan-600 flex items-center justify-center text-white font-bold text-xl">D</div>
          <span class="text-2xl font-bold text-slate-800">DigitAppel</span>
        </div>
        <p class="text-slate-400 mt-2 text-sm">Créer un nouveau compte</p>
      </div>

      <!-- Card -->
      <div class="bg-white rounded-md border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
          <h2 class="text-lg font-semibold text-slate-800">Inscription</h2>
        </div>

        <form @submit.prevent="submit" class="p-6 space-y-5">

          <!-- Global Error -->
          <div v-if="globalError" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-md text-sm flex items-center gap-2">
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ globalError }}
          </div>

          <!-- Role -->
          <div class="space-y-1">
            <label class="text-sm font-medium text-slate-600">Rôle</label>
            <div class="flex gap-3">
              <label v-for="r in [{ value: 'admin', label: 'Administrateur' }, { value: 'surveillant', label: 'Surveillant' }]" :key="r.value"
                :class="['flex-1 flex items-center justify-center gap-2 px-4 py-2.5 rounded-md border cursor-pointer text-sm font-medium transition-colors', form.role === r.value ? 'bg-cyan-50 border-cyan-400 text-cyan-700' : 'bg-white border-gray-200 text-slate-600 hover:bg-gray-50']">
                <input type="radio" v-model="form.role" :value="r.value" class="sr-only"/>
                {{ r.label }}
              </label>
            </div>
          </div>

          <!-- Nom / Prénom -->
          <div v-show="form.role == 'surveillant'"  class="grid grid-cols-2 gap-4">
            <div class="space-y-1">
              <label class="text-sm font-medium text-slate-600">Prénom</label>
              <input v-model="form.prenom" type="text" placeholder="Jean" class="w-full px-3 py-2 rounded-md border border-gray-200 bg-white text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none text-sm" :required="form.role === 'surveillant'"/>
              <p v-if="errors.prenom" class="text-xs text-red-500">{{ errors.prenom[0] }}</p>
            </div>
            <div class="space-y-1">
              <label class="text-sm font-medium text-slate-600">Nom</label>
              <input v-model="form.nom" type="text" placeholder="Dupont" class="w-full px-3 py-2 rounded-md border border-gray-200 bg-white text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none text-sm" :required="form.role === 'surveillant'"/>
              <p v-if="errors.nom" class="text-xs text-red-500">{{ errors.nom[0] }}</p>
            </div>
          </div>

          <!-- Genre / Code -->
          <div v-show="form.role == 'surveillant'" class="grid grid-cols-2 gap-4">
            <div class="space-y-1">
              <label class="text-sm font-medium text-slate-600">Genre</label>
              <select v-model="form.gender" class="w-full px-3 py-2 rounded-md border border-gray-200 bg-white text-slate-700 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none text-sm">
                <option value="homme">Homme</option>
                <option value="femme">Femme</option>
              </select>
              <p v-if="errors.gender" class="text-xs text-red-500">{{ errors.gender[0] }}</p>
            </div>
            <div class="space-y-1">
              <label class="text-sm font-medium text-slate-600">Code / Matricule</label>
              <input v-model="form.code" type="text" placeholder="ADM-001" class="w-full px-3 py-2 rounded-md border border-gray-200 bg-white text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none text-sm" :required="form.role === 'surveillant'"/>
              <p v-if="errors.code" class="text-xs text-red-500">{{ errors.code[0] }}</p>
            </div>
          </div>

          <!-- Numero / Email -->
          <div class="grid gap-4" :class="form.role == 'surveillant' ? 'grid-cols-2' : 'grid-cols-1'">
            <div v-show="form.role == 'surveillant'" class="space-y-1">
              <label class="text-sm font-medium text-slate-600">Numéro de téléphone</label>
              <input v-model="form.numero" type="tel" placeholder="+221 XX XXX XX XX" class="w-full px-3 py-2 rounded-md border border-gray-200 bg-white text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none text-sm" :required="form.role === 'surveillant'"/>
              <p v-if="errors.numero" class="text-xs text-red-500">{{ errors.numero[0] }}</p>
            </div>
            <div class="space-y-1">
              <label class="text-sm font-medium text-slate-600">Adresse e-mail</label>
              <input v-model="form.email" type="email" placeholder="admin@exemple.com" class="w-full px-3 py-2 rounded-md border border-gray-200 bg-white text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none text-sm" required />
              <p v-if="errors.email" class="text-xs text-red-500">{{ errors.email[0] }}</p>
            </div>
          </div>

          <!-- Password / Confirmation -->
          <div class="grid grid-cols-2 gap-4">
            <div class="space-y-1">
              <label class="text-sm font-medium text-slate-600">Mot de passe</label>
              <input v-model="form.password" type="password" placeholder="••••••••" required class="w-full px-3 py-2 rounded-md border border-gray-200 bg-white text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none text-sm"/>
              <p v-if="errors.password" class="text-xs text-red-500">{{ errors.password[0] }}</p>
            </div>
            <div class="space-y-1">
              <label class="text-sm font-medium text-slate-600">Confirmer le mot de passe</label>
              <input v-model="form.password_confirmation" type="password" placeholder="••••••••" required class="w-full px-3 py-2 rounded-md border border-gray-200 bg-white text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none text-sm"/>
            </div>
          </div>

          <!-- Submit -->
          <button
            type="submit"
            :disabled="loading"
            class="w-full py-2.5 bg-cyan-600 hover:bg-cyan-700 text-white font-semibold rounded-md transition-colors flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed"
          >
            <svg v-if="loading" class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
            </svg>
            {{ loading ? "Création du compte..." : "Créer le compte" }}
          </button>
        </form>

        <!-- Footer link -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 text-center text-sm text-slate-500">
          Déjà un compte ?
          <router-link :to="{ name: 'login' }" class="text-cyan-600 hover:text-cyan-700 font-medium">Se connecter</router-link>
        </div>
      </div>

      <p class="text-center text-xs text-slate-400 mt-6">&copy; 2026 DigitAppel</p>
    </div>
  </div>
</template>
