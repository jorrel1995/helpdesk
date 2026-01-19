<template>
    <div class="max-w-xl mx-auto p-4">
      <h1 class="text-2xl font-bold mb-4">Submit a Task</h1>
  
      <form @submit.prevent="submit">
        <div class="mb-4">
          <label class="block font-medium">Subject</label>
          <input v-model="form.subject" type="text" class="w-full border rounded p-2" />
          <div v-if="form.errors.subject" class="text-red-600 text-sm">{{ form.errors.subject }}</div>
        </div>
  
        <div class="mb-4">
          <label class="block font-medium">Message</label>
          <textarea v-model="form.message" class="w-full border rounded p-2"></textarea>
          <div v-if="form.errors.message" class="text-red-600 text-sm">{{ form.errors.message }}</div>
        </div>

        <div class="mb-4">
          <label class="block font-medium">Status</label>
          <select v-model="form.status" class="w-full border rounded p-2">
            <option value="" disabled selected >Please select a status</option>
            <option value="open">Open</option>
            <option value="in_progress">In Progress</option>
            <option value="completed">Completed</option>
          </select>
          <div v-if="form.errors.status" class="text-red-600 text-sm">{{ form.errors.status }}</div>
        </div>

        <div class="mb-4">
          <label class="block font-medium">Priority</label>
          <select v-model="form.priority" class="w-full border rounded p-2">
            <option value="" disabled selected>Please select a priority</option>
            <option value="low">Low</option>
            <option value="medium">Medium</option>
            <option value="high">High</option>
          </select>
          <div v-if="form.errors.priority" class="text-red-600 text-sm">{{ form.errors.priority }}</div>
        </div>

        <div class="mb-4">
          <label class="block font-medium">Error Image</label>
          <input @change="handleImageChange" type="file" class="w-full border rounded p-2" />
          <div v-if="form.errors.image" class="text-red-600 text-sm">{{ form.errors.image }}</div>
        </div>

  
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Submit</button>
        <button @click="goBack" type="button" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">Back to Listing</button>
  
        <p v-if="$page.props.flash.success" class="text-green-600 mt-4">
          {{ $page.props.flash.success }}
        </p>
      </form>
    </div>
  </template>
  
  <script setup>
  import { useForm } from '@inertiajs/vue3'
  import { router } from '@inertiajs/vue3';
  
  const form = useForm({
    subject: '',
    message: '',
  })

  const handleImageChange = (event) => {
    form.image = event.target.files[0];
  }

  const goBack = () => {
  router.visit(route('task.index'));
};
  
  const submit = () => {
    form.post(route('task.store'))
  }
  </script>
  