<script setup>
import ImageUpload from '@/Components/ImageUpload.vue';
import Field from '../Entity/EntityField.vue';

defineProps({ entry: Object, error: String, altError: String });
</script>

<template>
    <div class="space-y-3">
        <p class="text-sm font-medium text-gray-700">Image (optional)</p>
        <ImageUpload v-model="entry._photo" :current-url="entry.image || null" :error="error"
            accepted-type="image/jpeg,image/png,image/webp,image/gif"
            helper-text="JPG, PNG, WebP or GIF, up to 5 MB. Save Changes to upload." />
        <Field v-model="entry.image_alt" label="Image alt text" />
        <p v-if="altError" class="text-sm text-red-600" role="alert">{{ altError }}</p>
        <button v-if="entry.image || entry._photo" type="button"
            @click="entry.image = ''; entry._photo = null; entry.image_alt = ''"
            class="text-sm text-red-600">Remove image</button>
    </div>
</template>
