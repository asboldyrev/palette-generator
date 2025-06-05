<template>
    <div class="columns is-multiline is-mobile mt-5">
        <div v-for="palette in palettes" :key="palette.id" class="column is-6-mobile is-4-tablet is-3-desktop is-2-widescreen is-2-fullhd">
            <router-link :to="{ name: 'palette', params: { uuid: palette.uuid } }" class="card" style="overflow: hidden;">
                <div v-for="variant in palette.variants" :key="variant.version" class="table-container mb-0">
                    <table class="table is-fullwidth is-borderless is-narrow mb-0">
                        <tbody>
                            <tr :class="{ 'has-border-top': !variant.is_first }">
                                <td v-for="color in variant.palette_data" :key="color" class="py-4" :style="{ backgroundColor: `#${color}` }"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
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

    const route = useRoute()
    const palettes = ref([])
    const meta = ref({
        current_page: 1,
        last_page: 1,
    })

    // Функция для загрузки данных с пагинацией
    async function loadPalettes() {
        try {
            const response = await getPalettes({ page: meta.value.current_page })
            palettes.value = response.data
            meta.value = response.meta
        } catch (error) {
            console.error('Ошибка при загрузке палитр:', error)
        }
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
