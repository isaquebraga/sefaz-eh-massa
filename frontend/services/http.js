import axios from "axios";
import { getToken, clearSession } from "../src/auth.js";
import router from "../src/router/index.js";
import { iniciarRequisicao, finalizarRequisicao } from "../src/composables/useServerStatus.js";

const apiUrl =
    import.meta.env.VITE_API_URL ||
    (import.meta.env.PROD
        ? "https://sefaz-eh-massa.onrender.com"
        : "http://127.0.0.1:8000");

const semBarra = apiUrl.replace(/\/+$/, "");

export const apiOrigin = semBarra.replace(/\/api$/, "");

const baseURL = `${apiOrigin}/api/`;

const STATUS_SERVIDOR_INICIANDO = [502, 503, 504];
const MAX_TENTATIVAS = 4;

const axiosInstance = axios.create({
    baseURL,
    timeout: 90000,
    headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
        "X-Frontend-Token": import.meta.env.VITE_FRONTEND_TOKEN || "vue-access-123",
    },
});

const esperar = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

const podeTentarDeNovo = (error) => {
    const config = error.config;
    if (!config || (config.__tentativas || 0) >= MAX_TENTATIVAS - 1) return false;

    if (error.response) {
        return STATUS_SERVIDOR_INICIANDO.includes(error.response.status);
    }

    return (config.method || "get").toLowerCase() === "get";
};

axiosInstance.interceptors.request.use((config) => {
    if (config.__requisicaoId === undefined) {
        config.__requisicaoId = iniciarRequisicao();
    }

    const token = getToken();
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    } else {
        delete config.headers.Authorization;
    }
    return config;
});

axiosInstance.interceptors.response.use(
    (response) => {
        finalizarRequisicao(response.config.__requisicaoId);
        return response;
    },
    async (error) => {
        const config = error.config;

        if (podeTentarDeNovo(error)) {
            config.__tentativas = (config.__tentativas || 0) + 1;
            await esperar(1500 * config.__tentativas);
            return axiosInstance(config);
        }

        finalizarRequisicao(config?.__requisicaoId);

        const rota = config?.url?.replace(/^\//, "") || "";
        const isLogin = rota.startsWith("login");
        if (error.response?.status === 401 && !isLogin) {
            clearSession();
            router.push("/login");
        }

        return Promise.reject(error);
    }
);

export function acordarServidor() {
    fetch(`${apiOrigin}/up`, { mode: "no-cors", cache: "no-store" }).catch(() => {});
}

export default axiosInstance;
