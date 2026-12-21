<script setup>
import { computed, onMounted, reactive, ref, watch } from 'vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import Field from '../Components/Field.vue';
import Flag from '../Components/Flag.vue';
import FileDrop from '../Components/FileDrop.vue';
import CountryPicker from '../Components/CountryPicker.vue';
import PhoneInput from '../Components/PhoneInput.vue';
import { History, FolderOpen } from 'lucide-vue-next';

const props = defineProps({ services: Array, selected: String, prefill: Object, saved: { type: Array, default: () => [] } });
const page = usePage();
const signedIn = computed(() => !!page.props.auth.user);

const DRAFT = 'cc_apply_draft';
const steps = ['Service', 'Your details', 'Documents', 'Review'];
const step = ref(1);
const q = ref('');
const clientErrors = reactive({});

const form = useForm({
    service_id: null,
    full_name: props.prefill?.full_name || '',
    email: props.prefill?.email || '',
    phone: props.prefill?.phone || '',
    location: props.prefill?.country || '',
    message: '',
    address_line1: props.prefill?.address_line1 || '',
    city: props.prefill?.city || '',
    postal_code: props.prefill?.postal_code || '',
    profession: props.prefill?.profession || '',
    maiden_name: props.prefill?.maiden_name || '',
    id_number: props.prefill?.id_number || '',
    nationality: props.prefill?.nationality || '',
    save_profile: true,
    saved_documents: {},
    password: '',
    password_confirmation: '',
    terms: false,
    documents: {},
    extra_documents: [],
});

const service = computed(() => props.services.find((s) => s.id === form.service_id));
const filtered = computed(() => {
    const t = q.value.trim().toLowerCase();
    const list = t ? props.services.filter((s) => (s.title + ' ' + (s.country || '')).toLowerCase().includes(t)) : props.services;
    return list.slice(0, 60);
});

// ---- draft autosave (text fields only; files cannot be stored) ----
onMounted(() => {
    try {
        const d = JSON.parse(localStorage.getItem(DRAFT) || 'null');
        if (d) {
            for (const k of ['service_id', 'full_name', 'email', 'phone', 'location', 'message', 'address_line1', 'city', 'postal_code', 'profession', 'maiden_name', 'nationality']) {
                if (d[k] && !form[k]) form[k] = d[k];
            }
        }
    } catch (e) { /* ignore */ }
    if (props.selected) {
        const hit = props.services.find((s) => s.slug === props.selected);
        if (hit) { form.service_id = hit.id; step.value = 2; }
    }
});
watch(
    () => [form.service_id, form.full_name, form.email, form.phone, form.location, form.message, form.address_line1, form.city, form.postal_code, form.profession, form.maiden_name, form.nationality],
    () => {
        try {
            localStorage.setItem(DRAFT, JSON.stringify({ service_id: form.service_id, full_name: form.full_name, email: form.email, phone: form.phone, location: form.location, message: form.message, address_line1: form.address_line1, city: form.city, postal_code: form.postal_code, profession: form.profession, maiden_name: form.maiden_name, nationality: form.nationality }));
        } catch (e) { /* ignore */ }
    },
);

// ---- validation ----
const err = (k) => clientErrors[k] || form.errors[k];
function validate(n) {
    Object.keys(clientErrors).forEach((k) => delete clientErrors[k]);
    if (n === 1 && !form.service_id) clientErrors.service_id = 'Please choose a service.';
    if (n === 2) {
        if (!form.full_name.trim()) clientErrors.full_name = 'Please enter your full name.';
        if (!/^\S+@\S+\.\S+$/.test(form.email)) clientErrors.email = 'Please enter a valid email address.';
        if ((form.phone.match(/\d/g) || []).length < 7) clientErrors.phone = 'Please enter a valid phone number.';
        if (!form.location) clientErrors.location = 'Please select the country you are applying from.';
    }
    if (n === 4 && !signedIn.value) {
        if (form.password.length < 8) clientErrors.password = 'Use at least 8 characters.';
        else if (form.password !== form.password_confirmation) clientErrors.password = 'The passwords do not match.';
        if (!form.terms) clientErrors.terms = 'Please accept the terms to continue.';
    }
    return Object.keys(clientErrors).length === 0;
}
const next = () => { if (validate(step.value)) step.value++; window.scrollTo({ top: 0, behavior: 'smooth' }); };
const back = () => { step.value--; window.scrollTo({ top: 0, behavior: 'smooth' }); };

