import { ref } from 'vue'
import { defineStore } from 'pinia'

export const useAlertsStore = defineStore('alerts', () => {
    const alerts = ref([])

    function addAlert(type, message, timeout = 5000) {
        const alert = {
            type,
            message,
            timeout,
            progress: 100, // Начальное значение прогресс-бара (100%)
            timer: null, // Таймер для автоматического скрытия
            interval: null, // Интервал для обновления прогресс-бара
            remainingTime: timeout, // Оставшееся время
            isPaused: false, // Флаг, указывающий, остановлен ли таймер
        }

        const length = alerts.value.push(alert)

        // Запуск таймера и обновления прогресса
        const index = length - 1
        startAlertTimer(index)
    }

    function removeAlert(index) {
        const alert = alerts.value[index]
        if (!alert) return

        // Очистка таймера и интервала
        clearTimeout(alert.timer)
        clearInterval(alert.interval)

        // Удаление из массива
        alerts.value.splice(index, 1)
    }

    function startAlertTimer(index) {
        const alert = alerts.value?.[index]

        if (!alert) return

        // Запускаем таймер автоскрытия
        alert.timer = setTimeout(() => {
            if (index !== -1) removeAlert(index)
        }, alert.remainingTime)

        // Обновляем прогресс в реальном времени
        alert.interval = setInterval(() => {
            if (alert.isPaused) return // Если таймер на паузе, не обновляем прогресс

            alert.remainingTime -= 100 // Обновляем оставшееся время

            if (alert.remainingTime <= 0) {
                clearInterval(alert.interval)
                removeAlert(index)
            }

            alert.progress = Math.max(0, (alert.remainingTime / alert.timeout) * 100)

        }, 100) // Обновление каждые 100 мс
    }

    function pauseAlertTimer(index) {
        const alert = alerts.value[index]
        if (!alert || alert.isPaused) return

        // Останавливаем таймер
        clearTimeout(alert.timer)
        clearInterval(alert.interval)

        alert.isPaused = true
    }

    function resumeAlertTimer(index) {
        const alert = alerts.value[index]
        if (!alert || !alert.isPaused) return

        // Сбрасываем паузу и перезапускаем таймер
        alert.isPaused = false
        startAlertTimer(index)
    }

    function forgetAlerts() {
        alerts.value.forEach(alert => {
            clearTimeout(alert.timer)
            clearInterval(alert.interval)
        })
        alerts.value = []
    }

    function hasAlerts(type) {
        if (!type) {
            return alerts.value.length > 0
        }

        return alerts.value.some(alert => alert.type === type)
    }

    function getAlerts() {
        return alerts.value
    }

    return { addAlert, removeAlert, pauseAlertTimer, resumeAlertTimer, forgetAlerts, hasAlerts, getAlerts }
})
