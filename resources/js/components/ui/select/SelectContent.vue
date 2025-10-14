<script setup>
import { cn } from '@/lib/utils'
import {
  SelectContent,
  SelectPortal,
  SelectViewport,
  useForwardPropsEmits,
} from 'reka-ui'
import { computed } from 'vue'

const props = defineProps({
  side: {
    type: String,
    default: 'bottom'
  },
  sideOffset: {
    type: Number,
    default: 4
  },
  align: {
    type: String,
    default: 'center'
  },
  alignOffset: {
    type: Number,
    default: 0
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
  updatePositionStrategy: {
    type: String,
    default: 'optimized'
  },
  prioritizePosition: {
    type: Boolean,
    default: false
  },
  asChild: {
    type: Boolean,
    default: false
  },
  as: {
    type: String,
    default: 'div'
  },
  disableOutsidePointerEvents: {
    type: Boolean,
    default: false
  },
  class: {
    type: String,
    default: undefined
  },
  position: {
    type: String,
    default: 'popper'
  }
})

const emits = defineEmits(['escapeKeyDown', 'pointerDownOutside', 'focusOutside', 'interactOutside', 'openAutoFocus', 'closeAutoFocus'])

const delegatedProps = computed(() => {
  const { class: _, position, ...delegated } = props
  return delegated
})

const forwarded = useForwardPropsEmits(delegatedProps, emits)
</script>

<template>
  <SelectPortal>
    <SelectContent
      v-bind="forwarded"
      :class="cn(
        'relative z-50 max-h-96 min-w-32 overflow-hidden rounded-md border bg-popover text-popover-foreground shadow-md data-[state=open]:animate-in data-[state=closed]:animate-out data-[state=closed]:fade-out-0 data-[state=open]:fade-in-0 data-[state=closed]:zoom-out-95 data-[state=open]:zoom-in-95 data-[side=bottom]:slide-in-from-top-2 data-[side=left]:slide-in-from-right-2 data-[side=right]:slide-in-from-left-2 data-[side=top]:slide-in-from-bottom-2',
        position === 'popper' &&
          'data-[side=bottom]:translate-y-1 data-[side=left]:-translate-x-1 data-[side=right]:translate-x-1 data-[side=top]:-translate-y-1',
        props.class,
      )"
    >
      <SelectViewport
        :class="cn(
          'p-1',
          position === 'popper' &&
            'h-[var(--reka-select-trigger-height)] w-full min-w-[var(--reka-select-trigger-width)]',
        )"
      >
        <slot />
      </SelectViewport>
    </SelectContent>
  </SelectPortal>
</template>