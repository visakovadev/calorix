<script setup>
import { cn } from '@/lib/utils'
import { reactiveOmit } from '@vueuse/core'
import {
  NavigationMenuLink,
  useForwardPropsEmits,
} from 'reka-ui'

const props = defineProps({
  active: {
    type: Boolean,
    default: false
  },
  href: {
    type: String,
    default: undefined
  },
  class: {
    type: String,
    default: undefined
  }
})

const emits = defineEmits(['select'])

const delegatedProps = reactiveOmit(props, 'class')
const forwarded = useForwardPropsEmits(delegatedProps, emits)
</script>

<template>
  <NavigationMenuLink
    data-slot="navigation-menu-link"
    v-bind="forwarded"
    :class="cn('block select-none rounded-md p-3 leading-none no-underline outline-none transition-colors hover:bg-accent hover:text-accent-foreground focus:bg-accent focus:text-accent-foreground', props.class)"
  >
    <slot />
  </NavigationMenuLink>
</template>


