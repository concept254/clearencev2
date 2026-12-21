<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Save, Settings, Phone, Home, Share2, Search } from 'lucide-vue-next';
import Field from '../../Components/Field.vue';
import RichEditor from '../../Components/RichEditor.vue';
import ImageField from '../../Components/ImageField.vue';

const props = defineProps({ groups: Array });
const settings = {};
props.groups.forEach((g) => g.items.forEach((i) => { if (i.type !== 'image') settings[i.key] = i.value ?? ''; }));
const form = useForm({ settings, files: {} });
const tab = ref(props.groups[0]?.name);
const icons = { General: Settings, 'Contact details': Phone, 'Home page': Home, 'Social media': Share2, 'SEO & tracking': Search };
const setFile = (key, f) => { form.files = { ...form.files, [key]: f }; };
</script>

<template>
    <Head title="Settings" />
    <h1 class="text-2xl font-extrabold">Settings &amp; contact details</h1>
    <p class="mt-1 text-sm text-slate-500">Phone numbers, email, WhatsApp, social links, home page sections and SEO defaults. Phone links are generated from the number you type.</p>

    <form class="mt-6 max-w-4xl pb-24" @submit.prevent="form.post('/admin/settings', { forceFormData: true, preserveScroll: true })">
        <div class="mb-5 flex flex-wrap gap-1.5 rounded-2xl bg-white p-1.5 shadow-sm ring-1 ring-slate-200">
            <button v-for="g in groups" :key="g.name" type="button" :class="['flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold transition', tab === g.name ? 'bg-brand-700 text-white shadow' : 'text-slate-600 hover:bg-brand-50']" @click="tab = g.name">
                <component :is="icons[g.name] || Settings" class="h-4 w-4" /> {{ g.name }}
            </button>
        </div>

        <section v-for="g in groups" v-show="tab === g.name" :key="g.name" class="card space-y-5 p-6 sm:p-8">
            <Field v-for="i in g.items" :key="i.key" :label="i.label" :for="'s-' + i.key">
                <RichEditor v-if="i.type === 'html'" v-model="form.settings[i.key]" min-height="220px" />
                <textarea v-else-if="i.type === 'textarea'" :id="'s-' + i.key" v-model="form.settings[i.key]" rows="3" class="input"></textarea>
                <ImageField v-else-if="i.type === 'image'" :model-value="form.files[i.key] || null" :current="i.current" @update:model-value="(f) => setFile(i.key, f)" />
                <input v-else :id="'s-' + i.key" v-model="form.settings[i.key]" class="input" :type="i.type === 'email' ? 'email' : 'text'" />
            </Field>
        </section>

        <div class="fixed inset-x-0 bottom-0 z-20 border-t border-slate-200 bg-white/95 px-4 py-3 backdrop-blur lg:left-72">
            <div class="mx-auto flex max-w-4xl justify-end"><button class="btn btn-primary px-6" :disabled="form.processing"><Save class="h-4 w-4" /> Save settings</button></div>
        </div>
    </form>
</template>
