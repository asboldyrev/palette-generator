<template>
    <Navbar />

    <Navbar ref="navbarRef" />

    <div class="container px-3 py-4" @click="handleClick">
        <router-view />
    </div>
    <Alert />
</template>

<script setup>
    import { ref } from 'vue'
    import Alert from '@app/components/Alert.vue'
    import Navbar from '@app/components/Navbar.vue'

    const navbarRef = ref(null)

    function handleClick() {
        navbarRef.value?.closeMenu()
    }

</script>

<style scoped>
    .container {
        width: 100% !important;
        min-height: calc(100vh - var(--bulma-navbar-height));
    }
</style>
