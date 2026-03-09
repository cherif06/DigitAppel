<script setup>
import { useRouter } from "vue-router";
import { onMounted } from "vue";

const router = useRouter();
const navigateToLogin = () => { router.push("/admin/feuille-presences"); };

const features = [
  { title: "Gestion Simplifiee", description: "Gerez facilement les emplois du temps, les salles et les classes depuis une interface intuitive.", icon: "M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" },
  { title: "Appel Numerique", description: "Finies les feuilles volantes. Faites l'appel directement depuis votre telephone ou tablette.", icon: "M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" },
  { title: "Suivi en Temps Reel", description: "Visualisez les taux de presence, les statistiques et generez des rapports detailles.", icon: "M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" }
];

onMounted(() => { document.body.classList.add('loaded'); });
</script>

<template>
  <div class="min-h-screen bg-gray-200 text-slate-700 flex flex-col font-sans">

    <header class="sticky top-0 z-50 backdrop-blur-md bg-white/90 border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-md bg-cyan-600 flex items-center justify-center text-white font-bold text-lg">D</div>
            <span class="text-xl font-bold tracking-tight text-slate-800">DigitAppel</span>
          </div>
          <button @click="navigateToLogin" class="px-5 py-2 rounded-md bg-cyan-600 text-white text-sm font-semibold hover:bg-cyan-700 transition-colors">Acceder a l'espace</button>
        </div>
      </div>
    </header>

    <main class="grow">

      <section class="relative pt-20 pb-32 overflow-hidden">
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-cyan-500/5 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 -left-24 w-72 h-72 bg-slate-500/5 rounded-full blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
          <div class="inline-flex items-center rounded-md px-3 py-1 text-sm font-medium text-cyan-700 bg-cyan-50 mb-8 border border-cyan-100">
            <span class="flex h-2 w-2 rounded-full bg-cyan-600 mr-2 animate-pulse"></span>
            Version 1.0 disponible
          </div>

          <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight text-slate-800 mb-6 leading-tight animate-fade-in-up delay-100">
            La gestion de presence <br/>
            <span class="text-cyan-600">reinventee.</span>
          </h1>

          <p class="mt-4 max-w-2xl mx-auto text-xl text-slate-500 mb-10 leading-relaxed animate-fade-in-up delay-200">
            DigitAppel modernise le suivi des etudiants. Une plateforme complete pour gerer les cours, les absences et les emplois du temps.
          </p>

          <div class="flex flex-col sm:flex-row justify-center gap-4 animate-fade-in-up delay-300">
            <button @click="navigateToLogin" class="px-8 py-4 rounded-md bg-cyan-600 text-white text-lg font-bold hover:bg-cyan-700 transition-colors">Commencer maintenant</button>
            <button class="px-8 py-4 rounded-md bg-white text-slate-800 border border-gray-200 text-lg font-semibold hover:bg-gray-50 transition-colors">En savoir plus</button>
          </div>

          <div class="mt-16 sm:mt-24 relative max-w-5xl mx-auto animate-fade-in-up delay-500">
            <div class="p-4 bg-white/50 backdrop-blur-xl rounded-md border border-gray-200 shadow-xl">
              <div class="rounded-md overflow-hidden bg-white border border-gray-200 aspect-video relative flex items-center justify-center">
                <div class="absolute inset-0 bg-gradient-to-br from-gray-50 to-gray-100 opacity-50"></div>
                <div class="text-center z-10 p-8">
                  <div class="inline-block p-4 rounded-md bg-cyan-50 mb-4">
                    <svg class="w-12 h-12 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                  </div>
                  <h3 class="text-2xl font-bold text-slate-800">Dashboard Intuitif</h3>
                  <p class="text-slate-400">Visualisation des donnees en temps reel</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-base font-semibold text-cyan-600 uppercase tracking-wide">Fonctionnalites</h2>
            <p class="mt-2 text-3xl font-extrabold text-slate-800 sm:text-4xl">Tout ce dont vous avez besoin pour gerer votre etablissement</p>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div v-for="(feature, index) in features" :key="index" class="group p-8 bg-gray-50 rounded-md border border-gray-200 hover:border-cyan-300 hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
              <div class="w-14 h-14 rounded-md bg-cyan-50 text-cyan-600 flex items-center justify-center mb-6 group-hover:bg-cyan-600 group-hover:text-white transition-colors duration-300">
                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="feature.icon"/></svg>
              </div>
              <h3 class="text-xl font-bold text-slate-800 mb-3">{{ feature.title }}</h3>
              <p class="text-slate-500 leading-relaxed">{{ feature.description }}</p>
            </div>
          </div>
        </div>
      </section>

      <section class="py-20 relative overflow-hidden bg-slate-800">
        <div class="max-w-4xl mx-auto px-4 text-center">
          <h2 class="text-3xl font-bold text-white mb-6">Pret a simplifier la gestion de presence ?</h2>
          <p class="text-slate-300 mb-10 text-lg max-w-2xl mx-auto">Rejoignez DigitAppel des aujourd'hui et transformez votre experience administrative.</p>
          <button @click="navigateToLogin" class="px-8 py-3 bg-cyan-600 text-white rounded-md font-bold text-lg hover:bg-cyan-700 transition-colors">Acceder a la plateforme</button>
        </div>
      </section>

    </main>

    <footer class="bg-white border-t border-gray-200 pt-12 pb-8">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-center">
          <div class="flex items-center gap-2 mb-4 md:mb-0">
            <div class="w-6 h-6 rounded-md bg-cyan-600 flex items-center justify-center text-white font-bold text-xs">D</div>
            <span class="text-lg font-bold text-slate-800">DigitAppel</span>
          </div>
          <p class="text-slate-400 text-sm">&copy; 2026 DigitAppel. Tous droits reserves.</p>
        </div>
      </div>
    </footer>
  </div>
</template>

<style scoped>
@keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
.animate-fade-in-up { opacity: 0; animation: fadeInUp 0.8s ease-out forwards; }
.delay-100 { animation-delay: 0.1s; }
.delay-200 { animation-delay: 0.2s; }
.delay-300 { animation-delay: 0.3s; }
.delay-500 { animation-delay: 0.5s; }
</style>
