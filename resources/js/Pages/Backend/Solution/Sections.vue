<script setup>
import Field from '../Entity/EntityField.vue';
import SectionIcon from '../PageContent/SectionIcon.vue';
import { ref } from 'vue';
const props = defineProps({ sections: Array, templates: Array, errors: Object });
const selected = ref('challenges');
const labels = { challenges: 'Challenges / introduction', companies: 'Four company cards', proof: 'Experience / projects', process: 'Process', cta: 'Contact call to action' };
function add() { const template = props.templates.find(item => item.key === selected.value); if (template && !props.sections.some(item => item.key === selected.value)) props.sections.push(JSON.parse(JSON.stringify(template))); }
function move(index, offset) { const target = index + offset; if (target < 0 || target >= props.sections.length) return; const [item] = props.sections.splice(index, 1); props.sections.splice(target, 0, item); }
function addItem(section) { section.items ??= []; section.items.push(section.key === 'companies' ? { title: '', category: 'security', description: '' } : { title: '', description: '', icon: '' }); }
</script>
<template>
<div class="space-y-4">
    <p class="text-sm text-gray-500">Changes apply only to this page. Hero, Partners, FAQ and Maps have their own tabs. The contact call to action appears last.</p>
    <div class="flex gap-3"><select v-model="selected" aria-label="Section to add" class="rounded-xl border-gray-200 text-sm"><option v-for="(label, key) in labels" :key="key" :value="key">{{ label }}</option></select><button type="button" @click="add" :disabled="sections.some(item => item.key === selected)" class="text-sm text-blue-600 disabled:opacity-40">Add section</button></div>
    <div v-for="(section, index) in sections" :key="section.key" class="rounded-xl border border-gray-200 p-4 space-y-3">
        <div class="flex justify-between gap-3"><h3 class="font-semibold">{{ labels[section.key] || section.key }}</h3><div class="flex gap-3"><button type="button" @click="move(index, -1)" :disabled="index === 0" aria-label="Move section up">↑</button><button type="button" @click="move(index, 1)" :disabled="index === sections.length - 1" aria-label="Move section down">↓</button><button type="button" @click="sections.splice(index, 1)" class="text-red-500 text-sm">Remove</button></div></div>
        <Field v-if="section.key !== 'cta'" v-model="section.eyebrow" label="Small heading" />
        <Field v-model="section.title" label="Title" /><Field v-model="section.subtitle" label="Description (optional)" multiline />
        <Field v-if="section.key === 'proof'" v-model="section.number" label="Number" />
        <template v-if="['proof', 'cta'].includes(section.key)"><Field v-model="section.button_text" label="Button text" /><Field v-model="section.link" label="Button link" /></template>
        <template v-if="section.key === 'cta'"><Field v-model="section.secondary_text" label="Second button text (optional)" /><Field v-model="section.secondary_link" label="Second button link" /></template>
        <template v-else>
            <div v-for="(item, itemIndex) in section.items" :key="itemIndex" class="rounded-xl bg-gray-50 p-3 space-y-3">
                <template v-if="section.key === 'companies'"><label class="text-sm block">Company<select v-model="item.category" class="mt-2 block w-full rounded-xl border-gray-200"><option value="security">GAGE Security</option><option value="safety">GAGE Fire Safety</option><option value="training">GAGE Training Institute</option><option value="technology">GAGE Technology</option></select></label><Field v-model="item.description" label="Bullet points (one per line)" multiline /><p class="text-xs text-gray-500">Logo, colour and link come from the company.</p></template>
                <template v-else><Field v-model="item.title" :label="section.key === 'proof' ? 'Client / project name' : 'Title'" /><Field v-if="section.key !== 'proof'" v-model="item.description" label="Description (optional)" multiline /><SectionIcon v-if="section.key === 'challenges'" :entry="item" :error="errors?.[`section_icons.${index}.${itemIndex}`]" /></template>
                <div class="flex justify-end gap-3 text-xs"><button type="button" :disabled="itemIndex === 0" @click="section.items.splice(itemIndex - 1, 0, section.items.splice(itemIndex, 1)[0])">Move up</button><button type="button" :disabled="itemIndex === section.items.length - 1" @click="section.items.splice(itemIndex + 1, 0, section.items.splice(itemIndex, 1)[0])">Move down</button><button type="button" @click="section.items.splice(itemIndex, 1)" class="text-red-500">Remove item</button></div>
            </div>
            <button type="button" @click="addItem(section)" class="text-sm text-blue-600">+ Add {{ section.key === 'companies' ? 'company' : 'item' }}</button>
        </template>
    </div>
</div>
</template>
