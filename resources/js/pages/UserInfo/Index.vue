<script setup>
import Show from './Show.vue';

const props = defineProps({
    today: { type: String, default: '' },
    totalMl: { type: Number, default: 0 },
    totalsByType: { type: Object, default: () => ({}) },
    intakes: { type: Array, default: () => [] },
    typeLabels: { type: Object, default: () => ({}) }
});
</script>

<template>
    <Show v-bind="props" />
</template>
