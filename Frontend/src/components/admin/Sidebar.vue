<script setup>
import { ref, onMounted, onUnmounted } from "vue";

const isCollapsed = ref(false);
const isMobileOpen = ref(false);

const toggleCollapse = () => {
  isCollapsed.value = !isCollapsed.value;
};

const toggleMobile = () => {
  isMobileOpen.value = !isMobileOpen.value;
};

const handleResize = () => {
  if (window.innerWidth >= 768) {
    isMobileOpen.value = false;
  }
};

onMounted(() => {
  window.addEventListener("resize", handleResize);
});

onUnmounted(() => {
  window.removeEventListener("resize", handleResize);
});

const navLinks = [
  {
    name: "Cours a venir",
    path: "/admin/cours-a-venir",
    icon: "M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z",
  },
  {
    name: "Feuille de presence",
    path: "/admin/feuille-presences",
    icon: "M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6z M9 8h6 M9 12h6 M9 16h6",
  },
  {
    name: "Classes",
    path: "/admin/classes",
    icon: "M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10",
  },
  {
    name: "Professeurs",
    path: "/admin/professeurs",
    icon: "M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z",
  },
  {
    name: "Salles",
    path: "/admin/salles",
    icon: "M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z",
  },
];
</script>

<template>
  <div class="relative z-50">
    <button
      class="fixed top-4 left-4 z-50 md:hidden p-2 rounded-md bg-white text-slate-600 border border-gray-200 shadow-sm hover:shadow-md transition-all"
      @click="toggleMobile"
      aria-label="Ouvrir le menu"
    >
      <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
      </svg>
    </button>

    <div
      class="fixed inset-0 z-40 bg-black/40 transition-opacity duration-300 md:hidden"
      :class="isMobileOpen ? 'opacity-100 visible' : 'opacity-0 invisible'"
      @click="toggleMobile"
    ></div>

    <aside
      class="fixed md:sticky top-0 left-0 h-screen flex flex-col transition-all duration-300 ease-in-out overflow-y-auto overflow-x-hidden z-50 bg-slate-800 text-slate-300"
      :class="[
        isCollapsed ? 'md:w-20' : 'md:w-60',
        isMobileOpen ? 'translate-x-0 w-60' : '-translate-x-full md:translate-x-0',
      ]"
    >
      <div
        class="h-16 flex items-center justify-between px-5 border-b border-slate-700 shrink-0"
        :class="{ 'justify-center px-0 flex-col': isCollapsed && !isMobileOpen }"
      >
        <div class="flex items-center gap-3">
          <div class="w-8 h-8 rounded-md bg-cyan-600 flex items-center justify-center text-white font-bold text-sm shrink-0">D</div>
          <h2 v-if="!isCollapsed || isMobileOpen" class="text-lg font-bold whitespace-nowrap text-white m-0">DigitAppel</h2>
        </div>

        <button
          class="bg-transparent border-none text-slate-400 cursor-pointer p-1.5 rounded-md items-center justify-center transition-colors hover:bg-slate-700 hover:text-white hidden md:flex"
          :class="{ 'mt-2 w-full': isCollapsed }"
          @click="toggleCollapse"
          :title="isCollapsed ? 'Deplier' : 'Plier'"
        >
          <svg v-if="isCollapsed" class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
          </svg>
          <svg v-else class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
          </svg>
        </button>
      </div>

      <nav class="p-3 pt-4 grow">
        <p v-if="!isCollapsed || isMobileOpen" class="text-[10px] uppercase tracking-widest text-slate-500 font-semibold mb-3 px-3">Navigation</p>
        <ul class="flex flex-col gap-1 list-none p-0 m-0">
          <li v-for="link in navLinks" :key="link.name">
            <router-link
              :to="link.path"
              class="flex items-center gap-3 px-3 py-2.5 no-underline rounded-md transition-all duration-200 text-slate-400 hover:bg-slate-700 hover:text-white"
              active-class="!bg-cyan-600 !text-white"
              :class="{ 'justify-center px-2': isCollapsed && !isMobileOpen }"
              @click="isMobileOpen = false"
            >
              <svg class="w-5 h-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" :d="link.icon" />
              </svg>
              <span v-if="!isCollapsed || isMobileOpen" class="font-medium text-sm">{{ link.name }}</span>
            </router-link>
          </li>
        </ul>
      </nav>

      <div class="p-3 border-t border-slate-700 shrink-0">
        <div class="flex items-center gap-3 px-3 py-2" :class="{ 'justify-center': isCollapsed && !isMobileOpen }">
          <div class="w-8 h-8 rounded-full bg-slate-600 flex items-center justify-center text-white font-bold text-xs shrink-0">A</div>
          <div v-if="!isCollapsed || isMobileOpen" class="flex flex-col">
            <span class="text-sm font-medium text-white">Admin</span>
            <span class="text-xs text-slate-500">Administrateur</span>
          </div>
        </div>
      </div>
    </aside>
  </div>
</template>
