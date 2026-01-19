<template>
    <Link :href="route('task.index')" class="text-blue-600 hover:underline">View Tasks</Link>
    <br />
    <Link :href="route('task.create')" class="text-blue-600 hover:underline">Create New Task</Link>
  <div class="max-w-4xl mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6">All tasks</h1>

    <div v-if="tasks.length === 0" class="text-gray-600">No tasks submitted yet.</div>

    <ul class="space-y-4">
      <li v-for="task in tasks" :key="task.id" class="border p-4 rounded shadow">
        <Link :href="route('task.show', task.id)" class="text-blue-600 hover:underline">
            {{ task.subject }}
          </Link>   
        <p class="text-gray-700">{{ task.message }}</p>
        <p class="text-sm text-gray-500 mt-2">Submitted: {{ formatDate(task.created_at) }}</p>
      </li>
    </ul>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
defineProps({
  tasks: Array
})

function formatDate(dateStr) {
  const options = { year: 'numeric', month: 'short', day: 'numeric' };
  return new Date(dateStr).toLocaleDateString(undefined, options);
}
</script>
