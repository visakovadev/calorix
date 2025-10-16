<script setup>
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { LoaderCircle } from 'lucide-vue-next';
import { ref } from 'vue';

const password = ref('');
const errors = ref({});
const processing = ref(false);

// Установка заголовка страницы
document.title = "Confirm password";

// Логика отправки формы
const handleSubmit = async (e) => {
    e.preventDefault();
    processing.value = true;
    errors.value = {};

    try {
        // отправка через fetch или axios на backend
        const response = await fetch('/password/confirm', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ password: password.value }),
        });

        if (response.ok) {
            // on success: редирект или сообщение пользователю
            window.location.href = '/dashboard';
        } else {
            const data = await response.json();
            errors.value.password = data.errors?.password?.[0] || 'Error confirming password';
        }
    } catch {
        errors.value.password = 'Server error';
    }
    processing.value = false;
};
</script>

<template>
    <AuthLayout
        title="Confirm your password"
        description="This is a secure area of the application. Please confirm your password before continuing."
    >
        <form @submit="handleSubmit" class="space-y-6">
            <div class="grid gap-2">
                <Label htmlFor="password">Password</Label>
                <Input
                    id="password"
                    type="password"
                    name="password"
                    class="mt-1 block w-full"
                    required
                    autocomplete="current-password"
                    autofocus
                    v-model="password"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="flex items-center">
                <Button
                    class="w-full"
                    :disabled="processing"
                    data-test="confirm-password-button"
                >
                    <LoaderCircle v-if="processing" class="h-4 w-4 animate-spin" />
                    Confirm Password
                </Button>
            </div>
        </form>
    </AuthLayout>
</template>
