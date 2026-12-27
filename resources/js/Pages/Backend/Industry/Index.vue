<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ImageUpload from '@/Components/ImageUpload.vue';
import Field from '../Entity/EntityField.vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({ industries: Array });
const page = usePage();
const can = name => page.props.auth?.cmsRoutes?.includes(name) ?? false;
const editing = ref(null);
const form = useForm({ title: '', slug: '', is_active: false, image: null, remove_image: false });

function updateTitle(title) {
    const slugify = value => value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    if (!editing.value && (!form.slug || form.slug === slugify(form.title))) {
        form.slug = slugify(title);
    }
    form.title = title;
}

function reset() {
    editing.value = null;
    form.reset();
    form.clearErrors();
}

function edit(industry) {
    reset();
    editing.value = industry;
    form.title = industry.title;
    form.slug = industry.slug;
    form.is_active = industry.is_active;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function save() {
    const url = editing.value ? route('backend.industries.update', editing.value.id) : route('backend.industries.store');
    form.transform(data => editing.value ? { ...data, _method: 'put' } : data)
        .post(url, { forceFormData: true, preserveScroll: true, onSuccess: reset });
}

function remove(industry) {
    if (confirm('Delete ' + industry.title + ' and its page content?')) {
        router.delete(route('backend.industries.destroy', industry.id), {
            preserveScroll: true,
            onSuccess: () => { if (editing.value?.id === industry.id) reset(); },
        });
    }
}
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Industries" />
        <div class="p-4 md:p-8 space-y-6">
            <h1 class="text-xl font-semibold">Industries</h1>
            <form v-if="editing || can('backend.industries.store')" @submit.prevent="save" class="rounded-2xl bg-white p-6 space-y-4">
                <h2 class="font-semibold">{{ editing ? 'Edit industry' : 'Add industry' }}</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <Field :model-value="form.title" @update:model-value="updateTitle" label="Title" />
                    <Field v-model="form.slug" label="Slug" />
                </div>
                <label class="flex items-center gap-2"><input v-model="form.is_active" type="checkbox" class="rounded"> Active / published</label>
                <div>
                    <p class="text-sm mb-2">Listing image (optional)</p>
                    <ImageUpload v-model="form.image" :current-url="form.remove_image ? null : editing?.image_url" />
                    <button v-if="form.image || (editing?.image_url && !form.remove_image)" type="button"
                        @click="form.image = null; form.remove_image = true" class="mt-2 text-sm text-red-500">Remove image</button>
                </div>
                <ul v-if="Object.keys(form.errors).length" role="alert" class="text-sm text-red-600">
                    <li v-for="(message, field) in form.errors" :key="field">{{ message }}</li>
                </ul>
                <div class="flex justify-end gap-3">
                    <button type="button" @click="reset" class="px-4 py-2 rounded-xl bg-gray-100">{{ editing ? 'Cancel' : 'Reset' }}</button>
                    <button :disabled="form.processing" class="px-5 py-2 rounded-xl bg-blue-600 text-white disabled:opacity-50">{{ form.processing ? 'Saving…' : 'Save industry' }}</button>
                </div>
            </form>
            <div class="overflow-x-auto rounded-2xl bg-white">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50"><tr><th class="p-4">Industry</th><th class="p-4">Status</th><th class="p-4">Actions</th></tr></thead>
                    <tbody>
                        <tr v-for="industry in industries" :key="industry.id" class="border-t">
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <img v-if="industry.image_url" :src="industry.image_url" alt="" class="w-12 h-12 rounded-lg object-cover">
                                    <div>
                                        <p class="font-semibold">{{ industry.title }}</p>
                                        <a v-if="industry.is_active" :href="industry.url" target="_blank" rel="noopener" class="text-blue-600">{{ industry.url }}</a>
                                        <span v-else class="text-gray-500">{{ industry.url }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4">{{ industry.is_active ? 'Published' : 'Draft' }}</td>
                            <td class="p-4">
                                <div class="flex flex-wrap gap-4">
                                    <button v-if="can('backend.industries.update')" @click="edit(industry)" class="text-blue-600">Edit</button>
                                    <Link v-if="can('backend.industries.page') && can('backend.pages.edit')" :href="route('backend.industries.page', industry.id)"
                                        method="post" as="button" class="text-blue-600">Manage Page Content</Link>
                                    <button v-if="can('backend.industries.destroy')" @click="remove(industry)" class="text-red-500">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!industries.length"><td colspan="3" class="p-6 text-gray-500">No industries yet.</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
