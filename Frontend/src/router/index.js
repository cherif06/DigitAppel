import { createRouter, createWebHistory } from "vue-router";
// import { useAuthStore } from '@/stores/authStore'

import HomeView from "../views/HomeView.vue";
import FeuillePresenceForm from "@/views/FeuillePresenceView.vue";
import AdminLayout from "@/layouts/AdminLayout.vue";

import Classes from "@/views/admin/classes/Liste.vue";
import ClasseDetail from "@/views/admin/classes/Detail.vue";
import Cours from "@/views/admin/cours/index.vue";
import Professeurs from "@/views/admin/Professeurs/Liste.vue";
import FeuillesPresences from "@/views/admin/feuillePresences/Liste.vue";
import FeuillePresenceDetail from "@/views/admin/feuillePresences/Detail.vue";

import Salles from "@/views/admin/salles/Liste.vue";
import SalleDetail from "@/views/admin/salles/Detail.vue";

import Login from "@/views/auth/login.vue";
import Register from "@/views/auth/register.vue";

// ─── Navigation Guards ────────────────────────────────────────────────────────
function getAuthState() {
  return {
    token: localStorage.getItem("token"),
    user: JSON.parse(localStorage.getItem("user")),
  };
}

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: "/",
      name: "home",
      component: HomeView,
    },
    {
      path: "/feuille-presences/:token",
      name: "feuille-presence",
      component: FeuillePresenceForm,
    },
    {
      path: "/login",
      name: "login",
      component: Login,
    },
    {
      path: "/register",
      name: "register",
      component: Register,
    },
    {
      path: "/admin",
      component: AdminLayout,
      meta: { requiresAuth: true },
      children: [
        {
          path: "cours-a-venir",
          name: "cours-a-venir",
          component: Cours,
        },
        {
          path: "classes",
          name: "classes",
          component: Classes,
        },
        {
          path: "classes/:id",
          component: ClasseDetail,
        },
        {
          path: "professeurs",
          name: "professeurs",
          component: Professeurs,
        },
        {
          path: "feuille-presences",
          name: "feuille-presences",
          component: FeuillesPresences,
        },
        {
          path: "feuille-presences/:id",
          name: "admin-feuille-details",
          component: FeuillePresenceDetail,
        },
        {
          path: "salles",
          name: "salles",
          component: Salles,
        },
        {
          path: "salles/:id",
          component: SalleDetail,
        }
      ],
    },
  ],
});

router.beforeEach((to, from, next) => {
  const { token } = getAuthState();
  const guestOnly = ["login", "register"];

  if (to.meta.requiresAuth && !token) {
    return next({ name: "login" });
  }

  if (guestOnly.includes(to.name) && token) {
    return next({ path: "/admin/feuille-presences" });
  }

  next();
});

export default router;
