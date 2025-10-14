<script setup>
import {
  SelectRoot,
  useForwardPropsEmits,
} from 'reka-ui'
import { computed } from 'vue'

const props = defineProps({
  defaultValue: {
    type: String,
    default: undefined
  },
  modelValue: {
    type: String,
    default: undefined
  },
  open: {
    type: Boolean,
    default: undefined
  },
  defaultOpen: {
    type: Boolean,
    default: false
  },
  dir: {
    type: String,
    default: 'ltr'
  },
  name: {
    type: String,
    default: undefined
  },
  autocomplete: {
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
  }
})

const emits = defineEmits(['update:modelValue', 'update:open', 'valueChange', 'openChange'])

const delegatedProps = computed(() => {
  const { ...delegated } = props
  return delegated
})

const forwarded = useForwardPropsEmits(delegatedProps, emits)
</script>

<template>
  <SelectRoot v-bind="forwarded">
    <slot />
  </SelectRoot>
</template>