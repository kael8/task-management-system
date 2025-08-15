import { defineStore } from "pinia";
import axios from "axios";
import api from "../../utils/api";

async function getCsrfCookie() {
  await axios.get(import.meta.env.VITE_API_URL + "/sanctum/csrf-cookie");
}

export const useAuthStore = defineStore("auth", {
  state: () => ({
    user: localStorage.getItem("user")
      ? JSON.parse(localStorage.getItem("user"))
      : null,
    token: localStorage.getItem("token") || null,
  }),
  getters: {
    isAuthenticated: (state) => !!state.user,
  },
  actions: {
    // register
    async register(userData) {
      await getCsrfCookie();
      const res = await api.post("/register", userData);
      this.user = res.data.user;
      this.token = res.data.token;
      return res.data.data;
    },
    async login(credentials) {
      await getCsrfCookie();
      const res = await api.post("/login", credentials);
      this.user = res.data.user;
      this.token = res.data.token;
      api.defaults.headers.Authorization = `Bearer ${this.token}`;
      localStorage.setItem("token", this.token);
      localStorage.setItem("user", JSON.stringify(this.user));
      return res.data.user;
    },
    logout() {
      this.user = null;
      this.token = null;
      api.defaults.headers.Authorization = "";
      localStorage.removeItem("token");
    },
  },
});
