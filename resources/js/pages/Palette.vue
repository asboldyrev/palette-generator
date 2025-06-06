<template>
    <div>
        <h1 class="is-size-1 mb-5">Палитра</h1>
        <PaletteTable :colors="palette?.colors" />
    </div>

    <div class="mt-4 columns is-1">
        <figure class="image column is-one-third">
            <img :src="palette?.image?.default_image?.url" width="100" alt="">
            <figcaption class="figure-caption">Исходное изображение</figcaption>
        </figure>

        <figure class="image column is-one-third">
            <img :src="palette?.image?.cleaned_image?.url" width="100" alt="">
            <figcaption class="figure-caption">Очищенное изображение</figcaption>
        </figure>

        <div class="column"></div>
    </div>

    <h3 class="is-size-3 mb-5">Палитры из этого изображения</h3>

    <div class="is-flex is-justify-content-flex-start">
        <template v-for="otherPalette in palette?.image?.palettes" :key="otherPalette.id">
            <router-link :to="{ name: 'palette', params: { palette: otherPalette.id } }">
                <PaletteTable style="width: 200px;" :colors="otherPalette?.colors" v-if="otherPalette.id !== palette?.id" class="mr-5" />
            </router-link>
        </template>
    </div>
</template>

<script setup>
    import PaletteTable from '@app/components/PaletteTable.vue'

    import { onMounted, ref, watch } from 'vue'
    import { useRoute } from 'vue-router'
    import { getPalette } from '@app/api/palettes'

    const route = useRoute()
    const palette = ref(null)
    const paletteId = ref(route.params.palette)

    async function loadPalette() {
        await getPalette(paletteId.value).then(response => {
            palette.value = response.data
        })
    }

    onMounted(() => {
        loadPalette()
    })

    watch(route, (to) => {
        paletteId.value = to.params.palette
        loadPalette()
    })

</script>

<style scoped>
    .image {
        width: 200px;
    }
</style>
