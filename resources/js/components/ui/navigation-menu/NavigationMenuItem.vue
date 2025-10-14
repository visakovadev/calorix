<script setup>
import { cn } from '@/lib/utils'
import { reactiveOmit } from '@vueuse/core'
import {
  NavigationMenuItem,
  useForwardProps,
} from 'reka-ui'

const props = defineProps({
  value: {
    type: String,
    default: undefined
  },
  class: {
    type: String,
    default: undefined
  }
})

const delegatedProps = reactiveOmit(props, 'class')
const forwardedProps = useForwardProps(delegatedProps)
</script>

<template>
  <NavigationMenuItem
    data-slot="navigation-menu-item"
    v-bind="forwardedProps"
    :class="cn('', props.class)"
  >
    <slot />
  </NavigationMenuItem>
</template>


