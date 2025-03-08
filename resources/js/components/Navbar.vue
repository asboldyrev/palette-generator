<template>
    <nav class="navbar has-shadow is-fixed-top is-light" role="navigation" aria-label="main navigation" @click="closeMenu">
        <div class="navbar-brand">
            <a class="navbar-item" href="/">
                <img src="/logo.svg" alt="Logo" width="28" height="28">
                <span class="is-size-6 is-hidden-desktop">Генератор палитры</span>
            </a>

            <a role="button" class="navbar-burger" :class="{ 'is-active': isMenuOpen }" aria-label="menu" aria-expanded="false" @click.stop="toggleMenu">
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
            </a>
        </div>

        <div class="navbar-menu" :class="{ 'is-active': isMenuOpen }">
            <div class="navbar-start">
                <router-link :to="{ name: 'index' }" class="navbar-item is-tab" exactActiveClass="is-active">Каталог</router-link>
                <router-link :to="{ name: 'create' }" class="navbar-item is-tab" exactActiveClass="is-active">Создать палитру</router-link>
                <router-link :to="{ name: 'help' }" class="navbar-item is-tab" exactActiveClass="is-active">Справка</router-link>
            </div>

            <div class="navbar-end">
                <div class="navbar-item">
                    <div class="buttons">
                        <a target="_blank" class="button is-link is-outlined" href="https://pay.cloudtips.ru/p/2b45db8d" @click="">Поддержать автора</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</template>

<script setup>
    import { ref } from 'vue'
    const isMenuOpen = ref(false)

    defineExpose({
        closeMenu
    })

    function toggleMenu() {
        isMenuOpen.value = !isMenuOpen.value
    }

    function closeMenu() {
        isMenuOpen.value = false
    }

    function donateAction() {
        if (process.env.NODE_ENV === 'production' && document?.ym) {
            document?.ym(document?.ymCounter, 'reachGoal', 'donate')
        }
    }
</script>

<style scoped></style>
