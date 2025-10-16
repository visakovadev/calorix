<script setup>
import { SidebarProvider } from '@/components/ui/sidebar';

defineProps({
    variant: {
        type: String,
        default: 'sidebar',
        validator: (value) => ['header', 'sidebar'].includes(value)
    },
    sidebarOpen: {
        type: Boolean,
        default: false
    }
});
</script>

<template>
    <div v-if="variant === 'header'" class="flex min-h-screen w-full flex-col">
        <slot />
    </div>
    <SidebarProvider v-else :default-open="sidebarOpen">
        <slot />
    </SidebarProvider>
</template>
