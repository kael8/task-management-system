import { createApp } from "vue";
import { createPinia } from "pinia";
import api from "../utils/api";
import router from "./router";
import App from "./App.vue";
import "./style.css";

const token = localStorage.getItem("token");
if (token) {
  api.defaults.headers.Authorization = `Bearer ${token}`;
}

const app = createApp(App);
app.use(createPinia());
app.use(router);
app.mount("#app");
