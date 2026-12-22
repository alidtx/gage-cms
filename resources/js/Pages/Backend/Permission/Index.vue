<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { toast } from 'vue3-toastify';

const props = defineProps({ roles: Array, users: Array, permissions: Array, grantable: Array, assignPermissions: Boolean, assignRoles: Boolean });
const search = ref('');
const technical = ref(false);
const sections = {
    news: 'News', news_category: 'News',
    permissions: 'Role & Permission', users: 'Role & Permission', roles: 'Role & Permission',
    programs: 'Program Settings', divisions: 'Program Settings',
    programme_groups: 'Program Settings', training_enquiries: 'Program Settings',
    basic_seo: 'SEO Tools', global_settings: 'SEO Tools',
    sitemap: 'SEO Tools', url_redirects: 'SEO Tools',
};
const groups = computed(() => {
    const result = new Map();
    const query = search.value.trim().toLowerCase();
    for (const permission of props.permissions) {
        const key = permission.value.split('.')[0];
        const label = key.replaceAll('_', ' ').replace(/\b\w/g, c => c.toUpperCase()).replace('Seo', 'SEO').replace('Url', 'URL');
        const title = sections[key] ?? label;
        if (![title, label, permission.description, permission.value].join(' ').toLowerCase().includes(query)) continue;

        if (!result.has(title)) result.set(title, { title, rows: {}, total: 0, count: 0 });
        const group = result.get(title);
        const row = group.rows[key] ??= { label, items: [], count: 0 };
        row.items.push(permission);
        row.available ??= [];
        if (props.grantable.includes(permission.value)) row.available.push(permission);
        group.total++;
        if (role.form.permissions.includes(permission.value)) {
            row.count++;
            group.count++;
        }
    }
    return [...result.values()];
});

function toggleRow(items, checked) {
    const selected = new Set(role.form.permissions);
    for (const { value } of items) {
        if (checked) selected.add(value);
        else selected.delete(value);
    }
    role.form.permissions = [...selected];
}

