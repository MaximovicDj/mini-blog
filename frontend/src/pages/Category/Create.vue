<script setup lang="ts">
import { RouterLink } from 'vue-router'
import { nextTick, useTemplateRef } from 'vue'
import FormField from '@/components/ui/FormField.vue'
import FormLabel from '@/components/ui/FormLabel.vue'
import { useCreateCategory } from '@/composables/category/useCreateCategory'

const { form, errors, errorMessage, successMessage, isSubmitting, submit } = useCreateCategory()
const nameField = useTemplateRef<InstanceType<typeof FormField>>('nameField')

async function onSubmit(event: Event): Promise<void> {
  const createAnother = (event as SubmitEvent).submitter?.getAttribute('value') === 'another'
  const saved = await submit(createAnother)
  if (saved && createAnother) {
    await nextTick()
    nameField.value?.focus()
  }
}
</script>

<template>
  <section aria-labelledby="create-category-heading" class="max-w-3xl">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h1 id="create-category-heading" class="text-2xl font-extrabold text-gray-900">Create category</h1>
        <p class="mt-2 text-sm text-gray-500">Add a category to organize your blog posts.</p>
      </div>
      <RouterLink :to="{ name: 'categories.index' }" class="shrink-0 self-start rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50 sm:self-auto">Back to categories</RouterLink>
    </div>

    <form novalidate :aria-busy="isSubmitting" class="mt-7 rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8" @submit.prevent="onSubmit">
      <p v-if="errorMessage" role="alert" class="mb-6 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ errorMessage }}</p>
      <p v-if="successMessage" role="status" class="mb-6 rounded-lg bg-green-50 p-3 text-sm text-green-700">{{ successMessage }}</p>

      <fieldset :disabled="isSubmitting" class="flex flex-col gap-6">
        <FormField
          ref="nameField"
          id="category-name"
          v-model="form.name"
          name="name"
          label="Name"
          placeholder="Category name"
          :error="errors.name"
          required
        />

        <div>
          <FormLabel for="category-description">Description</FormLabel>
          <textarea
            id="category-description"
            v-model="form.description"
            name="description"
            rows="5"
            placeholder="Describe this category (optional)"
            :aria-invalid="errors.description?.length ? true : undefined"
            :aria-describedby="errors.description?.length ? 'category-description-error' : undefined"
            class="block w-full resize-y rounded-lg border bg-gray-50 px-4 py-3 text-sm text-gray-900 placeholder:text-gray-500 focus:bg-white focus:ring-2 focus:outline-none disabled:opacity-60"
            :class="errors.description?.length ? 'border-red-500 focus:border-red-500 focus:ring-red-500/20' : 'border-gray-200 focus:border-blue-500 focus:ring-blue-500/20'"
          />
          <ul v-if="errors.description?.length" id="category-description-error" role="alert" class="mt-2 flex flex-col gap-1 text-sm text-red-600">
            <li v-for="(message, index) in errors.description" :key="index">{{ message }}</li>
          </ul>
        </div>

        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
          <div class="flex items-start gap-3">
            <input
              id="category-active"
              v-model="form.is_active"
              type="checkbox"
              name="is_active"
              :aria-invalid="errors.is_active?.length ? true : undefined"
              :aria-describedby="errors.is_active?.length ? 'category-active-hint category-active-error' : 'category-active-hint'"
              class="mt-0.5 h-4 w-4 shrink-0 rounded border-gray-300 accent-blue-600"
            >
            <div>
              <FormLabel for="category-active">Active category</FormLabel>
              <p id="category-active-hint" class="text-sm leading-relaxed text-gray-500">Checked categories are active. Uncheck to create an inactive category.</p>
            </div>
          </div>
          <ul v-if="errors.is_active?.length" id="category-active-error" role="alert" class="mt-2 flex flex-col gap-1 text-sm text-red-600">
            <li v-for="(message, index) in errors.is_active" :key="index">{{ message }}</li>
          </ul>
        </div>

        <div class="flex flex-wrap items-center justify-end gap-4 border-t border-gray-200 pt-6">
          <RouterLink v-if="!isSubmitting" :to="{ name: 'categories.index' }" class="rounded-lg px-4 py-3 text-sm font-semibold text-gray-600 hover:bg-gray-50">Cancel</RouterLink>
          <button type="submit" name="action" value="another" class="rounded-lg border border-blue-600 px-5 py-3 text-sm font-semibold text-blue-600 transition-colors hover:bg-blue-50 disabled:cursor-wait disabled:opacity-60">Create another</button>
          <button type="submit" class="rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-blue-700 disabled:cursor-wait disabled:opacity-60">
            {{ isSubmitting ? 'Creating category…' : 'Create category' }}
          </button>
        </div>
      </fieldset>
    </form>
  </section>
</template>
