<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import SectionIcon from '../PageContent/SectionIcon.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import { toast } from 'vue3-toastify';
const props = defineProps({ services: Object, entities: Array, pages: Array, filters: Object });
const search = ref(props.filters?.search ?? '');
function filter() {
    router.get(route('backend.services.index'), { search: search.value }, { preserveState: true, preserveScroll: true });
}
const editing = ref(null);
const imageUrl = ref(null);
const iconEntry = ref({ icon: '', _icon: null });
const form = useForm({ is_active: true, title: '', slug: '', page_content_id: '', description: '', link: '', entity_id: '', icon: '' });
watch(() => form.title, title => { if (!editing.value) form.slug = title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, ''); });
function iconClasses(value) {
    const input = (value || '').trim();
    const match = input.match(/^<i\s+class=["']([^"']+)["']\s*>\s*<\/i>$/i);
    const classes = match ? match[1] : input;
    return /^(?:fa-solid|fa-regular|fa-brands|fas|far|fab|fa)\s+fa-[a-z0-9-]+(?:\s+fa-[a-z0-9-]+)*$/.test(classes) ? classes : '';
}
const deletion = useForm({});
const busy = computed(() => form.processing || deletion.processing);
function reset() { editing.value = null; imageUrl.value = null; iconEntry.value = { icon: '', _icon: null }; form.reset(); form.clearErrors(); }
function edit(service) {
    reset(); editing.value = service.id; imageUrl.value = service.icon_url;
    iconEntry.value = { icon: service.icon || service.icon_url || '', _icon: null };
    for (const key of ['is_active', 'title', 'slug', 'page_content_id', 'description', 'link', 'entity_id', 'icon']) form[key] = service[key] ?? '';
    document.getElementById('service-title')?.focus();
}
function save() {
    if (busy.value) return;
    form.transform(({ icon, ...data }) => ({
        ...data,
        ...(iconEntry.value._icon ? { icon: iconEntry.value._icon } : !iconEntry.value.icon ? { icon: null } : {}),
        ...(editing.value ? { _method: 'put' } : {}),
    }))
        .post(route(editing.value ? 'backend.services.update' : 'backend.services.store', editing.value || undefined), {
            forceFormData: true, preserveScroll: true,
            onSuccess: () => { reset(); toast.success('Service saved.'); },
            onError: () => toast.error('Please check the highlighted fields.'),
        });
}
function remove(service) {
    if (!window.confirm('Delete “' + service.title + '”?')) return;
    deletion.delete(route('backend.services.destroy', service.id), {
        preserveScroll: true,
        onSuccess: () => { if (editing.value === service.id) reset(); toast.success('Service deleted.'); },
        onError: () => toast.error('Unable to delete service.'),
    });
}
</script>
<template>
    <AuthenticatedLayout>

        <Head title="Service" />
        <div class="p-4 md:p-8 space-y-6">
            <div>
                <h1 class="text-xl font-semibold text-gray-800">Service Management</h1>
                <p class="text-sm text-gray-500">Create, update and manage services.</p>
            </div>
            <form @submit.prevent="save" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="font-semibold text-gray-800 mb-4">{{ editing ? 'Edit Service' : 'Add Service' }}</h2>
                <fieldset :disabled="busy" class="grid md:grid-cols-2 gap-4">
                    <label v-for="(label, key) in { title: 'Title' }" :key="key"
                        class="block text-sm font-medium text-gray-700">{{ label }}<input :id="'service-' + key"
                            v-model="form[key]" :required="key === 'title'" maxlength="255"
                            class="mt-2 w-full border-gray-200 rounded-xl" />
                        <InputError :message="form.errors[key]" />
                    </label>
                    <label class="block text-sm font-medium text-gray-700">Entity *<select required
                            v-model="form.entity_id" class="mt-2 w-full border-gray-200 rounded-xl">
                            <option value="" disabled>Select entity</option>
                            <option v-for="entity in entities" :key="entity.id" :value="entity.id">{{ entity.name }}
                            </option>
                        </select>
                        <InputError :message="form.errors.entity_id" />
                    </label>
                    <label class="block text-sm font-medium text-gray-700">Service slug<input v-model="form.slug" required class="mt-2 w-full border-gray-200 rounded-xl" /><InputError :message="form.errors.slug" /></label>
                    <label class="block text-sm font-medium text-gray-700">Custom page content<select v-model="form.page_content_id" class="mt-2 w-full border-gray-200 rounded-xl"><option value="">Use entity default</option><option v-for="page in pages" :key="page.id" :value="page.id">{{ page.name || page.page }}</option></select><InputError :message="form.errors.page_content_id" /><span class="text-xs text-gray-500">Inactive pages use the entity default. You can create a page after saving this service.</span></label>
                    <label class="md:col-span-2 block text-sm font-medium text-gray-700">Short description<textarea
                            v-model="form.description" maxlength="160" rows="4"
                            class="mt-2 w-full border-gray-200 rounded-xl"></textarea><span
                            class="text-xs text-gray-500">{{ (form.description || '').length }}/160 characters</span>
                        <InputError :message="form.errors.description" />
                    </label>
                    <div class="md:col-span-2">
                        <SectionIcon :entry="iconEntry" :current-url="imageUrl" :error="form.errors.icon" />
                    </div>
                    <div class="md:col-span-2">
                        <label class="flex items-center gap-2 text-sm font-medium text-gray-700"><input type="checkbox" v-model="form.is_active" class="rounded border-gray-300 text-blue-600" />Active</label>
                        <p class="mt-1 text-xs text-gray-500">Changing this status also activates or deactivates the linked page. Inactive services are hidden from the website.</p>
                        <InputError :message="form.errors.is_active" />
                    </div>
                </fieldset>
                <div class="mt-6 flex justify-end gap-3"><button v-if="editing" type="button" @click="reset"
                        :disabled="busy" class="px-5 py-2 rounded-xl bg-gray-100">Cancel</button><button
                        :disabled="busy" class="px-5 py-2 rounded-xl bg-blue-600 text-white disabled:opacity-50">{{
                            form.processing ? 'Saving...' : 'Save Service' }}</button></div>
            </form>
            <section class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-5 flex justify-between">
                    <h2 class="font-semibold text-gray-800">All Services</h2><span class="text-sm text-gray-500">{{
                        services.total }} services</span>
                </div>
                <form @submit.prevent="filter" class="p-4 border-t border-gray-100 flex flex-wrap gap-3">
                    <input v-model="search" aria-label="Search services" placeholder="Search services..." maxlength="255" class="flex-1 min-w-[180px] border-gray-200 rounded-xl text-sm" />
                    <button class="px-4 py-2 bg-gray-800 text-white rounded-xl text-sm"><i class="fas fa-filter mr-2" aria-hidden="true"></i>Filter</button>
                </form>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[700px] text-left">
                        <thead class="bg-gray-50 border-y border-gray-200 text-xs uppercase text-gray-600">
                            <tr>
                                <th v-for="label in ['Icon', 'Title', 'Entity', 'Short description', 'Status', 'Actions']"
                                    :key="label" class="px-5 py-3" scope="col">{{ label }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr v-for="service in services.data" :key="service.id">
                                <td class="px-5 py-4"><i v-if="iconClasses(service.icon)" :class="iconClasses(service.icon)" class="text-3xl" aria-hidden="true"></i><img v-else-if="service.icon_url" :src="service.icon_url"
                                        :alt="service.title" class="w-14 h-14 rounded-lg object-contain" /><span v-else
                                        class="text-gray-400">—</span></td>
                                <td class="px-5 py-4 text-gray-900">{{ service.title }}<a v-if="service.is_active && service.detail_url" :href="service.detail_url" target="_blank" rel="noopener" class="block text-xs text-blue-600 mt-1">View service</a><p class="text-xs text-gray-500">{{ service.page_active ? 'Custom content active' : 'Using entity default' }}</p></td>
                                <td class="px-5 py-4 text-sm text-gray-600">{{ service.entity?.name || '—' }}</td>
                                <td class="px-5 py-4 text-sm text-gray-600">{{ service.description || '—' }}</td>
                                <td class="px-5 py-4 text-sm" :class="service.is_active ? 'text-green-700' : 'text-gray-500'">{{ service.is_active ? 'Active' : 'Inactive' }}</td>
                                <td class="px-5 py-4 whitespace-nowrap"><Link v-if="service.page_content_id" :href="route('backend.pages.edit', service.page_content_id)" class="block text-blue-600 mb-2">Edit Page Content</Link><Link v-else-if="service.detail_url" :href="route('backend.services.page', service.id)" method="post" as="button" class="block text-blue-600 mb-2">Create Page Content</Link><button type="button" @click="edit(service)"
                                        :disabled="busy" class="text-blue-600 mr-4">Edit</button><button type="button"
                                        @click="remove(service)" :disabled="busy" class="text-red-500">Delete</button>
                                </td>
                            </tr>
                            <tr v-if="!services.data.length">
                                <td colspan="6" class="p-10 text-center text-gray-500">No services found.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <nav aria-label="Service pages" class="p-4 flex flex-wrap gap-2 border-t border-gray-100"><template
                        v-for="link in services.links" :key="link.label">
                        <Link v-if="link.url && !busy" :href="link.url" :aria-current="link.active ? 'page' : undefined"
                            class="px-3 py-1 rounded-lg border text-sm"
                            :class="link.active ? 'bg-blue-600 text-white' : 'text-gray-600'" v-html="link.label" />
                        <span v-else class="px-3 py-1 text-gray-400 text-sm" v-html="link.label"></span>
                    </template>
                </nav>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
