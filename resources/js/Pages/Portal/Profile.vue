<script setup>
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { Camera, User, MapPin, IdCard, Lock, FileText, Save, Trash2, Upload, Eye, Calendar, BadgeCheck } from 'lucide-vue-next';
import Field from '../../Components/Field.vue';
import PhoneInput from '../../Components/PhoneInput.vue';
import CountryPicker from '../../Components/CountryPicker.vue';
import FileDrop from '../../Components/FileDrop.vue';

const props = defineProps({ profile: Object, completion: Number, member_since: String, documents: Array, stats: Object });

const form = useForm({
    ...Object.fromEntries(['name', 'phone', 'alt_phone', 'about', 'profession', 'company', 'date_of_birth', 'nationality', 'id_number', 'maiden_name', 'address_line1', 'address_line2', 'city', 'province', 'postal_code', 'country'].map((k) => [k, props.profile[k] ?? ''])),
    avatar: null,
    remove_avatar: false,
    password: '',
    password_confirmation: '',
});
const doc = useForm({ label: '', file: null });
const tab = ref('personal');
const tabs = [
    { id: 'personal', label: 'Personal', icon: User },
    { id: 'address', label: 'Address', icon: MapPin },
    { id: 'identity', label: 'Identity details', icon: IdCard },
    { id: 'documents', label: 'My documents', icon: FileText },
    { id: 'security', label: 'Security', icon: Lock },
];
const preview = computed(() => (form.avatar ? URL.createObjectURL(form.avatar) : form.remove_avatar ? null : props.profile.avatar_url));
const initials = computed(() => props.profile.name.split(' ').map((p) => p[0]).slice(0, 2).join('').toUpperCase());
const avatarInput = ref(null);

const save = () => form.post('/portal/profile', { forceFormData: true, preserveScroll: true, onSuccess: () => { form.reset('password', 'password_confirmation', 'avatar'); form.remove_avatar = false; } });
const addDoc = () => doc.post('/portal/my-documents', { forceFormData: true, preserveScroll: true, onSuccess: () => doc.reset() });
const removeDoc = (d) => window.confirm('Remove this document from your profile?') && router.delete(`/portal/my-documents/${d.id}`, { preserveScroll: true });
const circ = 2 * Math.PI * 28;
</script>

