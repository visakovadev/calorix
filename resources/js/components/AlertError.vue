<script setup>
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { AlertCircle } from 'lucide-vue-next';
import { computed } from 'vue';

const props = defineProps({
    errors: {
        type: Array,
        required: true
    },
    title: {
        type: String,
        default: 'Something went wrong.'
    }
});

const uniqueErrors = computed(() => Array.from(new Set(props.errors)));
</script>

<template>
    <Alert variant="destructive">
        <AlertCircle class="size-4" />
        <AlertTitle>{{ props.title }}</AlertTitle>
        <AlertDescription>
            <ul class="list-disc list-inside space-y-1">
                <li v-for="error in uniqueErrors" :key="error">{{ error }}</li>
            </ul>
        </AlertDescription>
    </Alert>
</template>


