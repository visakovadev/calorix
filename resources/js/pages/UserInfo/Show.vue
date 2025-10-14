<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Badge } from '@/components/ui/badge';
import { Separator } from '@/components/ui/separator';
import { Calculator, Droplets, Activity, Target, User, Scale } from 'lucide-vue-next';
import { computed } from 'vue';

const props = defineProps({
    userInfo: {
        type: Object,
        default: () => ({})
    }
});

// Создаем реактивные переменные для формы
const form = useForm({
    age: props.userInfo.age || '',
    height: props.userInfo.height || '',
    weight: props.userInfo.weight || '',
    gender: props.userInfo.gender || '',
    activity_level: props.userInfo.activity_level || ''
});

const breadcrumbs = [
    {
        title: 'Личная информация',
        href: '/profile/info',
    },
];

// Опции для выбора
const genderOptions = [
    { value: 'male', label: 'Мужской' },
    { value: 'female', label: 'Женский' }
];

const activityOptions = [
    { value: 'sedentary', label: 'Сидячий образ жизни' },
    { value: 'light', label: 'Легкая активность (1-3 дня в неделю)' },
    { value: 'moderate', label: 'Умеренная активность (3-5 дней в неделю)' },
    { value: 'active', label: 'Высокая активность (6-7 дней в неделю)' },
    { value: 'very_active', label: 'Очень высокая активность (2 раза в день)' }
];

// Вычисляемые свойства для отображения расчетов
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

// Функция для сохранения данных
const saveUserInfo = () => {
    form.post('/profile/info', {
        onSuccess: () => {
            console.log('Данные сохранены успешно');
        },
        onError: (errors) => {
            console.log('Ошибки:', errors);
        }
    });
};

// Функция для удаления данных
const deleteUserInfo = () => {
    if (confirm('Вы уверены, что хотите удалить эти данные?')) {
        const userInfoId = props.userInfo.id;
        if (userInfoId) {
            form.delete(`/profile/info/${userInfoId}`, {
                onSuccess: () => {
                    console.log('Данные удалены успешно');
                }
            });
        } else {
            console.log('Нет данных для удаления');
        }
    }
};
</script>

