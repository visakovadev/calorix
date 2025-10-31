<script setup>
import { ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue
} from '@/components/ui/select';

const props = defineProps({
  today: { type: String, default: '' },
  totalMl: { type: Number, default: 0 },
  totalsByType: { type: Object, default: () => ({}) },
  intakes: { type: Array, default: () => [] },
  typeLabels: { type: Object, default: () => ({}) }
});

const type = ref('');
const amount_ml = ref('');
const logged_at = ref('');
const processing = ref(false);
const errors = ref({});

const breadcrumbs = [
  { title: 'Учёт жидкости', href: '/drink' }
];

async function handleCreate() {
  processing.value = true;
  errors.value = {};
  try {
    const resp = await fetch('/drink', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
      },
      body: JSON.stringify({
        type: type.value,
        amount_ml: Number(amount_ml.value),
        logged_at: logged_at.value || null,
      })
    });
    processing.value = false;
    if (resp.ok) {
      window.location.href = '/drink';
    } else {
      const data = await resp.json();
      errors.value = data.errors || {};
    }
  } catch {
    processing.value = false;
    errors.value = { amount_ml: 'Server error' };
  }
}

async function handleDelete(id) {
  processing.value = true;
  try {
    const resp = await fetch(`/drink/${id}`, {
      method: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
      },
    });
    processing.value = false;
    if (resp.ok) {
      window.location.href = '/drink';
    }
  } catch {
    processing.value = false;
  }
}
</script>

<template>
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="flex flex-col gap-6 p-4">
      <Card>
        <CardHeader>
          <CardTitle>Учёт жидкости — сегодня ({{ props.today }})</CardTitle>
        </CardHeader>
        <CardContent>
          <div class="grid gap-3">
            <div class="flex items-center justify-between">
              <div class="text-sm text-muted-foreground">Итого за день</div>
              <div class="text-lg font-semibold">{{ props.totalMl }} мл</div>
            </div>
            <div class="mt-2">
              <div class="text-sm text-muted-foreground mb-1">По категориям:</div>
              <template v-if="Object.keys(props.totalsByType || {}).length">
                <ul class="text-sm text-muted-foreground">
                  <li v-for="(sum, key) in props.totalsByType" :key="key">
                    {{ key.charAt(0).toUpperCase() + key.slice(1) }} — {{ sum }} мл
                  </li>
                </ul>
              </template>
              <div v-else class="text-sm text-muted-foreground">Нет данных для разбивки.</div>
            </div>
          </div>
        </CardContent>
      </Card>

      <Card>
        <CardHeader>
          <CardTitle>Добавить запись</CardTitle>
        </CardHeader>
        <CardContent>
          <form class="grid gap-4" @submit.prevent="handleCreate">
            <Label>Тип</Label>
            <Select v-model="type">
              <SelectTrigger>
                <SelectValue placeholder="Выберите тип" />
              </SelectTrigger>
              <SelectContent>
                <SelectItem
                  v-for="(label, value) in props.typeLabels"
                  :key="value"
                  :value="value"
                >
                  {{ label }}
                </SelectItem>
              </SelectContent>
            </Select>

            <Label class="mt-2">Объём (мл)</Label>
            <Input v-model="amount_ml" type="number" min="50" max="3000" step="50" />

            <Label class="mt-2">Время (необязательно)</Label>
            <Input v-model="logged_at" type="datetime-local" />

            <div v-if="Object.keys(errors).length" class="text-sm text-red-600">
              {{ Object.values(errors)[0] }}
            </div>

            <div class="mt-2">
              <Button type="submit" :disabled="processing">Сохранить</Button>
            </div>
          </form>
        </CardContent>
      </Card>

      <Card>
        <CardHeader>
          <CardTitle>Сегодняшние записи</CardTitle>
        </CardHeader>
        <CardContent>
          <div class="space-y-2">
            <template v-if="props.intakes && props.intakes.length">
              <div
                v-for="intake in props.intakes"
                :key="intake.id"
                class="flex items-center justify-between rounded-lg border px-3 py-2"
              >
                <div class="text-sm">
                  <span class="font-medium">{{ intake.amount_ml }} мл</span>
                  <span class="text-muted-foreground">
                    • {{ props.typeLabels[intake.type] ?? intake.type }}
                  </span>
                </div>
                <Button variant="outline" @click="handleDelete(intake.id)" :disabled="processing">
                  Удалить
                </Button>
              </div>
            </template>
            <div v-else class="text-sm text-muted-foreground">Пока нет записей за сегодня.</div>
          </div>
        </CardContent>
      </Card>
    </div>
  </AppLayout>
</template>