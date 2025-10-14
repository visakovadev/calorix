<script setup>
import { TooltipRoot, useForwardPropsEmits } from 'reka-ui'

const props = defineProps({
  defaultOpen: {
    type: Boolean,
    default: false
  },
  open: {
    type: Boolean,
    default: undefined
  },
  delayDuration: {
    type: Number,
    default: 700
  },
  disableHoverableContent: {
    type: Boolean,
    default: false
  }
})

const emits = defineEmits(['update:open'])

const forwarded = useForwardPropsEmits(props, emits)
</script>

<template>
  <TooltipRoot
    data-slot="tooltip"
    v-bind="forwarded"
  >
    <slot />
  </TooltipRoot>
</template>


