<script setup lang="ts">
import FormLabel from './FormLabel.vue'

withDefaults(defineProps<{
  id?: string
  label?: string
  placeholder?: string
  variant?: 'rounded' | 'outlined'
  maxlength?: number
}>(), {
  id: 'article-search',
  label: 'Search articles',
  placeholder: 'Search articles...',
  variant: 'rounded',
})

const model = defineModel<string>()
</script>

<template>
  <div class="w-full">
    <FormLabel :for="id" variant="hidden">{{ label }}</FormLabel>
    <input
      :id="id"
      v-model="model"
      type="search"
      :placeholder="placeholder"
      :maxlength="maxlength"
      class="w-full border border-gray-200 text-sm placeholder:text-gray-500 focus:ring-2 focus:ring-blue-500 focus:outline-none"
      :class="variant === 'outlined' ? 'rounded-lg bg-white px-4 py-2.5 focus:border-blue-500' : 'rounded-full bg-gray-100 px-5 py-2'"
    >
  </div>
</template>
