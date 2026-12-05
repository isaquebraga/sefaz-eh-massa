<script setup>
import { isDemo } from '../auth.js';
</script>

<template>
    <div v-if="isDemo" class="demo-banner" role="note">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10"></circle>
            <path d="M12 16v-4"></path>
            <path d="M12 8h.01"></path>
        </svg>
        <span>
            <b>Modo visitante:</b> você está em uma cópia de demonstração. Pode criar, editar e excluir à vontade:
            as alterações são vistas só por você e descartadas ao sair ou em até 8 horas.
        </span>
    </div>
</template>

<style scoped>
.demo-banner {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 10px 20px;

    background-color: #FEF9C3;
    border-bottom: 1px solid #FDE68A;
    color: #854D0E;
    font-size: 12px;
    line-height: 1.5;
    text-align: center;
}

.demo-banner svg {
    flex-shrink: 0;
}
</style>
