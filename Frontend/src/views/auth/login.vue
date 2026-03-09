<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";
import { useAuthStore } from "@/stores/authStore";

const router = useRouter();
const authStore = useAuthStore();

const form = ref({ email: "", password: "" });
const loading = ref(false);
const error = ref(null);

const submit = async () => {
  error.value = null;
  loading.value = true;
  try {
    await authStore.login(form.value);
    router.push({ path: "/admin/feuille-presences" });
  } catch (e) {
    if (e.response?.status === 422 || e.response?.status === 401) {
      error.value = "Email ou mot de passe incorrect.";
    } else {
      error.value = "Une erreur est survenue. Veuillez réessayer.";
    }
  } finally {
    loading.value = false;
  }
};
</script>

<template>
  <div class="min-h-screen bg-gray-100 flex items-center justify-center p-4">
    <div class="w-full max-w-md">

      <!-- Logo -->
      <div class="text-center mb-8">
        <div class="inline-flex items-center gap-2">
          <div class="w-10 h-10 rounded-md bg-cyan-600 flex items-center justify-center text-white font-bold text-xl">D</div>
          <span class="text-2xl font-bold text-slate-800">DigitAppel</span>
        </div>
        <p class="text-slate-400 mt-2 text-sm">Connectez-vous à votre espace administrateur</p>
      </div>

      <!-- Card -->
      <div class="bg-white rounded-md border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
          <h2 class="text-lg font-semibold text-slate-800">Connexion</h2>
        </div>

        <form @submit.prevent="submit" class="p-6 space-y-5">

          <!-- Error Alert -->
          <div v-if="error" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-md text-sm flex items-center gap-2">
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ error }}
          </div>

          <!-- Email -->
          <div class="space-y-1">
            <label class="text-sm font-medium text-slate-600">Adresse e-mail</label>
            <input
              v-model="form.email"
              type="email"
              autocomplete="email"
              required
              placeholder="admin@exemple.com"
              class="w-full px-3 py-2 rounded-md border border-gray-200 bg-white text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none transition-all text-sm"
            />
          </div>

          <!-- Password -->
          <div class="space-y-1">
            <label class="text-sm font-medium text-slate-600">Mot de passe</label>
            <input
              v-model="form.password"
              type="password"
              autocomplete="current-password"
              required
              placeholder="••••••••"
              class="w-full px-3 py-2 rounded-md border border-gray-200 bg-white text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none transition-all text-sm"
            />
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
            {{ loading ? "Connexion..." : "Se connecter" }}
          </button>
        </form>

        <!-- Footer link -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 text-center text-sm text-slate-500">
          Pas encore de compte ?
          <router-link :to="{ name: 'register' }" class="text-cyan-600 hover:text-cyan-700 font-medium">Créer un compte</router-link>
        </div>
      </div>

      <p class="text-center text-xs text-slate-400 mt-6">&copy; 2026 DigitAppel</p>
    </div>
  </div>
</template>
