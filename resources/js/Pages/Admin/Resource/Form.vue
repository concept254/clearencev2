<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { ArrowLeft, Save, Plus, Trash2, FileText, Image as ImageIcon, Search, Layers, MousePointerClick, Map as MapIcon, ListChecks } from 'lucide-vue-next';
import Field from '../../../Components/Field.vue';
import RichEditor from '../../../Components/RichEditor.vue';
import ImageField from '../../../Components/ImageField.vue';
import { resourceIcons } from '../../../data/adminIcons';

const props = defineProps({ resource: Object, fields: Array, values: Object, current: Object, id: Number, requirements: Array, has_requirements: Boolean });

const form = useForm({ ...props.values, requirements: props.requirements.map((r) => ({ ...r })) });
const groups = computed(() => {
    const out = {};
    props.fields.forEach((f) => { (out[f.group || 'Details'] ||= []).push(f); });
    return out;
});
const names = computed(() => [...Object.keys(groups.value), ...(props.has_requirements ? ['Required documents'] : [])]);
const tab = ref(names.value[0]);
const tabIcons = { Details: FileText, 'Images & video': ImageIcon, 'Extra sections': Layers, Buttons: MousePointerClick, Background: ImageIcon, Map: MapIcon, SEO: Search, 'Required documents': ListChecks };
const errorsIn = (name) => (groups.value[name] || []).filter((f) => form.errors[f.key]).length;

function submit() {
    form.post(props.id ? `/admin/${props.resource.slug}/${props.id}` : `/admin/${props.resource.slug}`, { forceFormData: true, preserveScroll: true });
}
const toggle = (key, value) => {
    const list = [...(form[key] || [])];
    const i = list.indexOf(value);
    i >= 0 ? list.splice(i, 1) : list.push(value);
    form[key] = list;
};
const addReq = () => form.requirements.push({ id: null, label: '', help: '', is_required: true });
</script>

