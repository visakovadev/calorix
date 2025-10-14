<script setup>
import { cn } from '@/lib/utils'
import { reactiveOmit } from '@vueuse/core'
import { Separator } from 'reka-ui'

const props = defineProps({
  orientation: {
    type: String,
    default: 'horizontal',
    validator: (value) => ['horizontal', 'vertical'].includes(value)
  },
  decorative: {
    type: Boolean,
    default: true
  },
  class: {
    type: String,
    default: undefined
  }
})

const delegatedProps = reactiveOmit(props, 'class')
</script>

<template>
  <Separator
    data-slot="separator-root"
    v-bind="delegatedProps"
    :class="
      cn(
        `bg-border shrink-0 data-[orientation=horizontal]:h-px data-[orientation=horizontal]:w-full data-[orientation=vertical]:h-full data-[orientation=vertical]:w-px`,
        props.class,
      )
    "
  />
</template>


