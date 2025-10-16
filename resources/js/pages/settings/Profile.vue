<script setup>
import { ref, onMounted } from 'vue';
import InputError from '@/components/InputError.vue';
import HeadingSmall from '@/components/HeadingSmall.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import DeleteUser from '@/components/DeleteUser.vue';

const props = defineProps({
    mustVerifyEmail: Boolean,
    status: String
});

const user = ref({
    name: '', // dynamic from API/session
    email: '', // dynamic from API/session
    email_verified_at: null // dynamic
});


const processing = ref(false);
const errors = ref({});
const recentlySuccessful = ref(false);
const status = ref(props.status);

const name = ref(user.value.name);
const email = ref(user.value.email);

onMounted(() => {
    document.title = 'Profile settings';
    // user.value = await fetchUserFromApi()
    // name.value = user.value.name;
    // email.value = user.value.email;
});

async function handleProfileUpdate(event) {
    event.preventDefault();
    processing.value = true;
    errors.value = {};
    recentlySuccessful.value = false;

    try {
        const resp = await fetch('/profile/update', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            },
            body: JSON.stringify({
                name: name.value,
                email: email.value
            }),
        });
        const data = await resp.json();
        if (resp.ok) {
            recentlySuccessful.value = true;
            user.value.name = name.value;
            user.value.email = email.value;
        } else {
            errors.value = data.errors || {};
        }
    } catch {
        errors.value = { name: 'Server error' };
    }
    processing.value = false;
}

async function resendVerificationEmail() {
    processing.value = true;
    try {
        const resp = await fetch('/email/verification-notification', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            }
        });
        processing.value = false;
        if (resp.ok) {
            status.value = 'verification-link-sent';
        }
    } catch {
        status.value = '';
        processing.value = false;
    }
}
</script>

<template>
    <AppLayout :breadcrumbs="[{ title: 'Profile settings', href: '/profile/edit' }]">
        <SettingsLayout>
            <div class="flex flex-col space-y-6">
                <HeadingSmall
                    title="Profile information"
                    description="Update your name and email address"
                />

                <form @submit="handleProfileUpdate" class="space-y-6">
                    <div class="grid gap-2">
                        <Label for="name">Name</Label>
                        <Input
                            id="name"
                            class="mt-1 block w-full"
                            name="name"
                            required
                            autocomplete="name"
                            placeholder="Full name"
                            v-model="name"
                        />
                        <InputError class="mt-2" :message="errors.name" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="email">Email address</Label>
                        <Input
                            id="email"
                            type="email"
                            class="mt-1 block w-full"
                            name="email"
                            required
                            autocomplete="username"
                            placeholder="Email address"
                            v-model="email"
                        />
                        <InputError class="mt-2" :message="errors.email" />
                    </div>

                    <div v-if="props.mustVerifyEmail && !user.value.email_verified_at">
                        <p class="-mt-4 text-sm text-muted-foreground">
                            Your email address is unverified.
                            <button
                                type="button"
                                class="text-foreground underline decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:decoration-current! dark:decoration-neutral-500"
                                @click="resendVerificationEmail"
                                :disabled="processing"
                            >
                                Click here to resend the verification email.
                            </button>
                        </p>
                        <div
                            v-if="status === 'verification-link-sent'"
                            class="mt-2 text-sm font-medium text-green-600"
                        >
                            A new verification link has been sent to your email address.
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <Button
                            :disabled="processing"
                            data-test="update-profile-button"
                            type="submit"
                        >Save</Button>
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

            <DeleteUser />
        </SettingsLayout>
    </AppLayout>
</template>
