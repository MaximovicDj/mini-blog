<script setup lang="ts">
import SvgIcon from '@/components/ui/SvgIcon.vue'
import { computed, ref, useId, useTemplateRef } from 'vue'
import type { FieldError } from '@/types/forms'
import FormLabel from './FormLabel.vue'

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
    <FormLabel :for="fieldId" :required="required">
      {{ label }}
    </FormLabel>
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
        <SvgIcon :icon="passwordVisible ? 'eye-off' : 'eye'" class="h-5 w-5" />
      </button>
    </div>
    <p v-if="hint" :id="`${fieldId}-hint`" class="mt-2 text-xs text-gray-500">{{ hint }}</p>
    <ul v-if="hasError" :id="`${fieldId}-error`" role="alert" class="mt-2 flex flex-col gap-1 text-sm text-red-600">
      <li v-for="(message, index) in errorMessages" :key="index">{{ message }}</li>
    </ul>
  </div>
</template>
