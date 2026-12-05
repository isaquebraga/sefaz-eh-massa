<script setup>
import { servidorAcordando } from '../composables/useServerStatus.js';
</script>

<template>
    <transition name="slide">
        <div v-if="servidorAcordando" class="server-banner" role="status" aria-live="polite">
            <span class="spinner" aria-hidden="true"></span>
            <div>
                <span class="title">Acordando o servidor…</span>
                <span class="body">
                    O backend está hospedado em um plano gratuito e hiberna quando fica sem uso.
                    A primeira resposta pode levar até 1 minuto. Não precisa recarregar a página.
                </span>
            </div>
        </div>
    </transition>
</template>

<style scoped>
.server-banner {
    position: fixed;
    left: 50%;
    bottom: 24px;
    transform: translateX(-50%);
    z-index: 1000;

    display: flex;
    align-items: flex-start;
    gap: 12px;
    width: min(92vw, 460px);
    padding: 14px 16px;

    background-color: #FFFFFF;
    border: 1px solid #BFDBFE;
    border-left: 4px solid #0066CC;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
}

.server-banner div {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.title {
    font-size: 13px;
    font-weight: 600;
    color: #0066CC;
}

.body {
    font-size: 12px;
    line-height: 1.5;
    opacity: 0.75;
}

.spinner {
    flex-shrink: 0;
    width: 18px;
    height: 18px;
    margin-top: 2px;
    border: 2px solid #DBEAFE;
    border-top-color: #0066CC;
    border-radius: 50%;
    animation: girar 0.8s linear infinite;
}

@keyframes girar {
    to {
        transform: rotate(360deg);
    }
}

.slide-enter-active,
.slide-leave-active {
    transition: opacity 0.25s ease, transform 0.25s ease;
}

.slide-enter-from,
.slide-leave-to {
    opacity: 0;
    transform: translate(-50%, 12px);
}

@media (prefers-reduced-motion: reduce) {
    .spinner {
        animation-duration: 2s;
    }
}
</style>
