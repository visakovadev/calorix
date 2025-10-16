<script setup>
import { onMounted } from 'vue';
import AppearanceTabs from '@/components/AppearanceTabs.vue';
import HeadingSmall from '@/components/HeadingSmall.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { edit } from '@/routes/appearance';

const breadcrumbItems = [
    {
        title: 'Appearance settings',
        href: edit().url,
        current: true
    }
];

onMounted(() => {
    document.title = 'Appearance';
});
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <SettingsLayout>
            <div class="space-y-6">
                <HeadingSmall
                    title="Appearance"
                    description="Customize the appearance of the app. Automatically switch between day and night themes."
                />
                <AppearanceTabs />
            </div>
        </SettingsLayout>
    </AppLayout>
</template>
