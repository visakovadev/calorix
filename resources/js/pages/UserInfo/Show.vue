<script setup>

const props = defineProps({
  userInfo: { type: Object, default: () => ({}) }
});

</script>

<template>
 
  <section class="space-y-6">
    <h1 class="text-xl font-semibold">Профиль пользователя</h1>
    <pre class="text-sm bg-gray-100 p-3 rounded">{{ props.userInfo }}</pre>
  
  </section>
 
</template>