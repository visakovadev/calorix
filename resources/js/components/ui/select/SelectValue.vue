<script setup>
import {
  SelectValue,
  useForwardPropsEmits,
} from 'reka-ui'
import { computed } from 'vue'

const props = defineProps({
  placeholder: {
    type: String,
    default: undefined
  },
  class: {
    type: String,
    default: undefined
  }
})

const emits = defineEmits(['update:modelValue'])

const delegatedProps = computed(() => {
  const { class: _, ...delegated } = props
  return delegated
})

const forwarded = useForwardPropsEmits(delegatedProps, emits)
</script>

<template>
  <SelectValue
    v-bind="forwarded"
    :class="props.class"
  >
    <slot />
  </SelectValue>
</template>