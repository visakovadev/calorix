<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { useForm } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    userInfo: Object
});

const form = useForm({
    age: props.userInfo?.age || '',
    height: props.userInfo?.height || '',
    weight: props.userInfo?.weight || ''
});

const breadcrumbs = [
    { title: 'Главная', href: '/' },
    { title: 'Профиль' }
];

const saveUserInfo = () => {
    form.post('/profile/info', {
        onSuccess: () => {
            console.log('Информация о пользователе сохранена');
        },
        onError: (errors) => {
            console.error('Ошибка при сохранении:', errors);
        }
    });
};

const deleteUserInfo = () => {
    if (props.userInfo && props.userInfo.id) {
        const userInfoId = props.userInfo.id;
        router.delete(`/profile/info/${userInfoId}`, {
            onSuccess: () => {
                console.log('Информация о пользователе удалена');
            },
            onError: (errors) => {
                console.error('Ошибка при удалении:', errors);
            }
        });
    } else {
        console.error('ID пользователя не найден');
    }
};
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
                        v-model="form.age" 
                        type="number" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Введите ваш возраст"
                    />
                    <div v-if="form.errors.age" class="text-red-600 text-sm mt-1">{{ form.errors.age }}</div>
                </div>

                <div>
                    <label for="height" class="block text-sm font-medium text-gray-700">Рост (см)</label>
                    <input 
                        id="height"
                        v-model="form.height" 
                        type="number" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Введите ваш рост"
                    />
                    <div v-if="form.errors.height" class="text-red-600 text-sm mt-1">{{ form.errors.height }}</div>
                </div>

                <div>
                    <label for="weight" class="block text-sm font-medium text-gray-700">Вес (кг)</label>
                    <input 
                        id="weight"
                        v-model="form.weight" 
                        type="number" 
                        step="0.1"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Введите ваш вес"
                    />
                    <div v-if="form.errors.weight" class="text-red-600 text-sm mt-1">{{ form.errors.weight }}</div>
                </div>

                <div class="flex space-x-4">
                    <button 
                        type="submit" 
                        :disabled="form.processing"
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded disabled:opacity-50"
                    >
                        {{ form.processing ? 'Сохранение...' : 'Сохранить' }}
                    </button>

                    <button 
                        v-if="userInfo"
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