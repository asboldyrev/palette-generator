<template>
    <div v-show="store.hasAlerts()" class="toast-container">
        <div class="notification is-light mx-4 mb-4" :class="[`is-${alert.type}`]" v-for="(alert, index) in store.getAlerts()" :key="index" @mouseenter="store.pauseAlertTimer(index)" @mouseleave="store.resumeAlertTimer(index)">
            <button class="delete" @click="store.removeAlert(index)"></button>
            <div class="mr-5">{{ alert.message }}</div>
            <div class="progress-bar" :style="{ width: `${alert.progress}%` }"></div>
        </div>
    </div>
</template>

<script setup>
    import { useAlertsStore } from '@app/stores/alerts'

    const store = useAlertsStore()
</script>

<style scoped>
    .toast-container {
        position: fixed;
        bottom: 0;
        right: 0;
        z-index: 9999;
        max-width: 100vw;
    }

    .notification {
        max-width: 500px;
        position: relative;
    }

    .progress-bar {
        position: absolute;
        bottom: 0;
        left: 0;
        height: 4px;
        background-color: rgba(0, 0, 0, 0.1);
        transition: width 0.1s linear;
    }
</style>
