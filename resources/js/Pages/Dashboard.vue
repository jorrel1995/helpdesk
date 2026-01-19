<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden bg-white shadow-sm sm:rounded-lg"
                >
                    <div class="p-6 text-gray-900">
                        You're logged in!
                        <ul class="list-disc pl-6">
                            <li>
                                <a href="https://github.com/laravel/framework/issues" target="_blank" class="text-blue-500 hover:text-blue-700 underline">Report a bug</a>
                            </li>
                            <li>
                                <a href="https://laracasts.com" target="_blank" class="text-blue-500 hover:text-blue-700 underline">Laracasts</a>
                            </li>
                            <li>
                                <a href="https://laravel-news.com/" target="_blank" class="text-blue-500 hover:text-blue-700 underline">Laravel News</a>
                            </li>
                            <li>
                                <a href="https://blog.laravel.com" target="_blank" class="text-blue-500 hover:text-blue-700 underline">Laravel Blog</a>
                            </li>
                            <li>
                                <a href="https://github.com/sponsors/nunomaduro" target="_blank" class="text-blue-500 hover:text-blue-700 underline">Support Laravel</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
