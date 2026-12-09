<script setup lang="ts">
withDefaults(defineProps<{
  for?: string
  required?: boolean
  variant?: 'block' | 'inline' | 'hidden'
}>(), {
  required: false,
  variant: 'block',
})
</script>

<template>
  <label
    :for="$props.for"
    :class="{
      'mb-2 block text-sm font-semibold text-gray-700': variant === 'block',
      'flex items-center gap-2 text-sm text-gray-600': variant === 'inline',
      'sr-only': variant === 'hidden',
    }"
  >
    <slot />
    <span v-if="required" aria-hidden="true" class="ml-1 text-red-500">*</span>
  </label>
</template>
