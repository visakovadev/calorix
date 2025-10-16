<script setup>
import { ref, computed, nextTick, watch } from 'vue';
import {
    Dialog,
    DialogContent,
    DialogHeader,
    DialogTitle,
    DialogDescription
} from '@/components/ui/dialog';
import { Button } from '@/components/ui/button';
import AlertError from '@/components/AlertError.vue';
import InputError from '@/components/InputError.vue';
import { ScanLine, Loader2, Check, Copy } from 'lucide-vue-next';
import { useClipboard } from '@vueuse/core';
import { useTwoFactorAuth } from '@/composables/useTwoFactorAuth';

const props = defineProps({
    requiresConfirmation: Boolean,
    twoFactorEnabled: Boolean
});

const isOpen = defineModel('isOpen');
const { copy, copied } = useClipboard();
const {
    qrCodeSvg,
    manualSetupKey,
    clearSetupData,
    fetchSetupData,
    errors
} = useTwoFactorAuth();

const showVerificationStep = ref(false);
const code = ref([]);
const codeValue = computed(() => code.value.join(''));
const pinInputContainerRef = ref(null);

const modalConfig = computed(() => (props.twoFactorEnabled
        ? {
            title: 'Two-Factor Authentication Enabled',
            description: 'Two-factor authentication enabled. Scan QR code or enter setup key in your app.',
            buttonText: 'Close',
        }
        : showVerificationStep.value
            ? {
                title: 'Verify Authentication Code',
                description: 'Enter the 6-digit code from your authenticator app.',
                buttonText: 'Continue',
            }
            : {
                title: 'Enable Two-Factor Authentication',
                description: 'Scan the QR code or enter the setup key in your app.',
                buttonText: 'Continue',
            }
));

const handleModalNextStep = () => {
    if (props.requiresConfirmation) {
        showVerificationStep.value = true;
        nextTick(() => {
            pinInputContainerRef.value?.querySelector('input')?.focus();
        });
    } else {
        clearSetupData();
        isOpen.value = false;
    }
};
const resetModalState = () => {
    if (props.twoFactorEnabled) clearSetupData();
    showVerificationStep.value = false;
    code.value = [];
};

watch(() => isOpen.value, async (val) => {
    if (!val) {
        resetModalState();
    } else if (!qrCodeSvg.value) {
        await fetchSetupData();
    }
});

const verificationErrors = ref({});
const processing = ref(false);
const handleVerifyCode = async (e) => {
    e.preventDefault();
    processing.value = true;
    verificationErrors.value = {};
    try {
        const res = await fetch('/api/two-factor/verify', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
            },
            body: JSON.stringify({ code: codeValue.value })
        });
        const data = await res.json();
        if (res.ok) {
            isOpen.value = false;
        } else {
            verificationErrors.value.code = data.errors?.code || 'Invalid code';
        }
    } catch {
        verificationErrors.value.code = 'Server error';
    }
    processing.value = false;
};
</script>

<template>
    <Dialog :open="isOpen" @update:open="isOpen = $event">
        <DialogContent class="sm:max-w-md">
            <DialogHeader class="flex items-center justify-center">
                <div class="mb-3 w-auto rounded-full border bg-card p-0.5 shadow-sm">
                    <div class="relative overflow-hidden rounded-full border bg-muted p-2.5">
                        <ScanLine class="relative z-20 size-6 text-foreground" />
                    </div>
                </div>
                <DialogTitle>{{ modalConfig.title }}</DialogTitle>
                <DialogDescription class="text-center">
                    {{ modalConfig.description }}
                </DialogDescription>
            </DialogHeader>
            <div class="relative flex w-auto flex-col items-center justify-center space-y-5">
                <template v-if="!showVerificationStep">
                    <AlertError v-if="errors?.length" :errors="errors" />
                    <template v-else>
                        <div class="relative mx-auto flex max-w-md items-center overflow-hidden">
                            <div class="relative mx-auto aspect-square w-64 overflow-hidden rounded-lg border">
                                <div v-if="!qrCodeSvg" class="absolute inset-0 z-10 flex aspect-square h-auto w-full animate-pulse items-center justify-center bg-background">
                                    <Loader2 class="size-6 animate-spin" />
                                </div>
                                <div v-else class="relative z-10 overflow-hidden border p-5">
                                    <div v-html="qrCodeSvg" class="flex aspect-square size-full items-center justify-center" />
                                </div>
                            </div>
                        </div>
                        <div class="flex w-full items-center space-x-5">
                            <Button class="w-full" @click="handleModalNextStep">
                                {{ modalConfig.buttonText }}
                            </Button>
                        </div>
                        <div class="flex w-full items-center justify-center space-x-2 mt-2">
                            <input type="text" readonly :value="manualSetupKey" class="bg-background p-3 text-foreground w-full" />
                            <button @click="copy(manualSetupKey || '')" class="border-l px-3 hover:bg-muted">
                                <Check v-if="copied" class="text-green-500 w-4" />
                                <Copy v-else class="w-4" />
                            </button>
                        </div>
                    </template>
                </template>
                <template v-else>
                    <form @submit="handleVerifyCode" class="space-y-4">
                        <input type="hidden" name="code" :value="codeValue">
                        <div ref="pinInputContainerRef" class="relative w-full space-y-3">
                            <InputError :message="verificationErrors.code" />
                        </div>
                        <div class="flex w-full items-center space-x-5">
                            <Button type="button" variant="outline" class="w-auto flex-1" @click="showVerificationStep = false" :disabled="processing">Back</Button>
                            <Button type="submit" class="w-auto flex-1" :disabled="processing || codeValue.length < 6">Confirm</Button>
                        </div>
                    </form>
                </template>
            </div>
        </DialogContent>
    </Dialog>
</template>
