<script setup>
import { cn } from '@/lib/utils'

const props = defineProps({
  class: {
    type: String,
    default: undefined
  }
})
</script>

<template>
  <div
    data-slot="card"
    :class="cn('bg-card text-card-foreground rounded-xl border shadow', props.class)"
  >
    <slot />
  </div>
</template>