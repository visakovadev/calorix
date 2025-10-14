<script setup>
import { cn } from '@/lib/utils'
import {
  DropdownMenuSubContent,
  useForwardPropsEmits,
} from 'reka-ui'
import { computed } from 'vue'

const props = defineProps({
  loop: {
    type: Boolean,
    default: false
  },
  side: {
    type: String,
    default: 'right'
  },
  sideOffset: {
    type: Number,
    default: 2
  },
  align: {
    type: String,
    default: 'start'
  },
  alignOffset: {
    type: Number,
    default: -5
  },
  avoidCollisions: {
    type: Boolean,
    default: true
  },
  collisionBoundary: {
    type: [Array, Object],
    default: () => []
  },
  collisionPadding: {
    type: [Number, Object],
    default: 0
  },
  arrowPadding: {
    type: Number,
    default: 0
  },
  sticky: {
    type: String,
    default: 'partial'
  },
  hideWhenDetached: {
    type: Boolean,
    default: false
  },
  class: {
    type: String,
    default: undefined
  }
})

const emits = defineEmits(['escapeKeyDown', 'pointerDownOutside', 'focusOutside', 'interactOutside', 'entryFocus', 'openAutoFocus', 'closeAutoFocus'])

const delegatedProps = computed(() => {
  const { class: _, ...delegated } = props
  return delegated
})

const forwarded = useForwardPropsEmits(delegatedProps, emits)
</script>

<template>
  <DropdownMenuSubContent
    data-slot="dropdown-menu-sub-content"
    v-bind="forwarded"
    :class="cn('bg-popover text-popover-foreground data-[state=open]:animate-in data-[state=closed]:animate-out data-[state=closed]:fade-out-0 data-[state=open]:fade-in-0 data-[state=closed]:zoom-out-95 data-[state=open]:zoom-in-95 data-[side=bottom]:slide-in-from-top-2 data-[side=left]:slide-in-from-right-2 data-[side=right]:slide-in-from-left-2 data-[side=top]:slide-in-from-bottom-2 z-50 min-w-[8rem] overflow-hidden rounded-md border p-1 shadow-lg', props.class)"
  >
    <slot />
  </DropdownMenuSubContent>
</template>