<script setup>
import { reactiveOmit } from "@vueuse/core"
import { Primitive } from "reka-ui"
import { cn } from "@/lib/utils"
import { badgeVariants } from "."

const props = defineProps({
  as: {
    type: [String, Object],
    default: 'div'
  },
  asChild: {
    type: Boolean,
    default: false
  },
  variant: {
    type: String,
    default: 'default'
  },
  class: {
    type: String,
    default: undefined
  }
})

const delegatedProps = reactiveOmit(props, "class")
</script>

<template>
  <Primitive
    data-slot="badge"
    v-bind="delegatedProps"
    :class="cn(badgeVariants({ variant: props.variant }), props.class)"
  >
    <slot />
  </Primitive>
</template>


