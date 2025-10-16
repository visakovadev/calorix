<script setup>
import { ref, onUnmounted } from 'vue';
import HeadingSmall from '@/components/HeadingSmall.vue';
import TwoFactorSetupModal from '@/components/TwoFactorSetupModal.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { ShieldBan, ShieldCheck } from 'lucide-vue-next';
import AppLayout from '@/layouts/AppLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { useTwoFactorAuth } from '@/composables/useTwoFactorAuth';
import TwoFactorRecoveryCodes from '@/components/TwoFactorRecoveryCodes.vue';

const props = defineProps({
    requiresConfirmation: {
        type: Boolean,
        default: false
    },
    twoFactorEnabled: {
        type: Boolean,
        default: false
    }
});

const breadcrumbs = [
    {
        title: 'Two-Factor Authentication',
        href: '/two-factor/show',
    },
];

const { hasSetupData, clearTwoFactorAuthData } = useTwoFactorAuth();
const showSetupModal = ref(false);
const processingEnable = ref(false);
const processingDisable = ref(false);

onUnmounted(() => {
    clearTwoFactorAuthData();
});

async function handleEnable2FA() {
    processingEnable.value = true;
    try {
        const resp = await fetch('/two-factor/enable', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            },
        });
        if (resp.ok) {
            showSetupModal.value = true;
        }
    } finally {
        processingEnable.value = false;
    }
}

async function handleDisable2FA() {
    processingDisable.value = true;
    try {
        const resp = await fetch('/two-factor/disable', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            },
        });
        if (resp.ok) {
            window.location.reload();
        }
    } finally {
        processingDisable.value = false;
    }
}
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <SettingsLayout>
            <div class="space-y-6">
                <HeadingSmall
                    title="Two-Factor Authentication"
                    description="Manage your two-factor authentication settings"
                />

                <div
                    v-if="!props.twoFactorEnabled"
                    class="flex flex-col items-start justify-start space-y-4"
                >
                    <Badge variant="destructive">Disabled</Badge>

                    <p class="text-muted-foreground">
                        When you enable two-factor authentication, you will be
                        prompted for a secure pin during login. This pin can be
                        retrieved from a TOTP-supported application on your
                        phone.
                    </p>

                    <div>
                        <Button
                            v-if="hasSetupData"
                            @click="showSetupModal = true"
                        >
                            <ShieldCheck />Continue Setup
                        </Button>
                        <Button
                            v-else
                            @click="handleEnable2FA"
                            :disabled="processingEnable"
                        >
                            <ShieldCheck />Enable 2FA
                        </Button>
                    </div>
                </div>

                <div
                    v-else
                    class="flex flex-col items-start justify-start space-y-4"
                >
                    <Badge variant="default">Enabled</Badge>

                    <p class="text-muted-foreground">
                        With two-factor authentication enabled, you will be
                        prompted for a secure, random pin during login, which
                        you can retrieve from the TOTP-supported application on
                        your phone.
                    </p>

                    <TwoFactorRecoveryCodes />

                    <div class="relative inline">
                        <Button
                            variant="destructive"
                            type="button"
                            @click="handleDisable2FA"
                            :disabled="processingDisable"
                        >
                            <ShieldBan />
                            Disable 2FA
                        </Button>
                    </div>
                </div>

                <TwoFactorSetupModal
                    v-model:isOpen="showSetupModal"
                    :requiresConfirmation="props.requiresConfirmation"
                    :twoFactorEnabled="props.twoFactorEnabled"
                />
            </div>
        </SettingsLayout>
    </AppLayout>
</template>
