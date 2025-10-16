<script setup>
import { ref } from 'vue';
import AuthLayout from '@/layouts/AuthLayout.vue';
import TextLink from '@/components/TextLink.vue';
import { LoaderCircle } from 'lucide-vue-next';

const status = ref('');

const processing = ref(false);

async function resendVerificationEmail() {
    processing.value = true;
    try {
        const response = await fetch('/email/verification-notification', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
        });
        if (response.ok) {
            status.value = 'verification-link-sent';
        } else {
            status.value = '';
        }
    } catch  {
        status.value = '';
    }
    processing.value = false;
}

function logout() {
    window.location.href = '/logout';
}
</script>

<template>
    <AuthLayout
        title="Verify email"
        description="Please verify your email address by clicking on the link we just emailed to you."
    >
        <div
            v-if="status === 'verification-link-sent'"
            class="mb-4 text-center text-sm font-medium text-green-600"
        >
            A new verification link has been sent to the email address you
            provided during registration.
        </div>

        <div class="space-y-6 text-center">
            <button @click="resendVerificationEmail" :disabled="processing" class="btn btn-secondary">
                <LoaderCircle v-if="processing" class="h-4 w-4 animate-spin inline-block mr-2" />
                Resend verification email
            </button>

            <TextLink
                :href="'/logout'"
                as="button"
                class="mx-auto block text-sm"
                @click.prevent="logout"
            >
                Log out
            </TextLink>

        </div>
    </AuthLayout>
</template>
