import { ref, computed } from 'vue'

const storage = window.sessionStorage

const TOKEN_KEY = 'token'
const USUARIO_KEY = 'usuario'

const lerUsuario = () => {
    try {
        return JSON.parse(storage.getItem(USUARIO_KEY)) || null
    } catch {
        return null
    }
}

const token = ref(storage.getItem(TOKEN_KEY))

export const usuarioLogado = ref(token.value ? lerUsuario() : null)

export const isAuthenticated = computed(() => !!token.value)

export const isDemo = computed(() => !!usuarioLogado.value?.is_demo)
export const isAdmin = computed(() => !!usuarioLogado.value?.is_admin || isDemo.value)

export const getToken = () => token.value

export function setSession(novoToken, usuario) {
    token.value = novoToken
    usuarioLogado.value = usuario
    storage.setItem(TOKEN_KEY, novoToken)
    storage.setItem(USUARIO_KEY, JSON.stringify(usuario))
}

export function clearSession() {
    token.value = null
    usuarioLogado.value = null
    storage.removeItem(TOKEN_KEY)
    storage.removeItem(USUARIO_KEY)
}