<template>
    <Head title="My profile" />
    <div class="container-cc max-w-6xl py-8 sm:py-10">
        <div class="grid gap-6 lg:grid-cols-[19rem_1fr]">
            <!-- profile card -->
            <aside class="space-y-5">
                <div class="card overflow-hidden">
                    <div class="h-24 bg-gradient-to-br from-brand-800 via-brand-600 to-teal"></div>
                    <div class="-mt-12 px-6 pb-6 text-center">
                        <div class="relative mx-auto h-24 w-24">
                            <img v-if="preview" :src="preview" alt="" class="h-24 w-24 rounded-full border-4 border-white object-cover shadow-lg" />
                            <span v-else class="grid h-24 w-24 place-items-center rounded-full border-4 border-white bg-gradient-to-br from-brand-500 to-brand-700 font-display text-3xl font-extrabold text-white shadow-lg">{{ initials }}</span>
                            <button type="button" class="absolute bottom-0 right-0 grid h-9 w-9 place-items-center rounded-full bg-accent text-navy shadow-lg hover:bg-accent-600" aria-label="Change photo" @click="avatarInput.click()"><Camera class="h-4 w-4" /></button>
                            <input ref="avatarInput" type="file" accept="image/*" class="hidden" @change="form.avatar = $event.target.files[0] || null; form.remove_avatar = false" />
                        </div>
                        <h1 class="mt-3 font-display text-xl font-extrabold">{{ profile.name }}</h1>
                        <p v-if="profile.profession" class="text-sm font-medium text-brand-700">{{ profile.profession }}<span v-if="profile.company"> · {{ profile.company }}</span></p>
                        <p class="mt-0.5 break-all text-xs text-slate-500">{{ profile.email }}</p>
                        <button v-if="profile.avatar_url || form.avatar" type="button" class="mt-2 text-xs font-semibold text-red-600 hover:underline" @click="form.avatar = null; form.remove_avatar = !!profile.avatar_url">Remove photo</button>
                        <p class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-800"><Calendar class="h-3.5 w-3.5" /> Member since {{ member_since }}</p>
                    </div>
                    <div class="grid grid-cols-2 divide-x divide-slate-100 border-t border-slate-100 text-center">
                        <div class="p-3"><p class="font-display text-xl font-extrabold text-navy">{{ stats.applications }}</p><p class="text-xs text-slate-500">Applications</p></div>
                        <div class="p-3"><p class="font-display text-xl font-extrabold text-navy">{{ stats.completed }}</p><p class="text-xs text-slate-500">Completed</p></div>
                    </div>
                </div>
                <div class="card flex items-center gap-4 p-5">
                    <svg viewBox="0 0 64 64" class="h-16 w-16 shrink-0 -rotate-90"><circle cx="32" cy="32" r="28" fill="none" stroke="#e2e8f0" stroke-width="6" /><circle cx="32" cy="32" r="28" fill="none" stroke="#156a94" stroke-width="6" stroke-linecap="round" :stroke-dasharray="circ" :stroke-dashoffset="circ * (1 - completion / 100)" /></svg>
                    <div><p class="font-display text-xl font-extrabold text-navy">{{ completion }}%</p><p class="text-sm">Profile complete. A full profile makes every application faster.</p></div>
                </div>
            </aside>

            <!-- tabs -->
            <div>
                <div class="mb-5 flex flex-wrap gap-1.5 rounded-2xl bg-white p-1.5 shadow-sm ring-1 ring-slate-200" role="tablist">
                    <button v-for="t in tabs" :key="t.id" type="button" role="tab" :aria-selected="tab === t.id" :class="['flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold transition', tab === t.id ? 'bg-brand-700 text-white shadow' : 'text-slate-600 hover:bg-brand-50']" @click="tab = t.id">
                        <component :is="t.icon" class="h-4 w-4" /> {{ t.label }}
                    </button>
                </div>

                <form class="card space-y-5 p-6 sm:p-8" @submit.prevent="save">
                    <template v-if="tab === 'personal'">
                        <h2 class="font-display text-lg font-bold">Personal information</h2>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <Field label="Full name" :error="form.errors.name" required><input v-model="form.name" class="input" required /></Field>
                            <Field label="Date of birth" :error="form.errors.date_of_birth"><input v-model="form.date_of_birth" type="date" class="input" /></Field>
                            <Field label="Phone / WhatsApp" :error="form.errors.phone"><PhoneInput v-model="form.phone" /></Field>
                            <Field label="Alternative phone" :error="form.errors.alt_phone"><PhoneInput v-model="form.alt_phone" /></Field>
                            <Field label="Profession" :error="form.errors.profession"><input v-model="form.profession" class="input" placeholder="e.g. Nurse, Engineer, Teacher" /></Field>
                            <Field label="Company / employer" :error="form.errors.company"><input v-model="form.company" class="input" /></Field>
                        </div>
                        <Field label="About me" :error="form.errors.about" hint="A short note about you. Only you and our team can see this."><textarea v-model="form.about" rows="4" class="input" maxlength="1500"></textarea></Field>
                    </template>

                    <template v-if="tab === 'address'">
                        <h2 class="font-display text-lg font-bold">Address</h2>
                        <p class="-mt-2 text-sm text-slate-500">Used to pre-fill your applications and for courier delivery.</p>
                        <Field label="Address line 1" :error="form.errors.address_line1"><input v-model="form.address_line1" class="input" autocomplete="address-line1" /></Field>
                        <Field label="Address line 2" :error="form.errors.address_line2"><input v-model="form.address_line2" class="input" autocomplete="address-line2" /></Field>
                        <div class="grid gap-4 sm:grid-cols-3">
                            <Field label="City" :error="form.errors.city"><input v-model="form.city" class="input" autocomplete="address-level2" /></Field>
                            <Field label="Province / state" :error="form.errors.province"><input v-model="form.province" class="input" autocomplete="address-level1" /></Field>
                            <Field label="Postal code" :error="form.errors.postal_code"><input v-model="form.postal_code" class="input" autocomplete="postal-code" /></Field>
                        </div>
                        <Field label="Country" :error="form.errors.country"><CountryPicker v-model="form.country" /></Field>
                    </template>

                    <template v-if="tab === 'identity'">
                        <h2 class="font-display text-lg font-bold">Identity details</h2>
                        <p class="-mt-2 flex items-start gap-2 text-sm text-slate-500"><BadgeCheck class="mt-0.5 h-4 w-4 shrink-0 text-brand-600" /> Saved privately and offered as pre-filled answers when you apply. Leave empty if you prefer to enter them each time.</p>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <Field label="ID / passport number" :error="form.errors.id_number"><input v-model="form.id_number" class="input" /></Field>
                            <Field label="Nationality" :error="form.errors.nationality"><input v-model="form.nationality" class="input" /></Field>
                            <Field label="Maiden / other surnames" :error="form.errors.maiden_name" hint="Needed for some police clearance applications."><input v-model="form.maiden_name" class="input" /></Field>
                        </div>
                    </template>

                    <template v-if="tab === 'security'">
                        <h2 class="font-display text-lg font-bold">Change password</h2>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <Field label="New password" :error="form.errors.password"><input v-model="form.password" type="password" class="input" autocomplete="new-password" /></Field>
                            <Field label="Confirm new password"><input v-model="form.password_confirmation" type="password" class="input" autocomplete="new-password" /></Field>
                        </div>
                        <p class="text-sm text-slate-500">Leave empty to keep your current password.</p>
                    </template>

                    <div v-if="tab !== 'documents'" class="flex items-center gap-3 border-t border-slate-100 pt-5">
                        <button class="btn btn-primary px-6" :disabled="form.processing"><Save class="h-4 w-4" /> {{ form.processing ? 'Saving...' : 'Save changes' }}</button>
                        <p v-if="form.recentlySuccessful" class="text-sm font-semibold text-green-700">Saved</p>
                    </div>
                </form>

                <!-- documents are their own forms -->
                <div v-if="tab === 'documents'" class="space-y-5">
                    <div class="card p-6 sm:p-8">
                        <h2 class="font-display text-lg font-bold">My documents</h2>
                        <p class="mt-1 text-sm text-slate-500">Upload your ID, passport or certificates once. When you apply you can pick them instead of uploading again. Files are private.</p>
                        <ul v-if="documents.length" class="mt-5 divide-y divide-slate-100 rounded-xl border border-slate-200 text-sm">
                            <li v-for="d in documents" :key="d.id" class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">
                                <div class="flex min-w-0 items-center gap-3"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-brand-50 text-brand-700"><FileText class="h-5 w-5" /></span><div class="min-w-0"><p class="truncate font-semibold text-navy">{{ d.label }}</p><p class="truncate text-xs text-slate-500">{{ d.name }} · {{ d.size }} · added {{ d.added }}</p></div></div>
                                <div class="flex gap-1"><a :href="'/portal/my-documents/' + d.id" target="_blank" class="btn btn-outline btn-sm"><Eye class="h-3.5 w-3.5" /> View</a><button class="btn btn-ghost btn-sm text-red-600" aria-label="Remove" @click="removeDoc(d)"><Trash2 class="h-4 w-4" /></button></div>
                            </li>
                        </ul>
                        <p v-else class="mt-5 rounded-xl bg-surface p-6 text-center text-sm text-slate-500">No saved documents yet.</p>
                    </div>
                    <form class="card space-y-4 p-6 sm:p-8" @submit.prevent="addDoc">
                        <h3 class="flex items-center gap-2 font-display font-bold"><Upload class="h-5 w-5 text-brand-600" /> Add a document</h3>
                        <Field label="What is it?" :error="doc.errors.label"><input v-model="doc.label" class="input" placeholder="e.g. Passport, Certified ID copy, Marriage certificate" required /></Field>
                        <FileDrop v-model="doc.file" :error="doc.errors.file" />
                        <button class="btn btn-primary" :disabled="doc.processing || !doc.file"><Upload class="h-4 w-4" /> Save document</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>
