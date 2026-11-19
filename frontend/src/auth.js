import { ref, computed } from 'vue'

// sessionStorage: a sessão sobrevive a recarregar a página (F5),
// mas é descartada ao fechar a aba.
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

// Dados do usuário logado ({ id, usuario, is_admin }). Usados só para a interface:
// as permissões são verificadas pelo backend.
export const usuarioLogado = ref(token.value ? lerUsuario() : null)

export const isAuthenticated = computed(() => !!token.value)
export const isAdmin = computed(() => !!usuarioLogado.value?.is_admin)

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
