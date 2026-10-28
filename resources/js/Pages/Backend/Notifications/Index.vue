<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

defineProps({ notifications: Object });
const markAllAsRead = () => router.patch(route('backend.notifications.read-all'), {}, { preserveScroll: true });
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Notifications" />
        <div class="p-4 md:p-8 space-y-6">
            <div class="flex items-center justify-between gap-4">
                <h1 class="text-xl font-semibold">Notifications</h1>
                <button type="button" @click="markAllAsRead" class="text-indigo-600">Mark all read</button>
            </div>
            <section class="bg-white rounded-2xl overflow-hidden">
                <Link v-for="notification in notifications.data" :key="notification.id"
                    :href="route('backend.notifications.open', notification.id)" method="post" as="button"
                    class="block w-full text-left p-5 border-b hover:bg-gray-50"
                    :class="{ 'bg-indigo-50': !notification.read_at }">
                    <div class="flex items-center gap-2">
                        <span v-if="!notification.read_at" class="w-2 h-2 rounded-full bg-indigo-600" aria-label="Unread"></span>
                        <h2 class="font-semibold">{{ notification.data.title }}</h2>
                    </div>
                    <p class="text-sm text-gray-600 mt-1">{{ notification.data.message }}</p>
                    <time class="text-xs text-gray-500" :datetime="notification.created_at">{{ new Date(notification.created_at).toLocaleString() }}</time>
                </Link>
                <p v-if="!notifications.data.length" class="p-8 text-gray-500">No notifications yet.</p>
            </section>
            <nav class="flex gap-4" aria-label="Notification pages">
                <Link v-if="notifications.prev_page_url" :href="notifications.prev_page_url">Previous</Link>
                <span>Page {{ notifications.current_page }} of {{ notifications.last_page }}</span>
                <Link v-if="notifications.next_page_url" :href="notifications.next_page_url">Next</Link>
            </nav>
        </div>
    </AuthenticatedLayout>
</template>
