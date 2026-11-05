<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { toast } from 'vue3-toastify';

const props = defineProps({ redirects: Object, search: String });
const searchTerm = ref(props.search);
const editingId = ref(null);
const form = useForm({ source_path: '', destination: '', status_code: 301, is_active: true });
const deletion = useForm({});
function reset() { editingId.value = null; form.reset(); form.clearErrors(); }
function edit(item) {
    reset();
    editingId.value = item.id;
    for (const key of ['source_path', 'destination', 'status_code', 'is_active']) form[key] = item[key];
    document.getElementById('source-path')?.focus();
}
function save() {
    const options = { preserveScroll: true, onSuccess: () => { reset(); toast.success('Redirect saved.'); } };
    if (editingId.value) form.put(route('backend.url-redirects.update', editingId.value), options);
    else form.post(route('backend.url-redirects.store'), options);
}
function remove(item) {
    if (!window.confirm(`Delete redirect for ${item.source_path}?`)) return;
    deletion.delete(route('backend.url-redirects.destroy', item.id), {
        preserveScroll: true, onSuccess: () => { if (editingId.value === item.id) reset(); toast.success('Redirect deleted.'); },
    });
}
function search() { router.get(route('backend.url-redirects.index'), { search: searchTerm.value }, { preserveState: true }); }
</script>

<template>
    <AuthenticatedLayout>
        <Head title="URL Redirects" />
        <div class="p-4 md:p-8 space-y-6">
            <div><h1 class="text-xl font-semibold text-gray-800">URL Redirects</h1><p class="text-sm text-gray-500">Send visitors from an old website URL to its replacement.</p></div>
            <form @submit.prevent="save" class="bg-white rounded-2xl p-6 shadow-sm space-y-4">
                <h2 class="font-semibold">{{ editingId ? 'Edit redirect' : 'Add redirect' }}</h2>
                <fieldset :disabled="form.processing || deletion.processing" class="grid gap-4 md:grid-cols-2 min-w-0">
                    <div>
                        <label for="source-path" class="block text-sm mb-2">Old URL / path</label>
                        <input id="source-path" v-model="form.source_path" required maxlength="700" placeholder="/old-security-page" class="w-full border-gray-200 rounded-xl" />
                        <p class="text-xs text-gray-500 mt-2">Exact path or this website’s full URL. Query strings and fragments are not matched. Trailing slashes are ignored.</p>
                        <InputError :message="form.errors.source_path" />
                    </div>
                    <div>
                        <label for="destination" class="block text-sm mb-2">New URL / path</label>
                        <input id="destination" v-model="form.destination" required maxlength="2048" placeholder="/gage-security" class="w-full border-gray-200 rounded-xl" />
                        <p class="text-xs text-gray-500 mt-2">Use /page or https://example.com/page. Incoming query parameters are preserved; destination values take priority.</p>
                        <InputError :message="form.errors.destination" />
                    </div>
                    <div><label for="redirect-type" class="block text-sm mb-2">Redirect type</label>
                        <select id="redirect-type" v-model="form.status_code" class="w-full border-gray-200 rounded-xl"><option :value="301">301 — Permanent</option><option :value="302">302 — Temporary</option></select>
                        <InputError :message="form.errors.status_code" />
                    </div>
                    <div class="flex flex-col justify-center"><label class="flex items-center gap-2"><input type="checkbox" v-model="form.is_active" class="rounded text-blue-600" />Active</label><InputError :message="form.errors.is_active" /></div>
                    <div class="md:col-span-2 flex justify-end gap-3">
                        <button v-if="editingId" type="button" @click="reset" class="px-5 py-3 rounded-xl border">Cancel</button>
                        <button type="submit" class="px-6 py-3 rounded-xl bg-blue-600 text-white disabled:opacity-50" :disabled="form.processing">{{ form.processing ? 'Saving...' : 'Save Redirect' }}</button>
                    </div>
                </fieldset>
            </form>
            <section class="bg-white rounded-2xl p-6 shadow-sm space-y-4">
                <form @submit.prevent="search" class="flex gap-3"><label for="redirect-search" class="sr-only">Search redirects</label><input id="redirect-search" v-model="searchTerm" placeholder="Search old or new URL" class="min-w-0 flex-1 border-gray-200 rounded-xl" /><button class="px-4 py-2 bg-gray-100 rounded-xl">Search</button></form>
                <div class="overflow-x-auto"><table class="w-full text-sm text-left">
                    <thead><tr class="border-b"><th class="p-3">Old path</th><th class="p-3">Destination</th><th class="p-3">Type</th><th class="p-3">Status</th><th class="p-3">Actions</th></tr></thead>
                    <tbody><tr v-for="item in redirects.data" :key="item.id" class="border-b">
                        <td class="p-3 break-all min-w-[160px]">{{ item.source_path }}</td>
                        <td class="p-3 break-all min-w-[200px]">{{ item.destination }}<p v-if="item.has_chain" class="text-amber-700 mt-1">This destination redirects again. Use its final URL to avoid an extra hop.</p></td>
                        <td class="p-3">{{ item.status_code }}</td><td class="p-3">{{ item.is_active ? 'Active' : 'Disabled' }}</td>
                        <td class="p-3"><div class="flex gap-3"><button @click="edit(item)" :disabled="form.processing || deletion.processing" class="text-blue-600">Edit</button><button @click="remove(item)" :disabled="form.processing || deletion.processing" class="text-red-600">Delete</button></div></td>
                    </tr><tr v-if="!redirects.data.length"><td colspan="5" class="p-6 text-center text-gray-500">No redirects found.</td></tr></tbody>
                </table></div>
                <div class="flex items-center justify-between text-sm"><span>{{ redirects.total }} redirects</span><div class="flex gap-4"><Link v-if="redirects.prev_page_url" :href="redirects.prev_page_url">Previous</Link><span>Page {{ redirects.current_page }} of {{ redirects.last_page }}</span><Link v-if="redirects.next_page_url" :href="redirects.next_page_url">Next</Link></div></div>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