function setDoc(id, file) {
    const copy = { ...form.documents };
    if (file) { copy[id] = file; chooseSaved(id, ''); } else delete copy[id];
    form.documents = copy;
}
function chooseSaved(id, savedId) {
    const copy = { ...form.saved_documents };
    if (savedId) { copy[id] = savedId; const d = { ...form.documents }; delete d[id]; form.documents = d; } else delete copy[id];
    form.saved_documents = copy;
}
const docCount = computed(() => Object.keys(form.documents).length + Object.keys(form.saved_documents).length + form.extra_documents.length);

function stepOf(key) {
    if (key.startsWith('service')) return 1;
    if (['full_name', 'email', 'phone', 'location', 'message', 'address_line1', 'city', 'postal_code', 'profession', 'maiden_name', 'id_number', 'nationality'].includes(key)) return 2;
    if (key.startsWith('documents') || key.startsWith('extra_documents') || key.startsWith('saved_documents')) return 3;
    return 4;
}
function submit() {
    if (!validate(4)) return;
    form.post('/apply', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => { try { localStorage.removeItem(DRAFT); } catch (e) { /* ignore */ } },
        onError: (errors) => { step.value = Math.min(...Object.keys(errors).map(stepOf)); window.scrollTo({ top: 0, behavior: 'smooth' }); },
    });
}
</script>

