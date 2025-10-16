<script setup>
import { ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';

const props = defineProps({
    userInfo: Object
});

const age = ref(props.userInfo?.age || '');
const height = ref(props.userInfo?.height || '');
const weight = ref(props.userInfo?.weight || '');

const processing = ref(false);
const errors = ref({});

const breadcrumbs = [
    { title: 'Главная', href: '/' },
    { title: 'Профиль' }
];

async function saveUserInfo() {
    processing.value = true;
    errors.value = {};
    try {
        const response = await fetch('/profile/info', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            },
            body: JSON.stringify({
                age: age.value,
                height: height.value,
                weight: weight.value,
            }),
        });
        const data = await response.json();
        if (!response.ok) {
            errors.value = data.errors || {};
        } else {
            console.log('Информация о пользователе сохранена');
        }
    } catch {
        errors.value = { age: 'Server error' };
    }
    processing.value = false;
}

async function deleteUserInfo() {
    if (props.userInfo && props.userInfo.id) {
        processing.value = true;
        errors.value = {};
        try {
            const response = await fetch(`/profile/info/${props.userInfo.id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                }
            });
            if (response.ok) {
                location.reload();
            } else {
                const data = await response.json();
                errors.value = data.errors || {};
            }
        } catch {
            errors.value = { age: 'Server error' };
        }
        processing.value = false;
    } else {
        errors.value = { age: 'ID пользователя не найден' };
    }
}
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="container mx-auto p-6">
            <h1 class="text-2xl font-bold mb-6">Информация о пользователе</h1>

            <form @submit.prevent="saveUserInfo" class="space-y-4">
                <div>
                    <label for="age" class="block text-sm font-medium text-gray-700">Возраст</label>
                    <input
                        id="age"
                        v-model="age"
                        type="number"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Введите ваш возраст"
                    />
                    <div v-if="errors.age" class="text-red-600 text-sm mt-1">{{ errors.age }}</div>
                </div>

                <div>
                    <label for="height" class="block text-sm font-medium text-gray-700">Рост (см)</label>
                    <input
                        id="height"
                        v-model="height"
                        type="number"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Введите ваш рост"
                    />
                    <div v-if="errors.height" class="text-red-600 text-sm mt-1">{{ errors.height }}</div>
                </div>

                <div>
                    <label for="weight" class="block text-sm font-medium text-gray-700">Вес (кг)</label>
                    <input
                        id="weight"
                        v-model="weight"
                        type="number"
                        step="0.1"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Введите ваш вес"
                    />
                    <div v-if="errors.weight" class="text-red-600 text-sm mt-1">{{ errors.weight }}</div>
                </div>

                <div class="flex space-x-4">
                    <button
                        type="submit"
                        :disabled="processing"
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded disabled:opacity-50"
                    >
                        {{ processing ? 'Сохранение...' : 'Сохранить' }}
                    </button>

                    <button
                        v-if="props.userInfo"
                        type="button"
                        @click="deleteUserInfo"
                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded"
                    >
                        Удалить
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
