<script setup>
import { cn } from '@/lib/utils'
import { Primitive } from 'reka-ui'
import { buttonVariants } from '.'

const props = defineProps({
  as: {
    type: String,
    default: 'button'
  },
  asChild: {
    type: Boolean,
    default: false
  },
  variant: {
    type: String,
    default: undefined
  },
  size: {
    type: String,
    default: undefined
  },
  class: {
    type: String,
    default: undefined
  }
})
</script>

<template>
  <Primitive
    data-slot="button"
    :as="props.as"
    :as-child="props.asChild"
    :class="cn(buttonVariants({ variant: props.variant, size: props.size }), props.class)"
  >
    <slot />
  </Primitive>
</template>