<template>
    <Head title="Start your application" />
    <div class="container-cc max-w-3xl py-8 sm:py-12">
        <h1 class="text-2xl font-bold sm:text-3xl">Start your application</h1>

        <!-- progress -->
        <ol class="mt-6 grid grid-cols-4 gap-2" aria-label="Progress">
            <li v-for="(s, i) in steps" :key="s">
                <div :class="['h-1.5 rounded-full', i + 1 <= step ? 'bg-brand-700' : 'bg-slate-200']"></div>
                <p :class="['mt-1.5 text-xs font-medium', i + 1 === step ? 'text-navy' : 'text-slate-500']">{{ i + 1 }}. {{ s }}</p>
            </li>
        </ol>

        <form class="card mt-6 p-5 sm:p-8" @submit.prevent="submit">
            <!-- 1: service -->
            <section v-show="step === 1" class="space-y-4">
                <h2 class="text-lg font-semibold">What do you need?</h2>
                <input v-model="q" type="search" class="input" placeholder="Search by country or service..." />
                <p v-if="err('service_id')" class="text-sm text-red-600" role="alert">{{ err('service_id') }}</p>
                <ul class="max-h-96 divide-y divide-slate-100 overflow-y-auto rounded-xl border border-slate-200">
                    <li v-for="s in filtered" :key="s.id">
                        <button
                            type="button"
                            :class="['flex w-full items-center gap-3 px-4 py-3 text-left text-sm transition hover:bg-brand-50', form.service_id === s.id ? 'bg-brand-50' : '']"
                            @click="form.service_id = s.id"
                        >
                            <Flag v-if="s.iso" :iso="s.iso" :size="28" />
                            <span v-else class="h-7 w-7 shrink-0 rounded-full bg-brand-100"></span>
                            <span class="flex-1"><span class="block font-medium text-navy">{{ s.title }}</span><span v-if="s.type" class="text-xs text-slate-500">{{ s.type }}</span></span>
                            <span v-if="form.service_id === s.id" class="text-xs font-bold text-brand-700">Selected</span>
                        </button>
                    </li>
                    <li v-if="!filtered.length" class="px-4 py-6 text-center text-sm">No match. <a href="/contact-us/" class="font-semibold text-brand-700 underline">Contact us</a> and we will help.</li>
                </ul>
            </section>

            <!-- 2: details -->
            <section v-show="step === 2" class="space-y-4">
                <h2 class="text-lg font-semibold">Your details</h2>
                <div v-if="service" class="flex items-center gap-2 rounded-lg bg-surface px-3 py-2 text-sm"><Flag v-if="service.iso" :iso="service.iso" :size="22" /> <span class="font-medium text-navy">{{ service.title }}</span></div>
                <Field label="Full name" :error="err('full_name')" for="full_name" required><input id="full_name" v-model="form.full_name" :class="['input', err('full_name') ? 'input-error' : '']" autocomplete="name" /></Field>
                <Field label="Email" :error="err('email')" for="email" required hint="We send confirmations and progress updates here."><input id="email" v-model="form.email" type="email" :readonly="signedIn" :class="['input', err('email') ? 'input-error' : '']" autocomplete="email" /></Field>
                <Field label="Phone / WhatsApp" :error="err('phone')" required><PhoneInput v-model="form.phone" :error="!!err('phone')" /></Field>
                <Field label="Which country are you applying from?" :error="err('location')" required><CountryPicker v-model="form.location" :error="!!err('location')" /></Field>
                <details class="group rounded-xl border border-slate-200 open:border-brand-300 open:bg-brand-50/30">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-4 py-3 font-display text-sm font-bold text-navy">
                        <span class="flex items-center gap-2"><History class="h-4 w-4 text-brand-600" /> More details {{ prefill ? '(pre-filled from your profile)' : '(optional, speeds things up)' }}</span>
                        <span class="text-xs font-semibold text-brand-700 group-open:hidden">Show</span><span class="hidden text-xs font-semibold text-brand-700 group-open:inline">Hide</span>
                    </summary>
                    <div class="grid gap-4 px-4 pb-4 sm:grid-cols-2">
                        <Field label="Address" :error="err('address_line1')" class="sm:col-span-2"><input v-model="form.address_line1" class="input" autocomplete="address-line1" /></Field>
                        <Field label="City" :error="err('city')"><input v-model="form.city" class="input" autocomplete="address-level2" /></Field>
                        <Field label="Postal code" :error="err('postal_code')"><input v-model="form.postal_code" class="input" autocomplete="postal-code" /></Field>
                        <Field label="Profession" :error="err('profession')"><input v-model="form.profession" class="input" /></Field>
                        <Field label="Nationality" :error="err('nationality')"><input v-model="form.nationality" class="input" /></Field>
                        <Field label="Maiden / other surnames" :error="err('maiden_name')"><input v-model="form.maiden_name" class="input" /></Field>
                        <Field label="ID / passport number" :error="err('id_number')"><input v-model="form.id_number" class="input" /></Field>
                    </div>
                </details>
                <Field label="Anything we should know? (optional)" :error="err('message')" for="message"><textarea id="message" v-model="form.message" rows="3" class="input" maxlength="3000"></textarea></Field>
            </section>

            <!-- 3: documents -->
            <section v-show="step === 3" class="space-y-5">
                <h2 class="text-lg font-semibold">Documents</h2>
                <p class="text-sm">Upload what you have now. You can add or replace documents later from your account, and send originals by courier where required.</p>
                <div v-for="r in service?.requirements || []" :key="r.id">
                    <FileDrop
                        :label="r.label"
                        :help="r.help"
                        :required="r.required"
                        :model-value="form.documents[r.id] ?? null"
                        :error="form.errors['documents.' + r.id]"
                        @update:model-value="(f) => setDoc(r.id, f)"
                    />
                    <div v-if="saved.length" class="mt-2 flex items-center gap-2 rounded-lg bg-brand-50 px-3 py-2 text-sm">
                        <FolderOpen class="h-4 w-4 shrink-0 text-brand-600" />
                        <select class="w-full bg-transparent text-sm font-medium text-navy outline-none" :value="form.saved_documents[r.id] ?? ''" @change="chooseSaved(r.id, $event.target.value)">
                            <option value="">Or use a document saved in my profile...</option>
                            <option v-for="d in saved" :key="d.id" :value="d.id">{{ d.label }} ({{ d.name }})</option>
                        </select>
                    </div>
                </div>
                <FileDrop v-model="form.extra_documents" multiple :label="service?.requirements?.length ? 'Other supporting documents' : 'Supporting documents'" :error="form.errors.extra_documents" />
            </section>

            <!-- 4: review -->
            <section v-show="step === 4" class="space-y-4">
                <h2 class="text-lg font-semibold">Review &amp; submit</h2>
                <dl class="divide-y divide-slate-100 rounded-xl border border-slate-200 text-sm">
                    <div class="flex justify-between gap-4 px-4 py-2.5"><dt>Service</dt><dd class="text-right font-medium text-navy">{{ service?.title }}</dd></div>
                    <div class="flex justify-between gap-4 px-4 py-2.5"><dt>Name</dt><dd class="font-medium text-navy">{{ form.full_name }}</dd></div>
                    <div class="flex justify-between gap-4 px-4 py-2.5"><dt>Email</dt><dd class="font-medium text-navy">{{ form.email }}</dd></div>
                    <div class="flex justify-between gap-4 px-4 py-2.5"><dt>Phone</dt><dd class="font-medium text-navy">{{ form.phone }}</dd></div>
                    <div class="flex justify-between gap-4 px-4 py-2.5"><dt>Applying from</dt><dd class="font-medium text-navy">{{ form.location }}</dd></div>
                    <div class="flex justify-between gap-4 px-4 py-2.5"><dt>Documents</dt><dd class="font-medium text-navy">{{ docCount }} attached</dd></div>
                </dl>

                <div v-if="signedIn" class="space-y-2 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">
                    <p>You are signed in, so this application will appear in your account.</p>
                    <label class="flex items-center gap-2 font-medium"><input v-model="form.save_profile" type="checkbox" class="rounded border-green-400" /> Save my details to my profile for next time</label>
                </div>
                <template v-else>
                    <div class="rounded-lg bg-brand-50 px-4 py-3 text-sm text-brand-900">
                        Create a password to follow your application online. Already registered? <Link href="/login" class="font-semibold underline">Sign in first</Link>.
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <Field label="Password" :error="err('password')" required><input v-model="form.password" type="password" class="input" autocomplete="new-password" /></Field>
                        <Field label="Confirm password" required><input v-model="form.password_confirmation" type="password" class="input" autocomplete="new-password" /></Field>
                    </div>
                    <label class="flex items-start gap-2 text-sm">
                        <input v-model="form.terms" type="checkbox" class="mt-0.5 rounded border-slate-300" />
                        <span>I accept the <a href="/terms-conditions/" target="_blank" class="font-medium text-brand-700 underline">terms &amp; conditions</a> and <a href="/privacy/" target="_blank" class="font-medium text-brand-700 underline">privacy policy</a>.</span>
                    </label>
                    <p v-if="err('terms')" class="text-xs text-red-600" role="alert">{{ err('terms') }}</p>
                </template>
                <p v-if="form.errors.email" class="text-sm text-red-600" role="alert">{{ form.errors.email }}</p>
            </section>

            <!-- nav -->
            <div class="mt-8 flex items-center justify-between gap-3">
                <button v-if="step > 1" type="button" class="btn btn-outline" @click="back">Back</button>
                <span v-else></span>
                <button v-if="step < 4" type="button" class="btn btn-primary" @click="next">Continue</button>
                <button v-else type="submit" class="btn btn-accent px-6" :disabled="form.processing">
                    {{ form.processing ? 'Submitting...' : 'Submit application' }}
                </button>
            </div>
            <div v-if="form.progress" class="mt-4 h-1.5 overflow-hidden rounded-full bg-slate-200"><div class="h-full bg-brand-700 transition-all" :style="{ width: form.progress.percentage + '%' }"></div></div>
        </form>
    </div>
</template>
