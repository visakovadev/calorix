<script setup>
import { cn } from '@/lib/utils'
import { Primitive } from 'reka-ui'

const props = withDefaults(defineProps(), {
  as: 'a',
})
</script>

<template>
  <Primitive
    :as="props.as"
    :class="cn('hover:text-foreground transition-colors', props.class)"
    v-bind="$attrs"
  >
    <slot />
  </Primitive>
</template>


