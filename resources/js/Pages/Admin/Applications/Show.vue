<script setup>
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import Flag from '../../../Components/Flag.vue';
import StatusBadge from '../../../Components/StatusBadge.vue';

const props = defineProps({ application: Object, progress: Array, details: { type: Array, default: () => [] }, statuses: Array, staff: Array, events: Array, documents: Array, messages: Array });
const a = props.application;
const base = `/admin/applications/${a.id}`;

const status = useForm({ status: a.status, note: '', is_public: true, notify: true });
const details = useForm({ assigned_to: a.assigned_to || '', courier_name: a.courier_name || '', courier_tracking: a.courier_tracking || '' });
const msg = useForm({ body: '', internal: false });

const saveStatus = () => status.post(`${base}/status`, { preserveScroll: true, onSuccess: () => status.reset('note') });
const saveDetails = () => details.post(`${base}/details`, { preserveScroll: true });
const sendMsg = () => msg.post(`${base}/messages`, { preserveScroll: true, onSuccess: () => msg.reset('body') });

function review(d, value) {
    let note = '';
    if (value === 'rejected') {
        note = window.prompt('Reason for rejecting (the applicant will be told):', '') ?? null;
        if (note === null) return;
    }
    router.post(`/admin/documents/${d.id}/review`, { status: value, review_note: note }, { preserveScroll: true });
}
function remove() {
    if (window.confirm('Delete this application and its documents record? This cannot be undone.')) router.delete(base);
}
const docColor = { pending: 'bg-amber-100 text-amber-800', approved: 'bg-green-100 text-green-800', rejected: 'bg-red-100 text-red-800' };
const dot = { done: 'bg-brand-700 text-white', current: 'bg-accent text-navy ring-4 ring-accent/30', todo: 'bg-slate-200 text-slate-500' };
</script>