<template>
    <Head :title="(id ? 'Edit ' : 'New ') + resource.singular" />
    <Link :href="`/admin/${resource.slug}`" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-700 hover:underline"><ArrowLeft class="h-4 w-4" /> {{ resource.label }}</Link>
    <div class="mt-3 flex items-center gap-3">
        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 text-white shadow-lg shadow-brand-500/25"><component :is="resourceIcons[resource.slug]" class="h-6 w-6" /></span>
        <h1 class="text-2xl font-extrabold">{{ id ? 'Edit' : 'New' }} {{ resource.singular.toLowerCase() }}</h1>
    </div>

    <form class="mt-6 max-w-5xl pb-24" @submit.prevent="submit">
        <div v-if="names.length > 1" class="mb-5 flex flex-wrap gap-1.5 rounded-2xl bg-white p-1.5 shadow-sm ring-1 ring-slate-200" role="tablist">
            <button v-for="n in names" :key="n" type="button" role="tab" :aria-selected="tab === n"
                    :class="['flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold transition', tab === n ? 'bg-brand-700 text-white shadow' : 'text-slate-600 hover:bg-brand-50']" @click="tab = n">
                <component :is="tabIcons[n] || FileText" class="h-4 w-4" /> {{ n }}
                <span v-if="errorsIn(n)" class="grid h-5 min-w-5 place-items-center rounded-full bg-red-500 px-1 text-[11px] font-bold text-white">{{ errorsIn(n) }}</span>
            </button>
        </div>

        <section v-for="(list, group) in groups" v-show="tab === group" :key="group" class="card space-y-5 p-6 sm:p-8">
            <Field v-for="f in list" :key="f.key" :label="f.type === 'boolean' ? '' : f.label" :error="form.errors[f.key]" :for="'f-' + f.key">
                <input v-if="f.type === 'text'" :id="'f-' + f.key" v-model="form[f.key]" class="input" />
                <input v-else-if="f.type === 'number'" :id="'f-' + f.key" v-model="form[f.key]" type="number" step="any" class="input" />
                <input v-else-if="f.type === 'password'" :id="'f-' + f.key" v-model="form[f.key]" type="password" class="input" autocomplete="new-password" />
                <textarea v-else-if="f.type === 'textarea'" :id="'f-' + f.key" v-model="form[f.key]" rows="4" class="input"></textarea>
                <RichEditor v-else-if="f.type === 'html'" v-model="form[f.key]" />
                <select v-else-if="f.type === 'select'" :id="'f-' + f.key" v-model="form[f.key]" class="input">
                    <option v-if="f.nullable" value="">— none —</option>
                    <option v-for="o in f.options" :key="o.value" :value="o.value">{{ o.label }}</option>
                </select>
                <label v-else-if="f.type === 'boolean'" class="flex cursor-pointer items-center gap-3">
                    <span class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition" :class="form[f.key] ? 'bg-brand-600' : 'bg-slate-300'"><input v-model="form[f.key]" type="checkbox" class="peer sr-only" /><span class="absolute left-0.5 h-5 w-5 rounded-full bg-white shadow transition" :class="form[f.key] ? 'translate-x-5' : ''"></span></span>
                    <span class="text-sm font-semibold text-navy">{{ f.label }}</span>
                </label>
                <div v-else-if="f.type === 'checkboxes'" class="grid gap-2 sm:grid-cols-2">
                    <label v-for="o in f.options" :key="o.value" :class="['flex cursor-pointer items-center gap-3 rounded-xl border px-4 py-3 text-sm font-semibold transition', (form[f.key] || []).includes(o.value) ? 'border-brand-500 bg-brand-50 text-brand-800' : 'border-slate-200 text-slate-700 hover:border-brand-300']">
                        <input type="checkbox" class="rounded border-slate-300 text-brand-700" :checked="(form[f.key] || []).includes(o.value)" @change="toggle(f.key, o.value)" /> {{ o.label }}
                    </label>
                </div>
                <ImageField v-else-if="f.type === 'image' || f.type === 'file'" v-model="form[f.key]" :current="current[f.key]" :is-image="f.type === 'image'" :accept="f.type === 'image' ? 'image/*' : undefined" />
            </Field>
        </section>

        <section v-if="has_requirements" v-show="tab === 'Required documents'" class="card space-y-3 p-6 sm:p-8">
            <div class="flex items-center justify-between"><p class="text-sm text-slate-600">Shown on the service page and as upload slots in the application wizard.</p><button type="button" class="btn btn-outline btn-sm" @click="addReq"><Plus class="h-4 w-4" /> Add document</button></div>
            <div v-for="(r, i) in form.requirements" :key="i" class="grid gap-2 rounded-xl border border-slate-200 p-3 sm:grid-cols-[1fr_1fr_auto_auto] sm:items-center">
                <input v-model="r.label" class="input" placeholder="Document name" required />
                <input v-model="r.help" class="input" placeholder="Help text (optional)" />
                <label class="flex items-center gap-2 text-sm font-medium"><input v-model="r.is_required" type="checkbox" class="rounded border-slate-300" /> Required</label>
                <button type="button" class="btn btn-ghost btn-sm text-red-600" aria-label="Remove" @click="form.requirements.splice(i, 1)"><Trash2 class="h-4 w-4" /></button>
            </div>
            <p v-if="!form.requirements.length" class="py-6 text-center text-sm text-slate-500">No documents listed yet.</p>
        </section>

        <div class="fixed inset-x-0 bottom-0 z-20 border-t border-slate-200 bg-white/95 px-4 py-3 backdrop-blur lg:left-72">
            <div class="mx-auto flex max-w-5xl items-center justify-end gap-3">
                <Link :href="`/admin/${resource.slug}`" class="btn btn-ghost">Cancel</Link>
                <button class="btn btn-primary px-6" :disabled="form.processing"><Save class="h-4 w-4" /> {{ form.processing ? 'Saving...' : 'Save' }}</button>
            </div>
        </div>
    </form>
</template>
