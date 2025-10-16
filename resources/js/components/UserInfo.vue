<script setup>
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { useInitials } from '@/composables/useInitials';
import { computed } from 'vue';

const props = defineProps({
    user: {
        type: Object,
        required: true
    },
    showEmail: {
        type: Boolean,
        default: false
    }
});

const initials = computed(() => useInitials(props.user.name));
</script>

<template>
    <div class="flex items-center gap-3">
        <Avatar class="size-8">
            <AvatarImage
                :src="props.user.profile_photo_url || '/default.png'"
                :alt="props.user.name || 'avatar'"
            />
            <AvatarFallback>{{ initials }}</AvatarFallback>
        </Avatar>
        <div class="flex flex-col">
            <span class="text-sm font-medium">{{ props.user.name }}</span>
            <span v-if="props.showEmail" class="text-xs text-muted-foreground">
                {{ props.user.email }}
            </span>
        </div>
    </div>
</template>


