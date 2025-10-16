<script setup>
import { ref } from 'vue';

const showDialog = ref(false);
const password = ref('');
const error = ref('');
const processing = ref(false);

const openDialog = () => {
    showDialog.value = true;
    password.value = '';
    error.value = '';
};

const closeDialog = () => {
    showDialog.value = false;
    password.value = '';
    error.value = '';
};

const deleteAccount = async () => {
    processing.value = true;
    error.value = '';

    try {
        const response = await fetch('/user/delete', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '',
            },
            body: JSON.stringify({ password: password.value }),
        });

        processing.value = false;
        if (!response.ok) {
            let data = {};
            try {
                data = await response.json();
            } catch (e) {}
            error.value = data.message || 'Delete failed';
        } else {
            window.location.href = '/';
        }
    } catch (err) {
        processing.value = false;
        error.value = 'Network error';
    }
};
</script>

<template>
    <div class="space-y-6">
        <h2>Delete account</h2>
        <p>Delete your account and all of its resources</p>
        <div class="space-y-4 rounded-lg border border-red-100 bg-red-50 p-4">
            <div class="relative space-y-0.5 text-red-600">
                <p class="font-medium">Warning</p>
                <p class="text-sm">
                    Please proceed with caution, this cannot be undone.
                </p>
            </div>
            <button @click="openDialog" class="btn btn-danger">
                Delete account
            </button>

            <div v-if="showDialog" class="modal-backdrop">
                <div class="modal">
                    <h3>Are you sure you want to delete your account?</h3>
                    <p>
                        Once your account is deleted, all resources and data will be permanently deleted.<br>
                        Enter your password to confirm:
                    </p>
                    <input
                        v-model="password"
                        type="password"
                        placeholder="Password"
                        :disabled="processing"
                        @keyup.enter="deleteAccount"
                    />
                    <div v-if="error" class="text-danger">{{ error }}</div>
                    <div class="modal-actions">
                        <button @click="closeDialog" class="btn btn-secondary" type="button">
                            Cancel
                        </button>
                        <button @click="deleteAccount" class="btn btn-danger" :disabled="processing" type="button">
                            Delete account
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.modal-backdrop {
    position: fixed; top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center;
    z-index: 50;
}
.modal {
    background: #fff; padding: 2em; border-radius: 1em; min-width: 320px; max-width: 90vw;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
}
.text-danger {
    color: #d00; margin-top: 0.5em;
}
.modal-actions {
    display: flex;
    gap: 1em;
    margin-top: 1em;
}
</style>
