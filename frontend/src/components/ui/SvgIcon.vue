<script setup lang="ts">
defineProps<{
  icon: 'chevron-down' | 'logout' | 'dashboard' | 'categories' | 'eye-off' | 'eye' | 'plus' | 'edit-pencil'
}>()
</script>

<template>
  <svg
    aria-hidden="true"
    focusable="false"
    :viewBox="icon === 'chevron-down' || icon === 'plus' ? '0 0 20 20' : '0 0 24 24'"
    fill="none"
    stroke="currentColor"
    stroke-width="1.5"
    stroke-linecap="round"
    stroke-linejoin="round"
  >
    <path v-if="icon === 'chevron-down'" d="m5 7.5 5 5 5-5" />
    <path v-else-if="icon === 'logout'" d="M9 5H5v14h4m6-12 5 5-5 5m-6-5h11" />
    <path v-else-if="icon === 'dashboard'" d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z" />
    <path v-else-if="icon === 'categories'" d="M3 7h7l2 2h9v11H3zM3 7V4h7l2 3" />
    <path v-else-if="icon === 'eye-off'" d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.8 5.2A11 11 0 0 1 12 5c5.5 0 9 7 9 7a16 16 0 0 1-3.2 4.1M6.2 6.2A18 18 0 0 0 3 12s3.5 7 9 7a10 10 0 0 0 4.2-.9" />
    <template v-else-if="icon === 'eye'">
      <path d="M3 12s3.5-7 9-7 9 7 9 7-3.5 7-9 7-9-7-9-7Z" />
      <circle cx="12" cy="12" r="3" />
    </template>
    <path v-else-if="icon === 'plus'" d="M10 4v12M4 10h12" />
    <path v-else-if="icon === 'edit-pencil'" d="m16 4 4 4M4 16 16 4a2.8 2.8 0 0 1 4 4L8 20l-5 1 1-5Z" />
  </svg>
</template>
