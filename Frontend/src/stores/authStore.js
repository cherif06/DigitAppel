import { defineStore } from "pinia";
import axios from "axios";
import apiClient from "@/router/request";

export const useAuthStore = defineStore("auth", {
  state: () => ({
    user: JSON.parse(localStorage.getItem("user")) || null,
    token: localStorage.getItem("token") || null,
  }),

  getters: {
    isLoggedIn: (state) => !!state.token,
    isAdmin: (state) => state.user?.role === "admin",
  },

  actions: {
    async prepareCsrf() {
      await axios.get("/sanctum/csrf-cookie", { withCredentials: true });
    },

    async login(credentials) {
      try {
        await this.prepareCsrf();
        const response = await apiClient.post("/login", credentials);
        this.user = response.data.user;
        this.token = response.data.token;
        localStorage.setItem("user", JSON.stringify(this.user));
        localStorage.setItem("token", this.token);
        return response;
      } catch (error) {
        console.error("Login error:", error);
        throw error;
      }
    },

    async logout() {
      try {
        await apiClient.post("/logout");
      } catch (error) {
        console.error("Logout error:", error);
      } finally {
        this.user = null;
        this.token = null;
        localStorage.removeItem("user");
        localStorage.removeItem("token");
      }
    },

    async register(userData) {
      try {
        await this.prepareCsrf();
        const response = await apiClient.post("/register", userData);
        return response;
      } catch (error) {
        console.error("Register error:", error);
        throw error;
      }
    },
  },
});