<template>
    <Head title="Личная информация" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto rounded-xl p-4">
            <div class="grid gap-6 lg:grid-cols-2">
                <!-- Форма ввода данных -->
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
                                        v-model="form.age"
                                        placeholder="Введите возраст"
                                        min="1"
                                        max="100"
                                        required
                                    />
                                    <div v-if="form.errors.age" class="text-red-600 text-sm">{{ form.errors.age }}</div>
                                </div>

                                <div class="grid gap-2">
                                    <Label for="gender">Пол</Label>
                                    <Select v-model="form.gender" required>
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
                                    <div v-if="form.errors.gender" class="text-red-600 text-sm">{{ form.errors.gender }}</div>
                                </div>

                                <div class="grid gap-2">
                                    <Label for="height">Рост (см)</Label>
                                    <Input
                                        id="height"
                                        name="height"
                                        type="number"
                                        v-model="form.height"
                                        placeholder="Введите рост"
                                        min="100"
                                        max="250"
                                        required
                                    />
                                    <div v-if="form.errors.height" class="text-red-600 text-sm">{{ form.errors.height }}</div>
                                </div>

                                <div class="grid gap-2">
                                    <Label for="weight">Вес (кг)</Label>
                                    <Input
                                        id="weight"
                                        name="weight"
                                        type="number"
                                        v-model="form.weight"
                                        placeholder="Введите вес"
                                        min="30"
                                        max="300"
                                        required
                                    />
                                    <div v-if="form.errors.weight" class="text-red-600 text-sm">{{ form.errors.weight }}</div>
                                </div>
                            </div>

                            <div class="grid gap-2">
                                <Label for="activity_level">Уровень активности</Label>
                                <Select v-model="form.activity_level" required>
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
                                <div v-if="form.errors.activity_level" class="text-red-600 text-sm">{{ form.errors.activity_level }}</div>
                            </div>

                            <div class="flex gap-3">
                                <Button 
                                    type="submit" 
                                    :disabled="form.processing"
                                    class="flex-1"
                                >
                                    {{ form.processing ? 'Сохранение...' : 'Сохранить' }}
                                </Button>
                                
                                <Button 
                                    v-if="userInfo.id"
                                    type="button"
                                    variant="destructive"
                                    @click="deleteUserInfo"
                                    :disabled="form.processing"
                                >
                                    Удалить
                                </Button>
                            </div>
                        </form>
                    </CardContent>
                </Card>

                <!-- Расчеты и показатели -->
                <div class="space-y-6">
                    <!-- BMI и базовые показатели -->
                    <Card v-if="hasCalculations">
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <Scale class="h-5 w-5" />
                                Показатели здоровья
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div v-if="userInfo.bmi" class="flex items-center justify-between">
                                <span class="text-sm font-medium">Индекс массы тела (BMI)</span>
                                <div class="text-right">
                                    <div :class="bmiColor" class="font-bold">{{ userInfo.bmi }}</div>
                                    <Badge variant="outline" :class="bmiColor">{{ bmiCategory }}</Badge>
                                </div>
                            </div>
                            
                            <div v-if="userInfo.bmr" class="flex items-center justify-between">
                                <span class="text-sm font-medium">Базовый метаболизм</span>
                                <span class="font-bold">{{ Math.round(userInfo.bmr) }} ккал/день</span>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Дневные нормы -->
                    <Card v-if="hasCalculations">
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <Target class="h-5 w-5" />
                                Дневные нормы
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div v-if="userInfo.daily_calories_norm" class="flex items-center gap-3">
                                <Calculator class="h-4 w-4 text-orange-500" />
                                <div class="flex-1">
                                    <div class="text-sm font-medium">Калории</div>
                                    <div class="text-xs text-muted-foreground">Общая потребность</div>
                                </div>
                                <span class="font-bold text-orange-600">{{ userInfo.daily_calories_norm }} ккал</span>
                            </div>

                            <Separator />

                            <div v-if="userInfo.daily_water_norm" class="flex items-center gap-3">
                                <Droplets class="h-4 w-4 text-blue-500" />
                                <div class="flex-1">
                                    <div class="text-sm font-medium">Вода</div>
                                    <div class="text-xs text-muted-foreground">Рекомендуемое потребление</div>
                                </div>
                                <span class="font-bold text-blue-600">{{ userInfo.daily_water_norm }} л</span>
                            </div>

                            <Separator />

                            <!-- КБЖУ -->
                            <div class="space-y-3">
                                <div class="text-sm font-medium text-muted-foreground">Макронутриенты (КБЖУ)</div>
                                
                                <div v-if="userInfo.daily_protein_norm" class="flex items-center justify-between">
                                    <span class="text-sm">Белки</span>
                                    <span class="font-medium text-green-600">{{ userInfo.daily_protein_norm }} г</span>
                                </div>
                                
                                <div v-if="userInfo.daily_fat_norm" class="flex items-center justify-between">
                                    <span class="text-sm">Жиры</span>
                                    <span class="font-medium text-yellow-600">{{ userInfo.daily_fat_norm }} г</span>
                                </div>
                                
                                <div v-if="userInfo.daily_carbs_norm" class="flex items-center justify-between">
                                    <span class="text-sm">Углеводы</span>
                                    <span class="font-medium text-blue-600">{{ userInfo.daily_carbs_norm }} г</span>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Информация об активности -->
                    <Card v-if="userInfo.activity_level">
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <Activity class="h-5 w-5" />
                                Уровень активности
                            </CardTitle>
                        </CardHeader>
                        <CardContent>
                            <Badge variant="outline" class="text-sm">
                                {{ activityOptions.find(opt => opt.value === userInfo.activity_level)?.label }}
                            </Badge>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </div>
    </AppLayout>
</template>