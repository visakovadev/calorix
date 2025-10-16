<script setup>
import { ref } from 'vue';
import AlertError from '@/components/AlertError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { LoaderCircle } from 'lucide-vue-next';

const status = ref('');
const processing = ref(false);
const error = ref('');
const email = ref('');

async function handleForgotPassword(event) {
    event.preventDefault();
    processing.value = true;
    error.value = '';
    status.value = '';

    try {
        const response = await fetch('/forgot-password', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            },
            body: JSON.stringify({ email: email.value }),
        });
        const data = await response.json();
        if (response.ok) {
            status.value = data.status || 'If your email exists, a reset link was sent';
        } else {
            error.value = data.errors?.email?.[0] || 'Something went wrong';
        }
    } catch {
        error.value = 'Server error';
    }
    processing.value = false;
}
</script>

<template>
    <AuthLayout
        title="Forgot password"
        description="Enter your email address and we'll send you a link to reset your password."
    >
        <form @submit="handleForgotPassword" class="space-y-6">
            <AlertError v-if="error" :errors="[error]" />

            <div v-if="status" class="text-sm text-green-600">
                {{ status }}
            </div>

            <div class="space-y-2">
                <Label for="email">Email</Label>
                <Input
                    id="email"
                    v-model="email"
                    type="email"
                    placeholder="Enter your email"
                    required
                />
            </div>

            <Button type="submit" class="w-full" :disabled="processing">
                <LoaderCircle v-if="processing" class="mr-2 size-4 animate-spin" />
                Send reset link
            </Button>
        </form>
    </AuthLayout>
</template>
