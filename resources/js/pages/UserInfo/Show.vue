<script setup>
import { ref, computed } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Badge } from '@/components/ui/badge';
import { Separator } from '@/components/ui/separator';
import { Calculator, Target, User, Scale } from 'lucide-vue-next';

const props = defineProps({
    userInfo: {
        type: Object,
        default: () => ({})
    }
});

const age = ref(props.userInfo.age || '');
const height = ref(props.userInfo.height || '');
const weight = ref(props.userInfo.weight || '');
const gender = ref(props.userInfo.gender || '');
const activity_level = ref(props.userInfo.activity_level || '');
const processing = ref(false);
const errors = ref({});

const breadcrumbs = [
    {
        title: 'Личная информация',
        href: '/profile/info',
    },
];

const genderOptions = [
    { value: 'male', label: 'Мужской' },
    { value: 'female', label: 'Женский' }
];

const activityOptions = [
    { value: 'sedentary', label: 'Низкий (сидячий - меньше 6000 шагов в день)' },
    { value: 'moderate', label: 'Средний (около 10 000 шагов в день + тренировки 2-3 раза в неделю)' },
    { value: 'active', label: 'Высокий (активный - от 10 000 шагов в день и тяжелые силовые тренировки (6-7 раз в неделю))' },
];

const hasCalculations = computed(() => {
    return props.userInfo.bmi || props.userInfo.daily_calories_norm;
});

const bmiColor = computed(() => {
    const bmi = props.userInfo.bmi;
    if (!bmi) return 'text-gray-600';
    if (bmi < 18.5) return 'text-blue-600';
    if (bmi < 25) return 'text-green-600';
    if (bmi < 30) return 'text-yellow-600';
    return 'text-red-600';
});

const bmiCategory = computed(() => {
    const bmi = props.userInfo.bmi;
    if (!bmi) return 'Не определено';
    if (bmi < 18.5) return 'Недостаточный вес';
    if (bmi < 25) return 'Нормальный вес';
    if (bmi < 30) return 'Избыточный вес';
    return 'Ожирение';
});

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
                gender: gender.value,
                activity_level: activity_level.value
            }),
        });
        const data = await response.json();
        if (!response.ok) {
            errors.value = data.errors || {};
        }
    } catch {
        errors.value = { age: 'Server error' };
    }
    processing.value = false;
}

