<script setup>
import { useRoute, useRouter } from "vue-router";
import { computed } from "vue";
import { useAuthStore } from "@/stores/authStore";

const route = useRoute();
const router = useRouter();
const authStore = useAuthStore();

const pageTitle = computed(() => {
  if (route.name) {
    return route.name.charAt(0).toUpperCase() + route.name.slice(1);
  }
  return "Dashboard";
});

const breadcrumbs = computed(() => {
  const paths = route.path.split("/").filter((p) => p);
  return paths.map((p, index) => ({
    name: p.charAt(0).toUpperCase() + p.slice(1),
    path: "/" + paths.slice(0, index + 1).join("/"),
    active: index === paths.length - 1,
  }));
});

const userInitials = computed(() => {
  const u = authStore.user;
  if (!u) return "A";
  const prenom = u.surveillant?.prenom || "";
  const nom = u.surveillant?.nom || "";
  return ((prenom[0] || "") + (nom[0] || "")).toUpperCase() || "A";
});

const userName = computed(() => {
  const u = authStore.user;
  if (!u) return "Admin";
  if (u.surveillant) return `${u.surveillant.prenom} ${u.surveillant.nom}`;
  return u.email;
});

const logout = async () => {
  await authStore.logout();
  router.push({ name: "login" });
};
</script>

<template>
  <header class="sticky top-0 z-30 flex items-center justify-between px-6 h-16 bg-white border-b border-gray-200">
    <div class="flex flex-col">
      <h1 class="text-lg font-semibold text-slate-800 hidden md:block">{{ pageTitle }}</h1>
      <nav class="flex text-xs text-slate-500" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2">
          <li v-for="(crumb, index) in breadcrumbs" :key="crumb.path" class="inline-flex items-center">
            <span v-if="index > 0" class="mx-1.5 text-gray-300">/</span>
            <span v-if="crumb.active" class="font-medium text-slate-700">{{ crumb.name }}</span>
            <router-link v-else :to="crumb.path" class="hover:text-cyan-600 hover:underline">{{ crumb.name }}</router-link>
          </li>
        </ol>
      </nav>
    </div>

    <div class="flex items-center gap-3">
      <div class="relative group cursor-pointer">
        <div class="flex items-center gap-2 p-1.5 rounded-md hover:bg-gray-50 transition-colors">
          <div class="w-8 h-8 rounded-full bg-cyan-600 flex items-center justify-center text-white font-bold text-sm">{{ userInitials }}</div>
          <span class="hidden md:block text-sm font-medium text-slate-700 pr-1">{{ userName }}</span>
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 hidden md:block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </div>
        <div class="absolute right-0 mt-1 w-48 bg-white border border-gray-200 rounded-md shadow-lg py-1 hidden group-hover:block">
          <a href="#" class="block px-4 py-2 text-sm text-slate-600 hover:bg-gray-50">Profil</a>
          <a href="#" class="block px-4 py-2 text-sm text-slate-600 hover:bg-gray-50">Parametres</a>
          <div class="border-t border-gray-100 my-1"></div>
          <button @click="logout" class="w-full text-left block px-4 py-2 text-sm text-red-600 hover:bg-red-50">Déconnexion</button>
        </div>
      </div>
    </div>
  </header>
</template>
