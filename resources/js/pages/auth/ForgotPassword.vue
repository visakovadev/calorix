<script setup>
import AlertError from '@/components/AlertError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { forgotPassword } from '@/routes/password';
import { Form, Head } from '@inertiajs/vue3';
import { LoaderCircle } from 'lucide-vue-next';

const props = defineProps({
    status: {
        type: String,
        default: ''
    }
});
</script>

<template>
    <AuthLayout
        title="Forgot password"
        description="Enter your email address and we'll send you a link to reset your password."
    >
        <Head title="Forgot password" />

        <Form
            :action="forgotPassword.url"
            method="post"
            class="space-y-6"
            v-slot="{ data, errors, processing }"
        >
            <AlertError v-if="errors.email" :errors="[errors.email]" />

            <div v-if="props.status" class="text-sm text-green-600">
                {{ props.status }}
            </div>

            <div class="space-y-2">
                <Label for="email">Email</Label>
                <Input
                    id="email"
                    v-model="data.email"
                    type="email"
                    placeholder="Enter your email"
                    required
                />
            </div>

            <Button type="submit" class="w-full" :disabled="processing">
                <LoaderCircle v-if="processing" class="mr-2 size-4 animate-spin" />
                Send reset link
            </Button>
        </Form>
    </AuthLayout>
</template>


