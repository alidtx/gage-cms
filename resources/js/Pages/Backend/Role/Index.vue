<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Modal from '@/Components/Modal.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { toast } from 'vue3-toastify';

defineProps({ roles: { type: Object, required: true } });
const showForm = ref(false);
const editingId = ref(null);
const createButton = ref(null);
const form = useForm({ name: '' });
const deletion = useForm({});

function openForm(role = null) {
    form.reset();
    form.clearErrors();
    editingId.value = role?.id ?? null;
    form.name = role?.name ?? '';
    showForm.value = true;
}

function closeForm() {
    if (form.processing) return;
    showForm.value = false;
    form.reset();
    form.clearErrors();
    createButton.value?.focus();
}

function save() {
    const updating = editingId.value !== null;
    const options = {
        preserveScroll: true,
        onSuccess: () => {
            showForm.value = false;
            form.reset();
            form.clearErrors();
            createButton.value?.focus();
            toast.success(updating ? 'Role updated successfully.' : 'Role created successfully.');
        },
    };
    if (updating) form.put(route('backend.roles.update', editingId.value), options);
    else form.post(route('backend.roles.store'), options);
}

function remove(role) {
    if (!window.confirm('Delete the role “' + role.name + '”? This cannot be undone.')) return;
    deletion.clearErrors();
    deletion.delete(route('backend.roles.destroy', role.id), {
        preserveScroll: true,
        onSuccess: () => toast.success('Role deleted successfully.'),
    });
}
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Roles" />
        <div class="p-4 md:p-8">
            <div class="mb-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Role &amp; permission</p>
                <h1 class="mt-2 text-2xl font-semibold text-gray-900">Roles</h1>
                <p class="mt-2 text-sm text-gray-500">Manage roles for your GAGE CMS team.</p>
            </div>
            <InputError :message="deletion.errors.role" class="mb-4" />
            <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-gray-100 p-6">
                    <div class="flex items-center gap-3">
                        <h2 class="text-lg font-semibold text-gray-800">Roles</h2>
                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs text-gray-500">{{ roles.total }} roles</span>
                    </div>
                    <button ref="createButton" type="button" @click="openForm()" class="rounded-xl bg-blue-600 px-5 py-3 font-semibold text-white hover:bg-blue-700">
                        <i class="fas fa-plus mr-2" aria-hidden="true"></i>Create role
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-500">
                            <tr>
                                <th scope="col" class="px-6 py-4">Role name</th>
                                <th scope="col" class="px-6 py-4">Permissions</th>
                                <th scope="col" class="px-6 py-4">Users</th>
                                <th scope="col" class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr v-for="role in roles.data" :key="role.id">
                                <td class="px-6 py-4 font-medium text-gray-800">{{ role.name }}</td>
                                <td class="px-6 py-4 text-gray-500">{{ role.permissions_count }}</td>
                                <td class="px-6 py-4 text-gray-500">{{ role.users_count }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-end gap-2">
                                        <button type="button" @click="openForm(role)" :disabled="deletion.processing" :aria-label="'Edit ' + role.name" title="Edit role"
                                            class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-blue-600 hover:bg-blue-50 disabled:opacity-50">
                                            <i class="fas fa-pen" aria-hidden="true"></i>
                                        </button>
                                        <button type="button" @click="remove(role)" :disabled="deletion.processing || role.users_count > 0"
                                            :aria-label="'Delete ' + role.name" :title="role.users_count ? 'Remove assigned users before deleting this role' : 'Delete role'"
                                            class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-red-600 hover:bg-red-50 disabled:cursor-not-allowed disabled:opacity-40">
                                            <i class="fas fa-trash-alt" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!roles.data.length"><td colspan="4" class="p-8 text-center text-gray-500">No roles yet. Create your first role to get started.</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-4 border-t border-gray-100 p-6">
                    <p class="text-sm text-gray-500">Showing {{ roles.from ?? 0 }}–{{ roles.to ?? 0 }} of {{ roles.total }}</p>
                    <nav aria-label="Role pagination" class="flex flex-wrap gap-2">
                        <template v-for="(link, index) in roles.links" :key="index">
                            <Link v-if="link.url" :href="link.url" :aria-current="link.active ? 'page' : undefined"
                                class="rounded-lg border px-3 py-2 text-sm"
                                :class="link.active ? 'border-blue-600 bg-blue-600 text-white' : 'border-gray-200 text-gray-600'" v-html="link.label" />
                            <span v-else class="rounded-lg border border-gray-100 px-3 py-2 text-sm text-gray-400" v-html="link.label" />
                        </template>
                    </nav>
                </div>
            </section>

            <Modal :show="showForm" max-width="xl" :closeable="!form.processing" @close="closeForm">
                <form novalidate @submit.prevent="save" aria-labelledby="role-form-heading">
                    <div class="flex items-start justify-between gap-4 p-6 sm:p-8">
                        <div>
                            <h2 id="role-form-heading" class="text-xl font-semibold text-gray-900">{{ editingId ? 'Edit role' : 'Create role' }}</h2>
                            <p class="mt-2 text-sm leading-6 text-gray-500">{{ editingId ? 'Update the role name for GAGE.' : 'Create a role for GAGE. Permissions will be managed separately.' }}</p>
                        </div>
                        <button type="button" aria-label="Close role form" :disabled="form.processing" @click="closeForm" class="p-2 text-gray-400 hover:text-gray-700 disabled:opacity-50">
                            <i class="fas fa-times" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="px-6 pb-6 sm:px-8 sm:pb-8">
                        <label for="role-name" class="mb-2 block text-sm font-medium text-gray-700">Role name <span class="text-red-500">*</span></label>
                        <input id="role-name" v-model="form.name" autofocus aria-required="true" autocomplete="off" placeholder="e.g. Editor"
                            :disabled="form.processing" :aria-invalid="!!form.errors.name" aria-describedby="role-name-error"
                            class="w-full rounded-xl border-gray-200 px-4 py-3 focus:border-blue-500 focus:ring-blue-500">
                        <InputError id="role-name-error" :message="form.errors.name" class="mt-2" />
                    </div>
                    <div class="flex justify-end gap-3 border-t border-gray-100 p-6 sm:px-8">
                        <button type="button" :disabled="form.processing" @click="closeForm" class="rounded-xl border border-gray-200 px-5 py-3 text-gray-700 disabled:opacity-50">Cancel</button>
                        <button type="submit" :disabled="form.processing" class="rounded-xl bg-blue-600 px-5 py-3 font-semibold text-white hover:bg-blue-700 disabled:opacity-50">{{ form.processing ? 'Saving…' : editingId ? 'Save changes' : 'Create role' }}</button>
                    </div>
                </form>
            </Modal>
        </div>
    </AuthenticatedLayout>
</template>
