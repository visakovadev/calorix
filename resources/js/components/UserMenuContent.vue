<script setup>
import {
    DropdownMenuGroup,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
} from '@/components/ui/dropdown-menu';
import { edit, logout } from '@/routes/profile';
import { LogOut, Settings, User } from 'lucide-vue-next';

const user = defineProps({
    user: {
        type: Object,
        required: true
    }
});

const handleLogout = () => {
    fetch(logout().url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json',
        },
        credentials: 'same-origin',
    }).then(() => {
        window.location.reload();
    });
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
            <a :href="edit().url" class="cursor-pointer flex items-center gap-2">
                <User class="h-4 w-4" />
                <span>Profile</span>
            </a>
        </DropdownMenuItem>
        <DropdownMenuItem as-child>
            <a :href="edit().url" class="cursor-pointer flex items-center gap-2">
                <Settings class="h-4 w-4" />
                <span>Settings</span>
            </a>
        </DropdownMenuItem>
    </DropdownMenuGroup>
    <DropdownMenuSeparator />
    <DropdownMenuItem @click="handleLogout" class="cursor-pointer flex items-center gap-2">
        <LogOut class="h-4 w-4" />
        <span>Log out</span>
    </DropdownMenuItem>
</template>
