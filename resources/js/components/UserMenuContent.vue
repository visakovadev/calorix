<script setup>
import {
    DropdownMenuGroup,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
} from '@/components/ui/dropdown-menu';
import { edit } from '@/routes/profile';
import { logout } from '@/routes';
import { Link, router } from '@inertiajs/vue3';
import { LogOut, Settings, User } from 'lucide-vue-next';

const { user } = defineProps({
    user: {
        type: Object,
        required: true
    }
});

const handleLogout = () => {
    router.post(logout().url);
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
            <Link :href="edit().url" class="cursor-pointer">
                <User class="mr-2 h-4 w-4" />
                <span>Profile</span>
            </Link>
        </DropdownMenuItem>
        <DropdownMenuItem as-child>
            <Link :href="edit().url" class="cursor-pointer">
                <Settings class="mr-2 h-4 w-4" />
                <span>Settings</span>
            </Link>
        </DropdownMenuItem>
    </DropdownMenuGroup>
    <DropdownMenuSeparator />
    <DropdownMenuItem @click="handleLogout" class="cursor-pointer">
        <LogOut class="mr-2 h-4 w-4" />
        <span>Log out</span>
    </DropdownMenuItem>
</template>