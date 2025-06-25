<template>
    <div>Выберите цвет</div>
    <div class="color-select">
        <div
            class="color-select__item mr-2"
            :class="{ 'is-active': color?.hex === _color.hex }"
            v-for="_color in colors"
            :key="_color.hex"
            :style="{ backgroundColor: _color.hex, color: _color.textColor }"
            @click="handleColorSelected(_color)"
            :title="_color.name"
        >{{ _color.name }}</div>
    </div>
</template>

<script setup>
    import { ref } from 'vue'

    const emit = defineEmits(['color-selected'])

    const color = ref(null)

    const colors = ref([
        { "min": 0, "max": 30, "hex": "#FF3333", "name": "Красный", "textColor": "#000000" },
        { "min": 30, "max": 60, "hex": "#FF9933", "name": "Оранжевый", "textColor": "#000000" },
        { "min": 60, "max": 90, "hex": "#FFEB33", "name": "Жёлтый", "textColor": "#000000" },
        { "min": 90, "max": 120, "hex": "#99FF33", "name": "Жёлто-зелёный", "textColor": "#000000" },
        { "min": 120, "max": 150, "hex": "#33FF33", "name": "Зелёный", "textColor": "#000000" },
        { "min": 150, "max": 180, "hex": "#33FF99", "name": "Бирюзовый", "textColor": "#000000" },
        { "min": 180, "max": 210, "hex": "#33FFFF", "name": "Голубой", "textColor": "#000000" },
        { "min": 210, "max": 240, "hex": "#3399FF", "name": "Синий", "textColor": "#FFFFFF" },
        { "min": 240, "max": 270, "hex": "#3333FF", "name": "Сине-фиолетовый", "textColor": "#FFFFFF" },
        { "min": 270, "max": 300, "hex": "#9933FF", "name": "Фиолетовый", "textColor": "#FFFFFF" },
        { "min": 300, "max": 330, "hex": "#FF33FF", "name": "Пурпурный", "textColor": "#000000" },
        { "min": 330, "max": 360, "hex": "#FF3399", "name": "Малиновый", "textColor": "#000000" }
    ])

    const handleColorSelected = (selectedColor) => {
        if (color.value?.hex === selectedColor.hex) {
            color.value = null
        } else {
            color.value = selectedColor
        }

        emit('color-selected', color.value)
    }

</script>

<style scoped lang="scss">
    .color-select {
        display: flex;
        flex-direction: row;
        flex-wrap: wrap;
    }

    .color-select__item {
        height: 32px;
        border-radius: 18px;
        display: inline-block;
        cursor: pointer;
        padding: 4px 8px;

        &.is-active {
            outline: 2px solid #000000;
        }
    }
</style>
