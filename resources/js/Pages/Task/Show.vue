<template>
  <div class="max-w-3xl mx-auto p-6">
    <h1 class="text-3xl font-bold mb-4">Task Details</h1>

    <div class="bg-white p-6 border rounded shadow">
      <h2 class="text-xl font-semibold mb-2">{{ task.subject }}</h2>
      <p class="text-gray-700 whitespace-pre-wrap">{{ task.message }}</p>
      <p class="text-sm text-gray-500 mt-4">Submitted: {{ formatDate(task.created_at) }}</p>
    </div>

    <Link
      :href="route('task.index')"
      class="mt-6 inline-block bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300"
    >
      ← Back to Task List
    </Link>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({
  task: Object
})

function formatDate(dateStr) {
  const options = { year: 'numeric', month: 'short', day: 'numeric' };
  return new Date(dateStr).toLocaleDateString(undefined, options);
}
</script>
