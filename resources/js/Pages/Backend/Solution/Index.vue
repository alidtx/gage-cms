<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ImageUpload from '@/Components/ImageUpload.vue';
import Field from '../Entity/EntityField.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
const props = defineProps({ solutions: Array });
const editing = ref(null);
const imageUrl = ref(null);
const form = useForm({ title: '', slug: '', short_description: '', sort_order: 0, is_active: false, image: null, remove_image: false });
watch(() => form.title, title => { if (!editing.value) form.slug = title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, ''); });
function edit(solution) {
    editing.value = solution.id;
    for (const key of ['title', 'slug', 'short_description', 'sort_order', 'is_active']) form[key] = solution[key] ?? '';
    form.image = null; form.remove_image = false; imageUrl.value = solution.image_url;
    form.clearErrors(); window.scrollTo({ top: 0, behavior: 'smooth' });
}
function reset() { editing.value = null; imageUrl.value = null; form.reset(); form.clearErrors(); }
function save() {
    form.transform(data => ({ ...data, _method: editing.value ? 'put' : 'post' })).post(editing.value ? route('backend.solutions.update', editing.value) : route('backend.solutions.store'), { forceFormData: true, preserveScroll: true, onSuccess: reset });
}
function remove(solution) {
    if (confirm('Remove ' + solution.title + ' from the website?')) router.delete(route('backend.solutions.destroy', solution.id));
}
</script>
<template>
<AuthenticatedLayout>
    <Head title="Industries" />
    <div class="p-4 md:p-8 space-y-6">
        <div><h1 class="text-xl font-semibold">Industries</h1><p class="text-sm text-gray-500">Each industry has its own URL and page content. New industries start with a copy of the existing content.</p></div>
        <form @submit.prevent="save" class="rounded-2xl bg-white p-6 space-y-4">
            <h2 class="font-semibold">{{ editing ? 'Edit industry' : 'Add industry' }}</h2>
            <div class="grid gap-4 sm:grid-cols-2"><Field v-model="form.title" label="Title" /><Field v-model="form.slug" label="Slug" /></div>
            <Field v-model="form.short_description" label="Short description (up to 500 characters)" multiline />
            <div class="grid gap-4 sm:grid-cols-2"><Field v-model="form.sort_order" label="Sort order" type="number" /><label class="flex items-center gap-2"><input v-model="form.is_active" type="checkbox" class="rounded"> Active / published</label></div>
            <div><p class="text-sm mb-2">Listing image (optional)</p><ImageUpload v-model="form.image" :current-url="form.remove_image ? null : imageUrl" /><button v-if="imageUrl || form.image" type="button" @click="form.image = null; form.remove_image = true" class="mt-2 text-sm text-red-500">Remove image</button></div>
            <ul v-if="Object.keys(form.errors).length" role="alert" class="text-sm text-red-600"><li v-for="(error, field) in form.errors" :key="field">{{ error }}</li></ul>
            <div class="flex justify-end gap-3"><button type="button" @click="reset" class="px-4 py-2 rounded-xl bg-gray-100">{{ editing ? 'Cancel' : 'Reset' }}</button><button :disabled="form.processing" class="px-5 py-2 rounded-xl bg-blue-600 text-white disabled:opacity-50">{{ form.processing ? 'Saving…' : 'Save industry' }}</button></div>
        </form>
        <div class="rounded-2xl bg-white overflow-x-auto">
            <table class="w-full text-sm text-left"><thead class="bg-gray-50"><tr><th class="p-4">Order</th><th class="p-4">Industry</th><th class="p-4">Status</th><th class="p-4">Actions</th></tr></thead>
                <tbody><tr v-for="solution in solutions" :key="solution.id" class="border-t"><td class="p-4">{{ solution.sort_order }}</td><td class="p-4"><p class="font-semibold">{{ solution.title }}</p><a v-if="solution.is_active" :href="solution.url" target="_blank" rel="noopener" class="text-blue-600">{{ solution.url }}</a><span v-else class="text-gray-500">{{ solution.url }}</span></td><td class="p-4">{{ solution.is_active ? 'Published' : 'Draft' }}</td><td class="p-4"><div class="flex flex-wrap gap-4"><button @click="edit(solution)" class="text-blue-600">Edit</button><Link :href="route('backend.solutions.page', solution.id)" method="post" as="button" class="text-blue-600">Manage Page Content</Link><button @click="remove(solution)" class="text-red-500">Delete</button></div></td></tr><tr v-if="!solutions.length"><td colspan="4" class="p-6 text-gray-500">No industries yet.</td></tr></tbody>
            </table>
        </div>
    </div>
</AuthenticatedLayout>
</template>
