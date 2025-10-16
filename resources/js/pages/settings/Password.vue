<script setup>
import { ref, onMounted } from 'vue';
import InputError from '@/components/InputError.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import HeadingSmall from '@/components/HeadingSmall.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

const breadcrumbItems = [
    {
        title: 'Password settings',
        href: '/password/edit', // или edit().url
    },
];

const passwordInput = ref(null);
const currentPasswordInput = ref(null);

const processing = ref(false);
const errors = ref({});
const recentlySuccessful = ref(false);

const current_password = ref('');
const password = ref('');
const password_confirmation = ref('');

onMounted(() => {
    document.title = 'Password settings';
});

async function handleUpdatePassword(event) {
    event.preventDefault();
    processing.value = true;
    errors.value = {};
    recentlySuccessful.value = false;

    try {
        const resp = await fetch('/password/update', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            },
            body: JSON.stringify({
                current_password: current_password.value,
                password: password.value,
                password_confirmation: password_confirmation.value,
            }),
        });
        const data = await resp.json();
        if (resp.ok) {
            recentlySuccessful.value = true;
            current_password.value = '';
            password.value = '';
            password_confirmation.value = '';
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
    <AppLayout :breadcrumbs="breadcrumbItems">
        <SettingsLayout>
            <div class="space-y-6">
                <HeadingSmall
                    title="Update password"
                    description="Ensure your account is using a long, random password to stay secure"
                />

                <form @submit="handleUpdatePassword" class="space-y-6">
                    <div class="grid gap-2">
                        <Label for="current_password">Current password</Label>
                        <Input
                            id="current_password"
                            ref="currentPasswordInput"
                            name="current_password"
                            type="password"
                            class="mt-1 block w-full"
                            autocomplete="current-password"
                            placeholder="Current password"
                            v-model="current_password"
                        />
                        <InputError :message="errors.current_password" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="password">New password</Label>
                        <Input
                            id="password"
                            ref="passwordInput"
                            name="password"
                            type="password"
                            class="mt-1 block w-full"
                            autocomplete="new-password"
                            placeholder="New password"
                            v-model="password"
                        />
                        <InputError :message="errors.password" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="password_confirmation">
                            Confirm password
                        </Label>
                        <Input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            class="mt-1 block w-full"
                            autocomplete="new-password"
                            placeholder="Confirm password"
                            v-model="password_confirmation"
                        />
                        <InputError :message="errors.password_confirmation" />
                    </div>

                    <div class="flex items-center gap-4">
                        <Button
                            type="submit"
                            :disabled="processing"
                            data-test="update-password-button"
                        >Save password</Button>
                        <Transition
                            enter-active-class="transition ease-in-out"
                            enter-from-class="opacity-0"
                            leave-active-class="transition ease-in-out"
                            leave-to-class="opacity-0"
                        >
                            <p
                                v-show="recentlySuccessful"
                                class="text-sm text-neutral-600"
                            >
                                Saved.
                            </p>
                        </Transition>
                    </div>
                </form>
            </div>
        </SettingsLayout>
    </AppLayout>
</template>
