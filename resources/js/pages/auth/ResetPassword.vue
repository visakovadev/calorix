<script setup>
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { LoaderCircle } from 'lucide-vue-next';

const props = defineProps({
    token: {
        type: String,
        required: true
    },
    email: {
        type: String,
        required: true
    }
});

const processing = ref(false);
const errors = ref({});
const inputEmail = ref(props.email);
const password = ref('');
const password_confirmation = ref('');

async function handleResetPassword(event) {
    event.preventDefault();
    processing.value = true;
    errors.value = {};

    try {
        const response = await fetch('/reset-password', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            },
            body: JSON.stringify({
                token: props.token,
                email: inputEmail.value,
                password: password.value,
                password_confirmation: password_confirmation.value
            }),
        });

        const data = await response.json();
        if (response.ok) {
            window.location.href = '/login';
        } else {
            errors.value = data.errors || {};
        }
    } catch {
        errors.value = { password: 'Server error' };
    }
    processing.value = false;
}
</script>

<template>
    <AuthLayout
        title="Reset password"
        description="Please enter your new password below"
    >
        <form @submit="handleResetPassword" class="grid gap-6">
            <div class="grid gap-2">
                <Label for="email">Email</Label>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    autocomplete="email"
                    v-model="inputEmail"
                    class="mt-1 block w-full"
                    readonly
                />
                <InputError :message="errors.email" class="mt-2" />
            </div>

            <div class="grid gap-2">
                <Label for="password">Password</Label>
                <Input
                    id="password"
                    type="password"
                    name="password"
                    autocomplete="new-password"
                    class="mt-1 block w-full"
                    v-model="password"
                    autofocus
                    placeholder="Password"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="grid gap-2">
                <Label for="password_confirmation">Confirm Password</Label>
                <Input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    autocomplete="new-password"
                    class="mt-1 block w-full"
                    v-model="password_confirmation"
                    placeholder="Confirm password"
                />
                <InputError :message="errors.password_confirmation" />
            </div>

            <Button
                type="submit"
                class="mt-4 w-full"
                :disabled="processing"
                data-test="reset-password-button"
            >
                <LoaderCircle v-if="processing" class="h-4 w-4 animate-spin" />
                Reset password
            </Button>
        </form>
    </AuthLayout>
</template>