<template>
    <Head :title="a.reference" />
    <Link href="/admin/applications" class="text-sm font-medium text-brand-700 hover:underline">&larr; All applications</Link>

    <div class="mt-3 flex flex-wrap items-start justify-between gap-3">
        <div class="flex items-center gap-3">
            <Flag v-if="a.iso" :iso="a.iso" :size="44" />
            <div><h1 class="text-xl font-bold sm:text-2xl">{{ a.title }}</h1><p class="text-sm">{{ a.reference }} &middot; {{ a.submitted_at }}</p></div>
        </div>
        <StatusBadge :label="a.status_label" :color="a.status_color" />
    </div>

    <ol class="card mt-5 grid grid-cols-7 gap-1 p-4">
        <li v-for="(s, i) in progress" :key="s.key" class="text-center">
            <span :class="['mx-auto grid h-8 w-8 place-items-center rounded-full text-xs font-bold', dot[s.state]]">{{ s.state === 'done' ? '✓' : i + 1 }}</span>
            <p class="mt-1.5 hidden text-[11px] leading-tight sm:block">{{ s.label }}</p>
        </li>
    </ol>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <section class="card p-5">
                <h2 class="font-semibold">Applicant</h2>
                <dl class="mt-3 grid gap-x-6 gap-y-3 text-sm sm:grid-cols-2">
                    <div><dt class="text-xs">Name</dt><dd class="font-medium text-navy">{{ a.full_name }}</dd></div>
                    <div><dt class="text-xs">Email</dt><dd><a :href="'mailto:' + a.email" class="font-medium text-brand-700 hover:underline">{{ a.email }}</a></dd></div>
                    <div><dt class="text-xs">Phone</dt><dd class="font-medium text-navy">{{ a.phone || '—' }}</dd></div>
                    <div><dt class="text-xs">Applying from</dt><dd class="font-medium text-navy">{{ a.location || '—' }}</dd></div>
                    <div><dt class="text-xs">Portal account</dt><dd class="font-medium text-navy">{{ a.has_account ? 'Yes' : 'No (guest enquiry)' }}</dd></div>
                    <div v-if="a.subject"><dt class="text-xs">Subject</dt><dd class="font-medium text-navy">{{ a.subject }}</dd></div>
                </dl>
                <div v-if="a.message" class="mt-4 rounded-lg bg-surface p-3 text-sm"><p class="whitespace-pre-line">{{ a.message }}</p></div>
                <div v-if="details.length" class="mt-4 border-t border-slate-100 pt-4">
                    <p class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-500">Additional details supplied</p>
                    <dl class="grid gap-x-6 gap-y-2 text-sm sm:grid-cols-2"><div v-for="d in details" :key="d.label"><dt class="text-xs text-slate-500">{{ d.label }}</dt><dd class="font-medium text-navy">{{ d.value }}</dd></div></dl>
                </div>
            </section>

            <section class="card p-5">
                <h2 class="font-semibold">Documents</h2>
                <ul v-if="documents.length" class="mt-3 divide-y divide-slate-100 rounded-xl border border-slate-200 text-sm">
                    <li v-for="d in documents" :key="d.id" class="flex flex-wrap items-center justify-between gap-2 px-4 py-3">
                        <div class="min-w-0">
                            <a :href="'/documents/' + d.id" target="_blank" class="block truncate font-medium text-brand-700 hover:underline">{{ d.name }}</a>
                            <span class="text-xs">{{ d.label }} &middot; {{ d.size }}</span>
                            <p v-if="d.review_note" class="text-xs text-red-700">{{ d.review_note }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span :class="['rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize', docColor[d.status]]">{{ d.status }}</span>
                            <button class="btn btn-outline btn-sm" @click="review(d, 'approved')">Approve</button>
                            <button class="btn btn-ghost btn-sm text-red-600" @click="review(d, 'rejected')">Reject</button>
                        </div>
                    </li>
                </ul>
                <p v-else class="mt-3 text-sm">No documents uploaded.</p>
            </section>

            <section class="card p-5">
                <h2 class="font-semibold">Messages &amp; notes</h2>
                <div class="mt-3 space-y-3">
                    <div v-for="m in messages" :key="m.id" :class="['rounded-xl px-4 py-2.5 text-sm', m.internal ? 'border border-dashed border-amber-300 bg-amber-50' : m.staff ? 'bg-brand-50' : 'bg-surface']">
                        <p class="whitespace-pre-line text-navy">{{ m.body }}</p>
                        <p class="mt-1 text-[11px] text-slate-500">{{ m.author }} &middot; {{ m.at }} <span v-if="m.internal" class="font-semibold text-amber-700">&middot; internal note</span></p>
                    </div>
                    <p v-if="!messages.length" class="text-sm">No messages.</p>
                </div>
                <form class="mt-4 space-y-2" @submit.prevent="sendMsg">
                    <textarea v-model="msg.body" rows="3" class="input" placeholder="Write to the applicant, or tick internal to keep a private note..." required></textarea>
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <label class="flex items-center gap-2 text-sm"><input v-model="msg.internal" type="checkbox" class="rounded border-slate-300" /> Internal note (not visible to applicant)</label>
                        <button class="btn btn-primary btn-sm" :disabled="msg.processing">{{ msg.internal ? 'Save note' : 'Send message' }}</button>
                    </div>
                </form>
            </section>
        </div>

        <div class="space-y-6">
            <section class="card p-5">
                <h2 class="font-semibold">Update progress</h2>
                <form class="mt-3 space-y-3" @submit.prevent="saveStatus">
                    <select v-model="status.status" class="input"><option v-for="s in statuses" :key="s.value" :value="s.value">{{ s.label }}</option></select>
                    <textarea v-model="status.note" rows="3" class="input" placeholder="Note shown on the applicant's timeline (optional)"></textarea>
                    <label class="flex items-center gap-2 text-sm"><input v-model="status.is_public" type="checkbox" class="rounded border-slate-300" /> Visible to applicant</label>
                    <label class="flex items-center gap-2 text-sm"><input v-model="status.notify" type="checkbox" class="rounded border-slate-300" :disabled="!status.is_public" /> Email the applicant</label>
                    <button class="btn btn-primary w-full" :disabled="status.processing">Save status</button>
                </form>
            </section>

            <section class="card p-5">
                <h2 class="font-semibold">Assignment &amp; courier</h2>
                <form class="mt-3 space-y-3" @submit.prevent="saveDetails">
                    <select v-model="details.assigned_to" class="input"><option value="">Unassigned</option><option v-for="u in staff" :key="u.id" :value="u.id">{{ u.name }}</option></select>
                    <input v-model="details.courier_name" class="input" placeholder="Courier (e.g. DHL, Aramex)" />
                    <input v-model="details.courier_tracking" class="input" placeholder="Tracking number" />
                    <button class="btn btn-outline w-full" :disabled="details.processing">Save</button>
                </form>
            </section>

            <section class="card p-5">
                <h2 class="font-semibold">History</h2>
                <ol class="mt-3 space-y-3 border-l-2 border-brand-100 pl-4 text-sm">
                    <li v-for="e in events" :key="e.id">
                        <p class="font-medium text-navy">{{ e.label || 'Note' }} <span v-if="!e.public" class="text-xs font-normal text-amber-700">(internal)</span></p>
                        <p v-if="e.note">{{ e.note }}</p>
                        <p class="text-xs text-slate-500">{{ e.at }}<span v-if="e.by"> &middot; {{ e.by }}</span></p>
                    </li>
                </ol>
            </section>

            <button v-if="$page.props.auth.user.is_super" class="btn btn-ghost btn-sm text-red-600" @click="remove">Delete application</button>
        </div>
    </div>
</template>
