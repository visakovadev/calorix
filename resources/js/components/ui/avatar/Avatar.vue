<script setup>
import { cn } from '@/lib/utils'

const props = defineProps({
    class: {
        type: String,
        default: undefined
    },
    src: {
        type: String,
        default: ''
    },
    alt: {
        type: String,
        default: 'avatar'
    }
})
</script>

<template>
  <span
      data-slot="avatar"
      :class="cn('relative flex size-8 shrink-0 overflow-hidden rounded-full', props.class)"
  >
    <img
        v-if="props.src"
        :src="props.src"
        :alt="props.alt"
        class="w-full h-full object-cover"
    >
    <slot v-else />
  </span>
</template>