function assignment(records, field, endpoint, message) {
    const selected = ref('');
    const form = useForm({ [field]: [] });
    function discard() {
        const record = props[records].find(item => item.id === selected.value);
        form[field] = [...(record?.[field] ?? [])];
        form.defaults();
        form.clearErrors();
    }
    function choose(event) {
        if (form.isDirty && !confirm('Discard your unsaved changes?')) {
            event.target.value = selected.value;
            return;
        }
        selected.value = event.target.value === '' ? '' : Number(event.target.value);
        discard();
    }
    function save() {
        if (!selected.value || form.processing || !form.isDirty) return;
        form.put(route(endpoint, selected.value), {
            preserveScroll: true,
            onSuccess: () => { discard(); toast.success(message); },
        });
    }
    return { selected, form, choose, discard, save };
}
const role = assignment('roles','permissions','backend.permissions.roles.sync','Permissions saved.');
const user = assignment('users','roles','backend.permissions.users.sync','User roles saved.');
const editable = computed(() => props.assignPermissions && props.roles.find(item => item.id === role.selected.value)?.editable);
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Permissions" />
        <main class="space-y-6 p-4 md:p-8">
            <header>
                <p class="text-xs font-semibold uppercase tracking-widest text-gray-500">Role &amp; permission</p>
                <h1 class="mt-1 text-2xl font-semibold">Permissions</h1>
            </header>
            <form class="rounded-2xl bg-white p-6 shadow-sm" @submit.prevent="role.save">
                <h2 class="text-lg font-semibold">Role permissions</h2>
                <p class="mb-5 text-sm text-gray-500">Select a role and choose the actions its users inherit.</p>
                <p v-if="!roles.length">Create a role first.</p>
                <fieldset v-else :disabled="role.form.processing" class="space-y-4">
                    <label class="block max-w-sm text-sm font-medium">Role
                        <select :value="role.selected.value" @change="role.choose">
                            <option value="">Select a role</option>
                            <option v-for="item in roles" :key="item.id" :value="item.id">{{ item.name }}</option>
                        </select>
                    </label>
                    <template v-if="role.selected.value">
                        <p v-if="!editable" class="text-sm text-gray-500">You have read-only access to this role.</p>
                        <p v-else class="text-sm text-gray-500">Include View permissions to let this role open the Permissions panel.</p>
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-gray-50 p-4 text-sm">
                            <input v-model="search" type="search" aria-label="Search permissions" placeholder="Find a module or action…" class="w-full rounded-lg border-gray-200 sm:w-80" />
                            <label><input type="checkbox" v-model="technical" /> Show technical names</label>
                        </div>
                        <div class="max-h-[60vh] divide-y divide-gray-200 overflow-y-auto rounded-xl border border-gray-200">
                            <p v-if="!groups.length" class="p-4 text-sm text-gray-500">No matching permissions.</p>
                            <details v-for="group in groups" :key="group.title" :open="!!search.trim()" class="group">
                                <summary class="flex cursor-pointer items-center gap-3 bg-gray-50 px-5 py-4 text-sm font-semibold hover:bg-gray-100">
                                    {{ group.title }}
                                    <span class="ml-auto text-xs font-normal text-gray-500">{{ group.count }} / {{ group.total }} selected</span>
                                    <i aria-hidden="true" class="fas fa-chevron-down text-xs text-gray-500 group-open:rotate-180"></i>
                                </summary>
                                <div class="divide-y divide-gray-100 px-5">
                                    <section v-for="row in group.rows" :key="row.label" class="py-5">
                                        <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
                                            <h3 class="font-medium">{{ row.label }}
                                                <span class="ml-2 text-xs text-gray-500">{{ row.count }} / {{ row.items.length }}</span>
                                            </h3>
                                            <label v-if="editable && row.available.length" class="flex cursor-pointer items-center gap-2 text-gray-600">
                                                <input type="checkbox" :checked="row.count === row.available.length"
                                                    :indeterminate="row.count > 0 && row.count < row.available.length"
                                                    :aria-label="'Select all visible permissions for ' + row.label"
                                                    @change="toggleRow(row.available, $event.target.checked)" />
                                                {{ search.trim() ? 'Select all shown' : 'Select All' }}
                                            </label>
                                        </div>
                                        <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                                            <label v-for="item in row.items" :key="item.value" class="flex min-w-0 cursor-pointer items-start gap-3 text-sm">
                                                <input type="checkbox" class="mt-0.5" :disabled="!editable || !grantable.includes(item.value)" v-model="role.form.permissions" :value="item.value" />
                                                <span class="min-w-0">{{ item.description }}<code v-if="technical" class="block break-all text-xs text-gray-500">{{ item.value }}</code></span>
                                            </label>
                                        </div>
                                    </section>
                                </div>
                            </details>
                        </div>
                        <p role="alert" class="text-red-600">{{ Object.values(role.form.errors)[0] }}</p>
                        <footer v-if="editable">
                            <span class="mr-auto text-gray-500">{{ role.form.isDirty ? 'Unsaved changes' : 'No unsaved changes' }}</span>
                            <button type="button" :disabled="!role.form.isDirty" @click="role.discard">Discard changes</button>
                            <button type="submit" :disabled="!role.form.isDirty">Save permissions</button>
                        </footer>
                    </template>
                </fieldset>
            </form>
            <form v-if="assignRoles" class="rounded-2xl bg-white p-6 shadow-sm" @submit.prevent="user.save">
                <h2 class="text-lg font-semibold">Assign roles to user</h2>
                <p class="mb-5 text-sm text-gray-500">Users inherit permissions from all selected roles. The administrator account is protected.</p>
                <p v-if="!users.length">No eligible users available.</p>
                <fieldset v-else :disabled="user.form.processing" class="space-y-4">
                    <label class="block text-sm font-medium">User
                        <select :value="user.selected.value" @change="user.choose">
                            <option value="">Select a user</option>
                            <option v-for="item in users" :key="item.id" :value="item.id">{{ item.name }} — {{ item.email }}</option>
                        </select>
                    </label>
                    <template v-if="user.selected.value">
                        <label v-for="item in roles.filter(item => item.grantable)" :key="item.id" class="flex items-center gap-3 rounded-xl border border-gray-200 p-4 text-sm">
                            <input type="checkbox" v-model="user.form.roles" :value="item.id" /> {{ item.name }}
                        </label>
                        <p role="alert" class="text-red-600">{{ Object.values(user.form.errors)[0] }}</p>
                        <footer>
                            <span class="mr-auto text-gray-500">Uncheck all roles to remove inherited permissions.</span>
                            <button type="button" :disabled="!user.form.isDirty" @click="user.discard">Discard changes</button>
                            <button type="submit" :disabled="!user.form.isDirty">Save user roles</button>
                        </footer>
                    </template>
                </fieldset>
            </form>
        </main>
    </AuthenticatedLayout>
</template>

<style scoped>
select { @apply mt-2 block w-full rounded-xl border-gray-200 text-sm; }
footer { @apply flex flex-wrap items-center justify-end gap-3 border-t border-gray-100 pt-4 text-sm; }
button { @apply rounded-xl border border-gray-200 px-4 py-2 disabled:opacity-50; }
button[type=submit] { @apply border-indigo-600 bg-indigo-600 font-semibold text-white; }
input[type=checkbox] { @apply rounded border-gray-300 text-indigo-600; }
</style>
