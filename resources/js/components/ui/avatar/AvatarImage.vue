<script setup>
import { AvatarImage } from 'reka-ui'

const props = defineProps({
  src: {
    type: String,
    default: undefined
  },
  alt: {
    type: String,
    default: undefined
  },
  asChild: {
    type: Boolean,
    default: false
  }
})
</script>

<template>
  <AvatarImage
    data-slot="avatar-image"
    v-bind="props"
    class="aspect-square size-full"
  >
    <slot />
  </AvatarImage>
</template>


