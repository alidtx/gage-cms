<script setup>
import { onUnmounted, ref } from 'vue';

const slides = defineModel({ type: Array, required: true });
const props = defineProps({ video: Boolean, errors: Object });
const error = ref('');
const previews = new Set();
function add(event) {
    error.value = '';
    const files = [...event.target.files];
    const types = props.video ? ['video/mp4', 'video/webm'] : ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    const limit = (props.video ? 20 : 5) * 1024 * 1024;
    if (slides.value.length + files.length > 10) {
        error.value = 'You can add up to 10 slides.';
    } else if (files.some(file => !types.includes(file.type) || file.size > limit)) {
        error.value = props.video ? 'Choose MP4 or WebM videos up to 20 MB each.' : 'Choose JPG, PNG, WebP or GIF images up to 5 MB each.';
    } else {
        for (const file of files) {
            const preview = URL.createObjectURL(file);
            previews.add(preview);
            slides.value.push({ url: null, alt: '', _file: file, _preview: preview });
        }
    }
    event.target.value = '';
}
function remove(index) {
    const preview = slides.value[index]._preview;
    if (preview) { URL.revokeObjectURL(preview); previews.delete(preview); }
    slides.value.splice(index, 1);
}
function move(index, offset) {
    const target = index + offset;
    if (target < 0 || target >= slides.value.length) return;
    [slides.value[index], slides.value[target]] = [slides.value[target], slides.value[index]];
}
onUnmounted(() => previews.forEach(url => URL.revokeObjectURL(url)));
</script>

<template>
    <div class="space-y-4">
        <label class="block text-sm font-medium text-gray-700">
            {{ video ? 'Hero videos' : 'Hero images' }}
            <input type="file" multiple :accept="video ? 'video/mp4,video/webm' : 'image/jpeg,image/png,image/webp,image/gif'" @change="add" class="mt-2 block w-full text-sm" />
        </label>
        <p class="text-xs text-gray-500">{{ video ? 'MP4 or WebM, up to 20 MB each. Videos play in order and repeat.' : 'JPG, PNG, WebP or GIF, up to 5 MB each. Images change every 5 seconds.' }} Up to 10 slides. Save Changes to upload.</p>
        <p v-if="error" role="alert" class="text-sm text-red-600">{{ error }}</p>
        <div v-for="(slide, index) in slides" :key="slide._preview || slide.url || index" class="rounded-xl border border-gray-200 p-4 space-y-3">
            <p class="text-sm font-semibold">Slide {{ index + 1 }}</p>
            <video v-if="video" :src="slide._preview || slide.url" controls preload="metadata" class="w-full max-h-48 rounded-lg bg-black"></video>
            <img v-else :src="slide._preview || slide.url" :alt="slide.alt || 'Hero preview'" class="w-full max-h-48 object-contain rounded-lg" />
            <label v-if="!video" class="block text-sm">Image description (alt text)<input v-model="slide.alt" class="mt-1 w-full rounded-lg border-gray-200" /></label>
            <p v-if="errors?.[`hero_uploads.${index}`]" role="alert" class="text-sm text-red-600">{{ errors[`hero_uploads.${index}`] }}</p>
            <div class="flex gap-4 text-sm">
                <button type="button" :disabled="index === 0" @click="move(index, -1)" class="disabled:opacity-40">Move up</button>
                <button type="button" :disabled="index === slides.length - 1" @click="move(index, 1)" class="disabled:opacity-40">Move down</button>
                <button type="button" @click="remove(index)" class="text-red-600">Remove</button>
            </div>
        </div>
    </div>
</template>