async function deleteUserInfo() {
    if (props.userInfo && props.userInfo.id) {
        if (!confirm('Вы уверены, что хотите удалить эти данные?')) return;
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
                window.location.reload();
            } else {
                const data = await response.json();
                errors.value = data.errors || {};
            }
        } catch {
            errors.value = { age: 'Server error' };
        }
        processing.value = false;
    }
}
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto rounded-xl p-4">
            <div class="grid gap-6 lg:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <User class="h-5 w-5" />
                            Основная информация
                        </CardTitle>
                    </CardHeader>
                    <CardContent>
                        <form @submit.prevent="saveUserInfo" class="space-y-6">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div class="grid gap-2">
                                    <Label for="age">Возраст</Label>
                                    <Input
                                        id="age"
                                        name="age"
                                        type="number"
                                        v-model="age"
                                        placeholder="Введите возраст"
                                        min="1"
                                        max="100"
                                        required
                                    />
                                    <div v-if="errors.age" class="text-red-600 text-sm">{{ errors.age }}</div>
                                </div>
                                <div class="grid gap-2">
                                    <Label for="gender">Пол</Label>
                                    <Select v-model="gender" required>
                                        <SelectTrigger>
                                            <SelectValue placeholder="Выберите пол" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem
                                                v-for="option in genderOptions"
                                                :key="option.value"
                                                :value="option.value"
                                            >
                                                {{ option.label }}
                                            </SelectItem>
                                        </SelectContent>
                                    </Select>
                                    <div v-if="errors.gender" class="text-red-600 text-sm">{{ errors.gender }}</div>
                                </div>
                                <div class="grid gap-2">
                                    <Label for="height">Рост (см)</Label>
                                    <Input
                                        id="height"
                                        name="height"
                                        type="number"
                                        v-model="height"
                                        placeholder="Введите рост"
                                        min="100"
                                        max="250"
                                        required
                                    />
                                    <div v-if="errors.height" class="text-red-600 text-sm">{{ errors.height }}</div>
                                </div>
                                <div class="grid gap-2">
                                    <Label for="weight">Вес (кг)</Label>
                                    <Input
                                        id="weight"
                                        name="weight"
                                        type="number"
                                        v-model="weight"
                                        placeholder="Введите вес"
                                        min="30"
                                        max="300"
                                        required
                                    />
                                    <div v-if="errors.weight" class="text-red-600 text-sm">{{ errors.weight }}</div>
                                </div>
                            </div>
                            <div class="grid gap-2">
                                <Label for="activity_level">Уровень активности</Label>
                                <Select v-model="activity_level" required>
                                    <SelectTrigger>
                                        <SelectValue placeholder="Выберите уровень активности" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem
                                            v-for="option in activityOptions"
                                            :key="option.value"
                                            :value="option.value"
                                        >
                                            {{ option.label }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                                <div v-if="errors.activity_level" class="text-red-600 text-sm">{{ errors.activity_level }}</div>
                            </div>
                            <div class="flex gap-3">
                                <Button
                                    type="submit"
                                    :disabled="processing"
                                    class="flex-1"
                                >
                                    {{ processing ? 'Сохранение...' : 'Сохранить' }}
                                </Button>
                                <Button
                                    v-if="props.userInfo.id"
                                    type="button"
                                    variant="destructive"
                                    @click="deleteUserInfo"
                                    :disabled="processing"
                                >
                                    Удалить
                                </Button>
                            </div>
                        </form>
                    </CardContent>
                </Card>
                <div class="space-y-6">
                    <Card v-if="hasCalculations">
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <Scale class="h-5 w-5" />
                                Показатели здоровья
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div v-if="props.userInfo.bmi" class="flex items-center justify-between">
                                <span class="text-sm font-medium">Индекс массы тела (BMI)</span>
                                <div class="text-right">
                                    <div :class="bmiColor" class="font-bold">{{ props.userInfo.bmi }}</div>
                                    <Badge variant="outline" :class="bmiColor">{{ bmiCategory }}</Badge>
                                </div>
                            </div>
                            <div v-if="props.userInfo.bmr" class="flex items-center justify-between">
                                <span class="text-sm font-medium">Базальный уровень метаболизма</span>
                                <span class="font-bold">{{ Math.round(props.userInfo.bmr) }} ккал/день</span>
                            </div>
                        </CardContent>
                    </Card>
                    <Card v-if="hasCalculations">
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <Target class="h-5 w-5" />
                                Дневные нормы
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div v-if="props.userInfo.daily_calories_norm" class="flex items-center gap-3">
                                <Calculator class="h-4 w-4 text-orange-500" />
                                <div class="flex-1">
                                    <div class="text-sm font-medium">Калории</div>
                                    <div class="text-xs text-muted-foreground">Общая потребность</div>
                                </div>
                                <span class="font-bold text-orange-600">{{ props.userInfo.daily_calories_norm }} ккал</span>
                            </div>
                            <Separator />
                            <div class="space-y-3">
                                <div class="text-sm font-medium text-muted-foreground">Макронутриенты (КБЖУ)</div>
                                <div v-if="props.userInfo.daily_protein_norm" class="flex items-center justify-between">
                                    <span class="text-sm">Белки</span>
                                    <span class="font-medium text-green-600">{{ props.userInfo.daily_protein_norm }} г</span>
                                </div>
                                <div v-if="props.userInfo.daily_fat_norm" class="flex items-center justify-between">
                                    <span class="text-sm">Жиры</span>
                                    <span class="font-medium text-yellow-600">{{ props.userInfo.daily_fat_norm }} г</span>
                                </div>
                                <div v-if="props.userInfo.daily_carbs_norm" class="flex items-center justify-between">
                                    <span class="text-sm">Углеводы</span>
                                    <span class="font-medium text-blue-600">{{ props.userInfo.daily_carbs_norm }} г</span>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
