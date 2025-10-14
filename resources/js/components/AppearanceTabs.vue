<script setup>
import { useAppearance } from '@/composables/useAppearance';
import { Monitor, Moon, Sun } from 'lucide-vue-next';

const { appearance, updateAppearance } = useAppearance();

const tabs = [
    { value: 'light', IconComponent: Sun, label: 'Light' },
    { value: 'dark', IconComponent: Moon, label: 'Dark' },
    { value: 'system', IconComponent: Monitor, label: 'System' },
];
</script>

<template>
    <div
        class="inline-flex gap-1 rounded-lg bg-neutral-100 p-1 dark:bg-neutral-800"
    >
        <button
            v-for="{ value, IconComponent, label } in tabs"
            :key="value"
            :class="[
                'inline-flex items-center justify-center gap-2 rounded-md px-3 py-1.5 text-sm font-medium transition-colors',
                appearance === value
                    ? 'bg-white text-neutral-900 shadow-sm dark:bg-neutral-950 dark:text-neutral-50'
                    : 'text-neutral-600 hover:text-neutral-900 dark:text-neutral-400 dark:hover:text-neutral-50',
            ]"
            @click="updateAppearance(value)"
        >
            <IconComponent class="size-4" />
            {{ label }}
        </button>
    </div>
</template>


