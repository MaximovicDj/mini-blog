<script setup lang="ts">
defineProps<{ id: string; title: string }>()
</script>

<template>
  <div class="mb-7 border-b border-gray-200">
    <h2 :id="id" class="pb-4 text-2xl font-bold">{{ title }}</h2>
    <div class="h-1 w-20 bg-blue-600" aria-hidden="true"></div>
  </div>
</template>
