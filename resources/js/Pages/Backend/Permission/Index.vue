<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { toast } from 'vue3-toastify';

const props = defineProps({ roles: Array, users: Array, permissions: Array });
const search = ref('');
const technical = ref(false);
const groups = computed(() => {
    const result = {};
    for (const permission of props.permissions) {
        const key = permission.value.split('.')[0];
        const label = key.replaceAll('_', ' ').replace(/\b\w/g, c => c.toUpperCase()).replace('Seo','SEO').replace('Url','URL');
        if ((label+' '+permission.description+' '+permission.value).toLowerCase().includes(search.value.trim().toLowerCase())) {
            (result[label] ??= []).push(permission);
        }
    }
    return result;
});

function assignment(records, field, endpoint, message) {
    const selected = ref(props[records][0]?.id);
    const form = useForm({ [field]: [...(props[records][0]?.[field] ?? [])] });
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
        selected.value = Number(event.target.value);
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
                            <option v-for="item in roles" :key="item.id" :value="item.id">{{ item.name }}</option>
                        </select>
                    </label>
                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-gray-50 p-4 text-sm">
                        <input v-model="search" type="search" aria-label="Search permissions" placeholder="Find a module or action…" class="w-full rounded-lg border-gray-200 sm:w-80" />
                        <label><input type="checkbox" v-model="technical" /> Show technical names</label>
                    </div>
                    <div class="max-h-[50vh] space-y-3 overflow-y-auto">
                        <p v-if="!Object.keys(groups).length">No matching permissions.</p>
                        <details v-for="(items,label) in groups" :key="label" :open="!!search" class="rounded-xl border border-gray-200">
                            <summary class="cursor-pointer rounded-xl bg-gray-50 p-4 text-sm font-semibold">
                                {{ label }}
                                <span class="float-right font-normal text-gray-500">{{ items.filter(i => role.form.permissions.includes(i.value)).length }} / {{ items.length }} selected</span>
                            </summary>
                            <div class="grid gap-4 p-4 sm:grid-cols-2 lg:grid-cols-3">
                                <label v-for="item in items" :key="item.value" class="flex items-start gap-3 text-sm">
                                    <input type="checkbox" v-model="role.form.permissions" :value="item.value" />
                                    <span>{{ item.description }}<code v-if="technical" class="block text-xs text-gray-500">{{ item.value }}</code></span>
                                </label>
                            </div>
                        </details>
                    </div>
                    <p role="alert" class="text-red-600">{{ Object.values(role.form.errors)[0] }}</p>
                    <footer>
                        <span class="mr-auto text-gray-500">{{ role.form.isDirty ? 'Unsaved changes' : 'No unsaved changes' }}</span>
                        <button type="button" :disabled="!role.form.isDirty" @click="role.discard">Discard changes</button>
                        <button type="submit" :disabled="!role.form.isDirty">Save permissions</button>
                    </footer>
                </fieldset>
            </form>
            <form class="rounded-2xl bg-white p-6 shadow-sm" @submit.prevent="user.save">
                <h2 class="text-lg font-semibold">Assign roles to user</h2>
                <p class="mb-5 text-sm text-gray-500">Users inherit permissions from all selected roles. The administrator account is protected.</p>
                <p v-if="!users.length">Create a user to assign roles.</p>
                <fieldset v-else :disabled="user.form.processing" class="space-y-4">
                    <label class="block text-sm font-medium">User
                        <select :value="user.selected.value" @change="user.choose">
                            <option v-for="item in users" :key="item.id" :value="item.id">{{ item.name }} — {{ item.email }}</option>
                        </select>
                    </label>
                    <label v-for="item in roles" :key="item.id" class="flex items-center gap-3 rounded-xl border border-gray-200 p-4 text-sm">
                        <input type="checkbox" v-model="user.form.roles" :value="item.id" /> {{ item.name }}
                    </label>
                    <p role="alert" class="text-red-600">{{ Object.values(user.form.errors)[0] }}</p>
                    <footer>
                        <span class="mr-auto text-gray-500">Uncheck all roles to remove inherited permissions.</span>
                        <button type="button" :disabled="!user.form.isDirty" @click="user.discard">Discard changes</button>
                        <button type="submit" :disabled="!user.form.isDirty">Save user roles</button>
                    </footer>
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
