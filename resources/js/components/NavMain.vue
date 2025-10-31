<script setup>
import { useRoute } from 'vue-router';
import {
    SidebarGroup,
    SidebarGroupLabel,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';

defineProps({
    items: {
        type: Array,
        required: true
    }
});

const route = useRoute();

function isActive(itemPath) {
    return route.path === itemPath || route.path.startsWith(itemPath + '/');
}
</script>

<template>
    <SidebarGroup class="px-2 py-0">
        <SidebarGroupLabel>Platform</SidebarGroupLabel>
        <SidebarMenu>
            <SidebarMenuItem v-for="item in items" :key="item.title">
                <SidebarMenuButton
                    as-child
                    :is-active="isActive(item.href)"
                    :tooltip="item.title"
                >
                    <router-link :to="item.href">
                        <component :is="item.icon" />
                        <span>{{ item.title }}</span>
                    </router-link>
                </SidebarMenuButton>
            </SidebarMenuItem>
        </SidebarMenu>
    </SidebarGroup>
</template>
