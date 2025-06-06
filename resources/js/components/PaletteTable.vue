<template>
    <div>
        <div class="fixed-grid">
            <div class="grid is-gapless">
                <div v-for="color in colors" :key="color.id" class="cell">
                    <div :style="{ backgroundColor: `#${color.hex}` }" class="color-box"></div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
    const props = defineProps({
        colors: {
            type: Object,
        },
    });
</script>

<style scoped>
    .color-box {
        width: 100px;
        height: 100px;
    }

    .grid,
    .fixed-grid {
        max-width: fit-content;
    }
</style>