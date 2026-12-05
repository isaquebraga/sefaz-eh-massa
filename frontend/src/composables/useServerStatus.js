import { reactive, computed } from 'vue'

const LIMITE_LENTO_MS = 3000

const lentas = reactive(new Set())
const timers = new Map()
let proximoId = 0

export const servidorAcordando = computed(() => lentas.size > 0)

export function iniciarRequisicao() {
    const id = ++proximoId
    timers.set(id, setTimeout(() => lentas.add(id), LIMITE_LENTO_MS))
    return id
}

export function finalizarRequisicao(id) {
    if (id === undefined) return
    clearTimeout(timers.get(id))
    timers.delete(id)
    lentas.delete(id)
}
