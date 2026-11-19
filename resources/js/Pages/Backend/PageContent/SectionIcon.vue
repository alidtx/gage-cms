<script setup>
import { computed, ref, watch, onUnmounted } from 'vue';
const props = defineProps({ entry: Object, error: String, currentUrl: String });
const localUrl = ref(null);
const input = ref(null);
const localError = ref('');
const savedUrl = computed(() => props.entry.icon && props.currentUrl ? props.currentUrl : /^\/storage\/pages\/\d+\/sections\/[a-zA-Z0-9-]+\.svg$/.test(props.entry.icon || '') ? props.entry.icon : null);
watch(() => props.entry._icon, file => {
    if (localUrl.value) URL.revokeObjectURL(localUrl.value);
    localUrl.value = file ? URL.createObjectURL(file) : null;
}, { immediate: true });
onUnmounted(() => { if (localUrl.value) URL.revokeObjectURL(localUrl.value); });
function select(event) {
    const file = event.target.files?.[0];
    localError.value = '';
    if (!file) return;
    if (!/\.svg$/i.test(file.name) || file.size > 64 * 1024) {
        localError.value = 'Choose an SVG icon up to 64 KB.';
        event.target.value = '';
        return;
    }
    props.entry._icon = file;
}
function remove() {
    props.entry._icon = null;
    props.entry.icon = '';
    localError.value = '';
    if (input.value) input.value.value = '';
}
</script>
<template>
    <div class="space-y-2 min-w-0">
        <p class="text-sm font-medium text-gray-700">SVG icon (optional)</p>
        <div class="flex flex-wrap items-center gap-3">
            <div v-if="localUrl || savedUrl" class="w-14 h-14 border rounded-lg flex items-center justify-center bg-gray-50 p-2">
                <img :src="localUrl || savedUrl" alt="Icon preview" class="w-full h-full object-contain" />
            </div>
            <button type="button" @click="input?.click()" class="cursor-pointer rounded-xl bg-gray-200 px-4 py-2 text-sm text-gray-700">Upload SVG</button>
            <input ref="input" type="file" accept=".svg,image/svg+xml" class="hidden" tabindex="-1" @change="select" />
            <button v-if="entry.icon || entry._icon" type="button" @click="remove" class="text-sm text-red-600">Remove icon</button>
        </div>
        <p v-if="entry.icon && !savedUrl && !localUrl" class="text-xs text-gray-500">Existing icon will remain until replaced or removed.</p>
        <p class="text-xs text-gray-500">Static SVG, up to 64 KB. Save Changes to upload.</p>
        <p v-if="localError || error" role="alert" class="text-xs text-red-600">{{ localError || error }}</p>
    </div>
</template>
