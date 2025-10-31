<script setup>
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';
import {
    DropdownMenuGroup,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
} from '@/components/ui/dropdown-menu';
import { LogOut, Settings, User } from 'lucide-vue-next';

defineProps({
  user: {
    type: Object,
    required: true
  }
});


const router = useRouter();
const authStore = useAuthStore();

const handleLogout = async () => {
    try {
        await authStore.logout();
        router.push({ name: 'welcome' });
    } catch (error) {
        console.error('Logout failed:', error);
    }
};
</script>

<template>
    <DropdownMenuLabel class="p-0 font-normal">
        <div class="flex items-center gap-2 px-1 py-1.5 text-left text-sm">
            <div class="grid flex-1 text-left text-sm leading-tight">
                <span class="truncate font-semibold">{{ user.name }}</span>
                <span class="truncate text-xs">{{ user.email }}</span>
            </div>
        </div>
    </DropdownMenuLabel>
    <DropdownMenuSeparator />
    <DropdownMenuGroup>
        <DropdownMenuItem as-child>
            <router-link to="/profile" class="cursor-pointer flex items-center gap-2">
                <User class="h-4 w-4" />
                <span>Profile</span>
            </router-link>
        </DropdownMenuItem>
        <DropdownMenuItem as-child>
            <router-link to="/settings/profile" class="cursor-pointer flex items-center gap-2">
                <Settings class="h-4 w-4" />
                <span>Settings</span>
            </router-link>
        </DropdownMenuItem>
    </DropdownMenuGroup>
    <DropdownMenuSeparator />
    <DropdownMenuItem @click="handleLogout" class="cursor-pointer flex items-center gap-2">
        <LogOut class="h-4 w-4" />
        <span>Log out</span>
    </DropdownMenuItem>
</template>
