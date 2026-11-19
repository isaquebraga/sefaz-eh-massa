import axios from "axios";
import { getToken, clearSession } from "../src/auth.js";
import router from "../src/router/index.js";

// URL do backend: defina VITE_API_URL para sobrescrever (com ou sem o sufixo /api).
// Sem ela, o build de produção usa o backend do Render e o modo dev usa o backend local.
const apiUrl =
    import.meta.env.VITE_API_URL ||
    (import.meta.env.PROD
        ? "https://sefaz-eh-massa.onrender.com"
        : "http://127.0.0.1:8000");

const semBarra = apiUrl.replace(/\/+$/, "");
const baseURL = (semBarra.endsWith("/api") ? semBarra : `${semBarra}/api`) + "/";

const axiosInstance = axios.create({
    baseURL,
    headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
        // Filtro de origem, não é segurança: este valor fica visível no bundle.
        "X-Frontend-Token": import.meta.env.VITE_FRONTEND_TOKEN || "vue-access-123",
    },
});

axiosInstance.interceptors.request.use((config) => {
    const token = getToken();
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
});

axiosInstance.interceptors.response.use(
    (response) => response,
    (error) => {
        // Token expirado ou revogado: encerra a sessão local e volta ao login.
        const isLogin = error.config?.url?.replace(/^\//, "") === "login";
        if (error.response?.status === 401 && !isLogin) {
            clearSession();
            router.push("/login");
        }
        return Promise.reject(error);
    }
);

export default axiosInstance;
