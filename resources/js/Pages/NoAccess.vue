<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
</script>

<template>
    <AuthenticatedLayout>
        <div class="rounded-xl bg-white p-6">
            <h1 class="text-xl font-semibold">No CMS pages available</h1>
            <p class="mt-2 text-gray-600">Ask your administrator to assign a role with view access.</p>
        </div>
    </AuthenticatedLayout>
</template>
