<script setup lang="ts">
import { computed, ref, useId, useTemplateRef } from 'vue'
import type { FieldError } from '@/types/forms'

defineOptions({ inheritAttrs: false })

const props = withDefaults(defineProps<{
  id?: string
  name?: string
  label: string
  type?: 'text' | 'email' | 'password' | 'number' | 'tel' | 'url' | 'search' | 'date' | 'time' | 'datetime-local'
  autocomplete?: string
  placeholder?: string
  required?: boolean
  disabled?: boolean
  readonly?: boolean
  hint?: string
  error?: FieldError
}>(), {
  type: 'text',
  required: false,
  disabled: false,
  readonly: false,
})

const model = defineModel<string | number>()
const errorMessages = computed(() => {
  const messages = Array.isArray(props.error) ? props.error : [props.error]
  return messages.filter((message): message is string => Boolean(message))
})
const hasError = computed(() => errorMessages.value.length > 0)
const generatedId = useId()
const fieldId = computed(() => props.id ?? `field-${generatedId}`)
const passwordVisible = ref(false)
const inputType = computed(() => props.type === 'password' && passwordVisible.value ? 'text' : props.type)
const input = useTemplateRef<HTMLInputElement>('input')

defineExpose({ focus: () => input.value?.focus() })
</script>

<template>
  <div>
    <label :for="fieldId" class="mb-2 block text-sm font-semibold text-gray-700">
      {{ label }}
      <span v-if="required" aria-hidden="true" class="ml-1 text-red-500">*</span>
    </label>
    <div class="relative">
      <input
        v-bind="$attrs"
        :id="fieldId"
        ref="input"
        v-model="model"
        :name="name"
        :type="inputType"
        :autocomplete="autocomplete"
        :placeholder="placeholder"
        :required="required"
        :disabled="disabled"
        :readonly="readonly"
        :aria-invalid="hasError ? true : undefined"
        :aria-describedby="[$attrs['aria-describedby'], hint ? `${fieldId}-hint` : undefined, hasError ? `${fieldId}-error` : undefined].filter(Boolean).join(' ') || undefined"
        class="block w-full rounded-lg border bg-gray-50 px-4 py-3 text-sm text-gray-900 placeholder:text-gray-500 focus:bg-white focus:ring-2 focus:outline-none disabled:cursor-not-allowed disabled:opacity-60"
        :class="[
          hasError ? 'border-red-500 focus:border-red-500 focus:ring-red-500/20' : 'border-gray-200 focus:border-blue-500 focus:ring-blue-500/20',
          type === 'password' ? 'pr-12' : '',
        ]"
      >
      <button
        v-if="type === 'password'"
        type="button"
        :disabled="disabled"
        :aria-label="passwordVisible ? 'Hide password' : 'Show password'"
        :aria-pressed="passwordVisible"
        :aria-controls="fieldId"
        class="absolute inset-y-0 right-0 flex w-12 items-center justify-center rounded-r-lg text-gray-500 enabled:hover:text-blue-600 disabled:cursor-not-allowed disabled:opacity-60"
        @click="passwordVisible = !passwordVisible"
      >
        <svg v-if="passwordVisible" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="h-5 w-5">
          <path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.8 5.2A11 11 0 0 1 12 5c5.5 0 9 7 9 7a16 16 0 0 1-3.2 4.1M6.2 6.2A18 18 0 0 0 3 12s3.5 7 9 7a10 10 0 0 0 4.2-.9" />
        </svg>
        <svg v-else aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="h-5 w-5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3 12s3.5-7 9-7 9 7 9 7-3.5 7-9 7-9-7-9-7Z" />
          <circle cx="12" cy="12" r="3" />
        </svg>
      </button>
    </div>
    <p v-if="hint" :id="`${fieldId}-hint`" class="mt-2 text-xs text-gray-500">{{ hint }}</p>
    <ul v-if="hasError" :id="`${fieldId}-error`" role="alert" class="mt-2 flex flex-col gap-1 text-sm text-red-600">
      <li v-for="(message, index) in errorMessages" :key="index">{{ message }}</li>
    </ul>
  </div>
</template>
