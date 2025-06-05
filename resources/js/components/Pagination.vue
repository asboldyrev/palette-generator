<template>
    <nav v-if="meta.last_page > 1" class="pagination is-centered mt-6" role="navigation" aria-label="pagination">
        <router-link :to="{ name: routeName, query: { ...baseQuery, page: meta.current_page - 1 > 1 ? meta.current_page - 1 : 1 } }" class="pagination-previous" :class="{ 'is-disabled': meta.current_page === 1 }">«</router-link>
        <router-link :to="{ name: routeName, query: { ...baseQuery, page: meta.current_page + 1 <= meta.last_page ? meta.current_page + 1 : meta.last_page } }" class="pagination-next" :class="{ 'is-disabled': meta.current_page === meta.last_page }">»</router-link>

        <ul class="pagination-list">
            <li>
                <router-link class="pagination-link" :class="{ 'is-current': meta.current_page === 1 }" :to="{ name: routeName, query: { ...baseQuery, page: 1 } }">
                    1
                </router-link>
            </li>

            <li v-if="startPage > 2">
                <span class="pagination-ellipsis">&hellip;</span>
            </li>

            <li v-for="page in middlePages" :key="page">
                <router-link class="pagination-link" :class="{ 'is-current': meta.current_page === page }" :to="{ name: routeName, query: { ...baseQuery, page } }">
                    {{ page }}
                </router-link>
            </li>

            <li v-if="endPage < meta.last_page - 1">
                <span class="pagination-ellipsis">&hellip;</span>
            </li>

            <li>
                <router-link class="pagination-link" :class="{ 'is-current': meta.current_page === meta.last_page }" :to="{ name: routeName, query: { ...baseQuery, page: meta.last_page } }">
                    {{ meta.last_page }}
                </router-link>
            </li>
        </ul>
    </nav>
</template>

<script setup>
    import { computed } from 'vue'

    const props = defineProps({
        meta: {
            type: Object,
            required: true
        },
        routeName: {
            type: String,
            required: true
        },
        baseQuery: {
            type: Object,
            default: () => ({})
        }
    })

    // Количество страниц для отображения вокруг текущей
    const PAGINATION_RANGE = 2

    // Вычисляем диапазон страниц для отображения
    const startPage = computed(() => {
        return Math.max(2, props.meta.current_page - PAGINATION_RANGE)
    })

    const endPage = computed(() => {
        return Math.min(props.meta.last_page - 1, props.meta.current_page + PAGINATION_RANGE)
    })

    // Формируем массив средних страниц
    const middlePages = computed(() => {
        const pages = []
        for (let i = startPage.value; i <= endPage.value; i++) {
            pages.push(i)
        }
        return pages
    })
</script>

<style scoped></style>
