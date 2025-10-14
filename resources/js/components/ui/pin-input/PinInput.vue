<script setup>
import { cn } from "@/lib/utils"
import { reactiveOmit } from "@vueuse/core"
import {
  PinInputRoot,
  useForwardPropsEmits,
} from "reka-ui"

const props = defineProps({
  modelValue: {
    type: Array,
    default: () => []
  },
  defaultValue: {
    type: Array,
    default: () => []
  },
  placeholder: {
    type: String,
    default: "○"
  },
  mask: {
    type: Boolean,
    default: false
  },
  otp: {
    type: Boolean,
    default: false
  },
  type: {
    type: String,
    default: "text"
  },
  dir: {
    type: String,
    default: "ltr"
  },
  name: {
    type: String,
    default: undefined
  },
  disabled: {
    type: Boolean,
    default: false
  },
  required: {
    type: Boolean,
    default: false
  },
  id: {
    type: String,
    default: undefined
  },
  class: {
    type: String,
    default: undefined
  }
})

const emits = defineEmits(['update:modelValue', 'complete'])

const delegatedProps = reactiveOmit(props, "class")
const forwarded = useForwardPropsEmits(delegatedProps, emits)
</script>

<template>
  <PinInputRoot
    v-bind="forwarded"
    :class="cn('flex items-center gap-2 has-[:disabled]:opacity-50', props.class)"
  >
    <slot />
  </PinInputRoot>
</template>


