<script setup>
import { cn } from '@/lib/utils'
import { DialogTitle } from 'reka-ui'
import { computed } from 'vue'

const props = defineProps({
  class: {
    type: String,
    default: undefined
  }
})

const delegatedProps = computed(() => {
  const { class: _, ...delegated } = props
  return delegated
})
</script>

<template>
  <DialogTitle
    v-bind="delegatedProps"
    :class="cn('text-lg font-semibold leading-none tracking-tight', props.class)"
  >
    <slot />
  </DialogTitle>
</template>


