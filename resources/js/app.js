import "./bootstrap";
import { createApp } from "vue";
import PrimeVue from "primevue/config";
import "primeicons/primeicons.css";
import Noir from "../presets/noir"; // Corrigir a caixa do nome do arquivo para 'noir.js'
import App from "./App.vue";
import router from "./router";
import axios from "axios";

// Configurar o token do axios se existir no localStorage
const token = localStorage.getItem("token");
if (token) {
    axios.defaults.headers.common["Authorization"] = `Bearer ${token}`;
}

// Interceptor para capturar erros 401 (não autorizado)
axios.interceptors.response.use(
    (response) => response,
    (error) => {
        if (error.response?.status === 401) {
            // Limpar token e redirecionar para login
            localStorage.removeItem("token");
            localStorage.removeItem("user");
            delete axios.defaults.headers.common["Authorization"];
            router.push("/");
        }
        return Promise.reject(error);
    }
);

const app = createApp(App);
app.use(router);
app.use(PrimeVue, {
    theme: {
        preset: Noir,
        options: {
            darkModeSelector: false, // Desabilita a detecção automática do modo dark
            cssLayer: false,
        },
    },
});

// Forçar modo claro no documento (ignora preferência dark/light do sistema)
document.documentElement.setAttribute("data-color-scheme", "light");
document.documentElement.classList.add("light-mode-only");
document.body.setAttribute("data-color-scheme", "light");

app.mount("#app");
