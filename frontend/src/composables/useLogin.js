import { ref } from 'vue'
import { useRouter } from 'vue-router'
import axiosInstance from '../../services/http.js'
import { setSession } from '../auth.js'
import { getErrorMessage } from '../utils/errors.js'

export function useLogin() {
    const router = useRouter()
    const enviando = ref(false)
    const errorMessage = ref('')

    const executar = async (requisicao) => {
        if (enviando.value) return
        enviando.value = true
        errorMessage.value = ''

        try {
            const res = await requisicao()
            setSession(res.data.token, res.data.usuario)
            router.push('/admin')
        } catch (err) {
            console.error(err)
            errorMessage.value = err.response?.status === 422
                ? 'Usuário ou senha inválidos.'
                : err.response?.status === 429
                    ? 'Muitas tentativas. Aguarde um minuto e tente novamente.'
                    : getErrorMessage(err, 'Não foi possível fazer login. Tente novamente.')
        } finally {
            enviando.value = false
        }
    }

    const entrar = (usuario, senha) =>
        executar(() => axiosInstance.post('login', { usuario, senha }))

    const entrarComoVisitante = () =>
        executar(() => axiosInstance.post('login/visitante'))

    return { enviando, errorMessage, entrar, entrarComoVisitante }
}
