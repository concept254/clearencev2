<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import Flag from '../../Components/Flag.vue';
import StatusBadge from '../../Components/StatusBadge.vue';
import FileDrop from '../../Components/FileDrop.vue';

const props = defineProps({ application: Object, progress: Array, events: Array, documents: Array, requirements: Array, messages: Array });

const upload = useForm({ files: [], requirement_id: '' });
const send = useForm({ body: '' });

const submitUpload = () => upload.post(`/portal/applications/${props.application.id}/documents`, { forceFormData: true, preserveScroll: true, onSuccess: () => upload.reset() });
const submitMessage = () => send.post(`/portal/applications/${props.application.id}/messages`, { preserveScroll: true, onSuccess: () => send.reset() });

const docColor = { pending: 'bg-amber-100 text-amber-800', approved: 'bg-green-100 text-green-800', rejected: 'bg-red-100 text-red-800' };
const dot = { done: 'bg-brand-700 text-white', current: 'bg-accent text-navy ring-4 ring-accent/30', todo: 'bg-slate-200 text-slate-500' };
</script>

<template>
    <Head :title="application.reference" />
    <div class="container-cc max-w-5xl py-8 sm:py-12">
        <Link href="/portal" class="text-sm font-medium text-brand-700 hover:underline">&larr; My applications</Link>

        <div class="mt-3 flex flex-wrap items-start justify-between gap-3">
            <div class="flex items-center gap-3">
                <Flag v-if="application.iso" :iso="application.iso" :size="44" />
                <div>
                    <h1 class="text-xl font-bold sm:text-2xl">{{ application.title }}</h1>
                    <p class="text-sm">Reference <strong class="text-navy">{{ application.reference }}</strong> &middot; {{ application.submitted_at }}</p>
                </div>
            </div>
            <StatusBadge :label="application.status_label" :color="application.status_color" />
        </div>

        <!-- tracker -->
        <ol class="card mt-6 grid grid-cols-7 gap-1 p-4 sm:p-6" aria-label="Application progress">
            <li v-for="(s, i) in progress" :key="s.key" class="text-center">
                <div class="relative flex items-center justify-center">
                    <div v-if="i > 0" :class="['absolute right-1/2 top-1/2 h-0.5 w-full -translate-y-1/2', s.state === 'todo' ? 'bg-slate-200' : 'bg-brand-700']"></div>
                    <span :class="['relative grid h-8 w-8 place-items-center rounded-full text-xs font-bold', dot[s.state]]">{{ s.state === 'done' ? '✓' : i + 1 }}</span>
                </div>
                <p :class="['mt-2 hidden text-[11px] leading-tight sm:block', s.state === 'todo' ? 'text-slate-500' : 'font-medium text-navy']">{{ s.label }}</p>
            </li>
        </ol>
        <p class="mt-2 text-center text-xs sm:hidden">Current: {{ application.status_label }}</p>

        <div v-if="application.courier_tracking" class="mt-4 rounded-xl bg-green-50 p-4 text-sm text-green-900">
            <strong>Dispatched</strong><span v-if="application.courier_name"> via {{ application.courier_name }}</span> &middot; tracking number
            <strong>{{ application.courier_tracking }}</strong>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-5">
            <div class="space-y-6 lg:col-span-3">
                <!-- documents -->
                <section class="card p-5">
                    <h2 class="text-lg font-semibold">Documents</h2>
                    <ul v-if="requirements.length" class="mt-3 space-y-1.5 text-sm">
                        <li v-for="r in requirements" :key="r.id" class="flex items-center gap-2">
                            <span :class="['grid h-5 w-5 place-items-center rounded-full text-xs', r.uploaded ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-400']">{{ r.uploaded ? '✓' : '' }}</span>
                            <span :class="r.uploaded ? 'text-navy' : ''">{{ r.label }} <em v-if="!r.required" class="text-xs">(optional)</em></span>
                        </li>
                    </ul>
                    <ul v-if="documents.length" class="mt-4 divide-y divide-slate-100 rounded-xl border border-slate-200 text-sm">
                        <li v-for="d in documents" :key="d.id" class="flex flex-wrap items-center justify-between gap-2 px-4 py-2.5">
                            <div class="min-w-0">
                                <a :href="'/documents/' + d.id" target="_blank" class="block truncate font-medium text-brand-700 hover:underline">{{ d.name }}</a>
                                <span class="text-xs">{{ d.label }} &middot; {{ d.size }}</span>
                                <p v-if="d.review_note" class="text-xs text-red-700">{{ d.review_note }}</p>
                            </div>
                            <span :class="['rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize', docColor[d.status]]">{{ d.status }}</span>
                        </li>
                    </ul>
                    <p v-else class="mt-3 text-sm">No documents uploaded yet.</p>

                    <form class="mt-5 space-y-3 border-t border-slate-100 pt-4" @submit.prevent="submitUpload">
                        <p class="text-sm font-semibold text-navy">Upload more</p>
                        <select v-if="requirements.length" v-model="upload.requirement_id" class="input">
                            <option value="">Supporting document</option>
                            <option v-for="r in requirements" :key="r.id" :value="r.id">{{ r.label }}</option>
                        </select>
                        <FileDrop v-model="upload.files" multiple :error="upload.errors.files || upload.errors['files.0']" />
                        <button class="btn btn-primary btn-sm" :disabled="upload.processing || !upload.files.length">Upload</button>
                    </form>
                </section>

                <!-- messages -->
                <section class="card p-5">
                    <h2 class="text-lg font-semibold">Messages</h2>
                    <div class="mt-3 space-y-3">
                        <div v-for="m in messages" :key="m.id" :class="['max-w-[85%] rounded-2xl px-4 py-2.5 text-sm', m.mine ? 'ml-auto bg-brand-700 text-white' : 'bg-surface text-navy']">
                            <p class="whitespace-pre-line">{{ m.body }}</p>
                            <p :class="['mt-1 text-[11px]', m.mine ? 'text-brand-100' : 'text-slate-500']">{{ m.mine ? 'You' : m.author }} &middot; {{ m.at }}</p>
                        </div>
                        <p v-if="!messages.length" class="text-sm">No messages yet. Ask us anything about your application.</p>
                    </div>
                    <form class="mt-4 space-y-2" @submit.prevent="submitMessage">
                        <textarea v-model="send.body" rows="3" class="input" placeholder="Write a message..." required></textarea>
                        <p v-if="send.errors.body" class="text-xs text-red-600">{{ send.errors.body }}</p>
                        <button class="btn btn-primary btn-sm" :disabled="send.processing">Send</button>
                    </form>
                </section>
            </div>

            <!-- history -->
            <aside class="lg:col-span-2">
                <section class="card p-5">
                    <h2 class="text-lg font-semibold">Updates</h2>
                    <ol class="mt-4 space-y-4 border-l-2 border-brand-100 pl-4">
                        <li v-for="e in events" :key="e.id" class="relative">
                            <span class="absolute -left-[22px] top-1 h-3 w-3 rounded-full bg-brand-700 ring-4 ring-white"></span>
                            <p class="text-sm font-semibold text-navy">{{ e.label || 'Update' }}</p>
                            <p v-if="e.note" class="text-sm">{{ e.note }}</p>
                            <p class="text-xs text-slate-500">{{ e.at }}</p>
                        </li>
                    </ol>
                </section>
                <div class="card mt-6 p-5 text-sm">
                    <p class="font-semibold text-navy">Need help?</p>
                    <p class="mt-1">Quote <strong>{{ application.reference }}</strong> when you contact us.</p>
                    <a :href="$page.props.site.whatsapp" target="_blank" class="btn btn-outline btn-sm mt-3">WhatsApp us</a>
                </div>
            </aside>
        </div>
    </div>
</template>
