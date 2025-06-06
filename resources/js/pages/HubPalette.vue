<template>
    <ColorSelect @color-selected="handleColorSelected" />

    <div class="columns is-multiline is-mobile mt-5">
        <div v-for="palette in palettes" :key="palette.id" class="column is-6-mobile is-4-tablet is-3-desktop is-2-widescreen is-2-fullhd">
            <router-link :to="{ name: 'palette', params: { palette: palette.id } }" class="card" style="overflow: hidden;">
                <PaletteTable :colors="palette?.colors" />
            </router-link>
        </div>
    </div>

    <Pagination :meta="meta" route-name="index" />
</template>

<script setup>
    import { onMounted, ref, watch } from 'vue'
    import { useRoute } from 'vue-router'
    import { getPalettes } from '@app/api/palettes'
    import Pagination from '@app/components/Pagination.vue'
    import PaletteTable from '@app/components/PaletteTable.vue'
    import ColorSelect from '@app/components/ColorSelect.vue'
    const route = useRoute()
    const palettes = ref([])
    const meta = ref({
        current_page: 1,
        last_page: 1,
    })
    const filter = ref({
        hue: {
            min: null,
            max: null,
        },
    })

    // Функция для загрузки данных с пагинацией
    async function loadPalettes() {
        try {
            const response = await getPalettes({ page: meta.value.current_page, hue: filter.value.hue })
            palettes.value = response.data
            meta.value = response.meta
        } catch (error) {
            console.error('Ошибка при загрузке палитр:', error)
        }
    }

    function handleColorSelected(color) {
        if (color) {
            filter.value.hue.min = color.min
            filter.value.hue.max = color.max
        } else {
            filter.value.hue.min = null
            filter.value.hue.max = null
        }
        loadPalettes()
    }

    // Следим за изменением query параметра page
    watch(
        () => route.query.page,
        (newPage) => {
            meta.value.current_page = parseInt(newPage) || 1
            loadPalettes()
            window.scrollTo({ top: 0, behavior: 'smooth' })
        },
        { immediate: true }
    )

    onMounted(() => {
        meta.value.current_page = parseInt(route.query.page) || 1
        loadPalettes()
    })
</script>

<style scoped>
    .table.is-borderless td {
        border: none;
    }

    .has-border-top {
        border-top: 1px solid #dbdbdb;
    }

    .table-container {
        padding: 0;
    }

    .table {
        margin-bottom: 0 !important;
    }
</style>
