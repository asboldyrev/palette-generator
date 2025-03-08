<template>
    <Navbar />

    <Navbar ref="navbarRef" />

    <div class="container px-3 py-4" @click="handleClick">
        <router-view />
    </div>
</template>

<script setup>
    import { ref } from 'vue'
    import Navbar from './components/Navbar.vue'

    const navbarRef = ref(null)

    function handleClick() {
        navbarRef.value?.closeMenu()
    }

</script>

<style scoped>
    .container {
        height: calc(100vh - var(--bulma-navbar-height));
    }
</style>
