import { qrCode, recoveryCodes, secretKey } from '@/routes/two-factor/index.js';
import { computed, ref } from 'vue';

const fetchJson = async (url) => {
    const response = await fetch(url, {
        headers: { Accept: 'application/json' },
    });

    if (!response.ok) {
        throw new Error(`Failed to fetch: ${response.status}`);
    }

    return response.json();
};

const errors = ref([]);
const manualSetupKey = ref(null);
const qrCodeSvg = ref(null);
const recoveryCodesList = ref([]);

const hasSetupData = computed(() =>
    qrCodeSvg.value !== null && manualSetupKey.value !== null
);

export const useTwoFactorAuth = () => {
    const fetchQrCode = async () => {
        try {
            const { svg } = await fetchJson(qrCode.url());
            qrCodeSvg.value = svg;
        } catch {
            errors.value.push('Failed to fetch QR code');
            qrCodeSvg.value = null;
        }
    };

    const fetchSetupKey = async () => {
        try {
            const { secretKey: key } = await fetchJson(secretKey.url());
            manualSetupKey.value = key;
        } catch {
            errors.value.push('Failed to fetch a setup key');
            manualSetupKey.value = null;
        }
    };

    const clearSetupData = () => {
        qrCodeSvg.value = null;
        manualSetupKey.value = null;
        recoveryCodesList.value = [];
    };

    const clearErrors = () => {
        errors.value = [];
    };

    const clearTwoFactorAuthData = () => {
        clearSetupData();
        clearErrors();
    };

    const fetchRecoveryCodes = async () => {
        try {
            clearErrors();
            const codes = await fetchJson(recoveryCodes.url());
            recoveryCodesList.value = codes;
        } catch {
            errors.value.push('Failed to fetch recovery codes');
        }
    };

    const fetchSetupData = async () => {
        try {
            await Promise.all([fetchQrCode(), fetchSetupKey()]);
        } catch {
            qrCodeSvg.value = null;
            manualSetupKey.value = null;
        }
    };

    return {
        qrCodeSvg,
        manualSetupKey,
        recoveryCodesList,
        errors,
        hasSetupData,
        clearSetupData,
        clearErrors,
        clearTwoFactorAuthData,
        fetchQrCode,
        fetchSetupKey,
        fetchSetupData,
        fetchRecoveryCodes,
    };
};
