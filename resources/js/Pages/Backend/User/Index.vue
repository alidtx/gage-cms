<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Modal from '@/Components/Modal.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { toast } from 'vue3-toastify';

defineProps({ users: { type: Object, required: true }, protectedUserId: { type: Number, required: true } });
const showCreate = ref(false);
const editingId = ref(null);
const deletion = useForm({});
const showPassword = ref(false);
const showConfirmation = ref(false);
const createButton = ref(null);
const form = useForm({ name: '', email: '', password: '', password_confirmation: '' });

function openCreate() {
    editingId.value = null;
    showPassword.value = false;
    showConfirmation.value = false;
    form.reset();
    form.clearErrors();
    showCreate.value = true;
}

function closeCreate() {
    if (form.processing) return;
    showCreate.value = false;
    form.reset();
    form.clearErrors();
    createButton.value?.focus();
}

function edit(user) {
    openCreate();
    editingId.value = user.id;
    form.name = user.name;
    form.email = user.email;
}

function remove(user) {
    if (!window.confirm('Delete ' + user.name + '? This cannot be undone.')) return;
    deletion.delete(route('backend.users.destroy', user.id), {
        preserveScroll: true,
        onSuccess: () => toast.success('User deleted successfully.'),
    });
}

function save() {
    const updating = editingId.value !== null;
    const options = {
        preserveScroll: true,
        onSuccess: () => {
            showCreate.value = false;
            form.reset();
            form.clearErrors();
            createButton.value?.focus();
            toast.success(updating ? 'User updated successfully.' : 'User created successfully.');
        },
        onError: () => form.reset('password', 'password_confirmation'),
    };
    if (updating) form.put(route('backend.users.update', editingId.value), options);
    else form.post(route('backend.users.store'), options);
}
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Users" />
        <div class="p-4 md:p-8">
            <div class="mb-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Role &amp; permission</p>
                <h1 class="mt-2 text-2xl font-semibold text-gray-900">Users</h1>
                <p class="mt-2 text-sm text-gray-500">Create accounts for your GAGE CMS team.</p>
            </div>
            <InputError :message="deletion.errors.user" class="mb-4" />
            <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-gray-100 p-6">
                    <div class="flex items-center gap-3">
                        <h2 class="text-lg font-semibold text-gray-800">Users</h2>
                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs text-gray-500">{{ users.total }} users</span>
                    </div>
                    <button ref="createButton" type="button" @click="openCreate" class="rounded-xl bg-blue-600 px-5 py-3 font-semibold text-white hover:bg-blue-700">
                        <i class="fas fa-plus mr-2" aria-hidden="true"></i>Create user
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-500">
                            <tr><th scope="col" class="px-6 py-4">Name</th><th scope="col" class="px-6 py-4">Email</th><th scope="col" class="px-6 py-4 text-right">Actions</th></tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr v-for="user in users.data" :key="user.id">
                                <td class="px-6 py-4 font-medium text-gray-800">{{ user.name }}</td>
                                <td class="break-all px-6 py-4 text-gray-500">{{ user.email }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-end gap-2">
                                        <button type="button" @click="edit(user)" :disabled="deletion.processing" :aria-label="'Edit ' + user.name" title="Edit user"
                                            class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-blue-600 hover:bg-blue-50 disabled:opacity-50">
                                            <i class="fas fa-pen" aria-hidden="true"></i>
                                        </button>
                                        <button type="button" @click="remove(user)" :disabled="deletion.processing || user.id === protectedUserId"
                                            :aria-label="'Delete ' + user.name" :title="user.id === protectedUserId ? 'Administrator account is protected' : 'Delete user'"
                                            class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-red-600 hover:bg-red-50 disabled:cursor-not-allowed disabled:opacity-40">
                                            <i class="fas fa-trash-alt" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!users.data.length"><td colspan="3" class="p-8 text-center text-gray-500">No users yet.</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-4 border-t border-gray-100 p-6">
                    <p class="text-sm text-gray-500">Showing {{ users.from ?? 0 }}–{{ users.to ?? 0 }} of {{ users.total }}</p>
                    <nav aria-label="User pagination" class="flex flex-wrap gap-2">
                        <template v-for="(link, index) in users.links" :key="index">
                            <Link v-if="link.url" :href="link.url" :aria-current="link.active ? 'page' : undefined"
                                class="rounded-lg border px-3 py-2 text-sm"
                                :class="link.active ? 'border-blue-600 bg-blue-600 text-white' : 'border-gray-200 text-gray-600'"
                                v-html="link.label" />
                            <span v-else class="rounded-lg border border-gray-100 px-3 py-2 text-sm text-gray-400" v-html="link.label" />
                        </template>
                    </nav>
                </div>
            </section>

            <Modal :show="showCreate" :closeable="!form.processing" @close="closeCreate">
                <form novalidate @submit.prevent="save" aria-labelledby="create-user-heading">
                    <div class="flex items-start justify-between gap-4 border-b border-gray-100 p-6 sm:p-8">
                        <div>
                            <h2 id="create-user-heading" class="text-xl font-semibold text-gray-900">{{ editingId ? 'Edit user' : 'Create user' }}</h2>
                            <p class="mt-2 text-sm leading-6 text-gray-500">{{ editingId ? 'Update this GAGE CMS account.' : 'Create an account for GAGE CMS.' }}</p>
                        </div>
                        <button type="button" aria-label="Close user form" :disabled="form.processing" @click="closeCreate" class="p-2 text-gray-400 hover:text-gray-700 disabled:opacity-50">
                            <i class="fas fa-times" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="p-6 sm:p-8">
                        <p v-if="!editingId" class="mb-6 text-sm text-gray-500">The new user will join <strong class="text-gray-800">GAGE</strong>.</p>
                        <fieldset :disabled="form.processing" class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label for="user-name" class="mb-2 block text-sm font-medium text-gray-700">Name <span class="text-red-500">*</span></label>
                                <input id="user-name" v-model="form.name" autofocus aria-required="true" autocomplete="off" :aria-invalid="!!form.errors.name" aria-describedby="user-name-error" class="w-full rounded-xl border-gray-200 px-4 py-3 focus:border-blue-500 focus:ring-blue-500">
                                <InputError id="user-name-error" :message="form.errors.name" class="mt-2" />
                            </div>
                            <div>
                                <label for="user-email" class="mb-2 block text-sm font-medium text-gray-700">Email <span class="text-red-500">*</span></label>
                                <input id="user-email" v-model="form.email" type="email" aria-required="true" autocomplete="off" :aria-invalid="!!form.errors.email" aria-describedby="user-email-error" class="w-full rounded-xl border-gray-200 px-4 py-3 focus:border-blue-500 focus:ring-blue-500">
                                <InputError id="user-email-error" :message="form.errors.email" class="mt-2" />
                            </div>
                            <div>
                                <label for="user-password" class="mb-2 block text-sm font-medium text-gray-700">Password <span v-if="!editingId" class="text-red-500">*</span></label>
                                <div class="relative">
                                    <input id="user-password" v-model="form.password" :type="showPassword ? 'text' : 'password'" :aria-required="!editingId" autocomplete="new-password" :aria-invalid="!!form.errors.password" aria-describedby="user-password-hint user-password-error" class="w-full rounded-xl border-gray-200 pl-4 pr-12 py-3 focus:border-blue-500 focus:ring-blue-500">
                                    <button type="button" @click="showPassword = !showPassword"
                                        :aria-label="showPassword ? 'Hide password' : 'Show password'"
                                        :aria-pressed="showPassword" aria-controls="user-password"
                                        class="absolute inset-y-0 right-0 flex w-12 items-center justify-center rounded-r-xl text-gray-500 hover:text-gray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-500">
                                        <i class="fas" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'" aria-hidden="true"></i>
                                    </button>
                                </div>
                                <InputError id="user-password-error" :message="form.errors.password" class="mt-2" />
                            </div>
                            <div>
                                <label for="user-password-confirmation" class="mb-2 block text-sm font-medium text-gray-700">Confirm password <span v-if="!editingId" class="text-red-500">*</span></label>
                                <div class="relative">
                                    <input id="user-password-confirmation" v-model="form.password_confirmation" :type="showConfirmation ? 'text' : 'password'" :aria-required="!editingId" autocomplete="new-password" class="w-full rounded-xl border-gray-200 pl-4 pr-12 py-3 focus:border-blue-500 focus:ring-blue-500">
                                    <button type="button" @click="showConfirmation = !showConfirmation"
                                        :aria-label="showConfirmation ? 'Hide password confirmation' : 'Show password confirmation'"
                                        :aria-pressed="showConfirmation" aria-controls="user-password-confirmation"
                                        class="absolute inset-y-0 right-0 flex w-12 items-center justify-center rounded-r-xl text-gray-500 hover:text-gray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-500">
                                        <i class="fas" :class="showConfirmation ? 'fa-eye-slash' : 'fa-eye'" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                        </fieldset>
                        <p id="user-password-hint" class="mt-4 text-xs leading-5 text-gray-500">{{ editingId ? 'Leave the password blank to keep it unchanged. ' : '' }}Use at least 8 characters, including one uppercase letter, one lowercase letter, and one special character.</p>
                        <div class="mt-6 flex flex-wrap justify-end gap-3 border-t border-gray-100 pt-6">
                            <button type="button" :disabled="form.processing" @click="closeCreate" class="rounded-xl border border-gray-200 px-5 py-3 text-gray-700 disabled:opacity-50">Cancel</button>
                            <button type="submit" :disabled="form.processing" class="rounded-xl bg-blue-600 px-5 py-3 font-semibold text-white hover:bg-blue-700 disabled:opacity-50">{{ form.processing ? 'Saving…' : editingId ? 'Save changes' : 'Create user' }}</button>
                        </div>
                    </div>
                </form>
            </Modal>
        </div>
    </AuthenticatedLayout>
</template>
