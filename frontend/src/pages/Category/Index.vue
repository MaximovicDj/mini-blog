<script setup lang="ts">
import { RouterLink } from 'vue-router'
import SvgIcon from '@/components/ui/SvgIcon.vue'
import SearchInput from '@/components/ui/SearchInput.vue'
import Pagination from '@/components/ui/Pagination.vue'
import { useCategories } from '@/composables/category/useCategories'

const {
  categories,
  isLoading,
  search,
  isSearchPending,
  errorMessage,
  pagination,
  changePage,
  fetchCategories,
  truncateDescription,
} = useCategories()
</script>

<template>
  <section aria-labelledby="categories-heading">
    <h1 id="categories-heading" class="text-2xl font-extrabold text-gray-900">Categories</h1>
    <p class="mt-2 text-sm text-gray-500">Manage your blog categories.</p>

    <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
      <SearchInput
        v-model="search"
        id="category-search"
        label="Search categories"
        placeholder="Search categories..."
        variant="outlined"
        :maxlength="255"
        class="sm:w-72"
      />
      <RouterLink :to="{ name: 'categories.create' }" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-blue-700">
        <SvgIcon icon="plus" class="h-4 w-4" />
        Create new
      </RouterLink>
    </div>

    <div class="mt-4 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
      <div class="overflow-x-auto">
        <table :aria-busy="isLoading" class="w-full min-w-160 text-left text-sm">
          <caption class="sr-only">Blog categories</caption>
          <thead class="border-b border-gray-200 bg-gray-50 text-xs font-semibold tracking-wide text-gray-500 uppercase">
            <tr>
              <th scope="col" class="px-6 py-4">Name</th>
              <th scope="col" class="w-1/2 px-6 py-4">Description</th>
              <th scope="col" class="px-6 py-4 whitespace-nowrap">Created at</th>
              <th scope="col" class="px-6 py-4 text-right">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            <tr v-if="isLoading">
              <td colspan="4" class="px-6 py-16 text-center text-gray-500"><span role="status">Loading categories...</span></td>
            </tr>
            <tr v-else-if="errorMessage">
              <td colspan="4" class="px-6 py-16 text-center">
                <p role="alert" class="text-red-600">{{ errorMessage }}</p>
                <button type="button" class="mt-3 font-semibold text-blue-600 hover:text-blue-700" @click="fetchCategories()">Try again</button>
              </td>
            </tr>
            <tr v-else-if="categories.length === 0">
              <td colspan="4" class="px-6 py-16 text-center text-gray-500">{{ search.trim() ? 'No categories match your search.' : 'No categories yet.' }}</td>
            </tr>
            <tr v-for="category in isLoading || errorMessage ? [] : categories" :key="category.id" class="transition-colors hover:bg-gray-50">
              <th scope="row" class="max-w-64 px-6 py-5 font-semibold wrap-break-word text-gray-900">{{ category.name }}</th>
              <td class="px-6 py-5 leading-relaxed wrap-break-word text-gray-600">{{ truncateDescription(category.description) }}</td>
              <td class="px-6 py-5 whitespace-nowrap text-gray-500">{{ category.created_at ?? '—' }}</td>
              <td class="px-6 py-5">
                <div class="flex justify-end gap-4">
                  <button type="button" disabled :aria-label="`Edit ${category.name}`" class="font-medium text-blue-600 disabled:cursor-not-allowed disabled:opacity-50">Edit</button>
                  <button type="button" disabled :aria-label="`Delete ${category.name}`" class="font-medium text-red-600 disabled:cursor-not-allowed disabled:opacity-50">Delete</button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      <Pagination v-if="pagination" :meta="pagination" :disabled="isLoading || isSearchPending" @page-change="changePage" />
    </div>
  </section>
</template>
