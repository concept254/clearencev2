<script setup>
import { onBeforeUnmount, ref, watch } from 'vue';
import { EditorContent, useEditor } from '@tiptap/vue-3';
import StarterKit from '@tiptap/starter-kit';
import Link from '@tiptap/extension-link';
import Image from '@tiptap/extension-image';
import Underline from '@tiptap/extension-underline';
import Youtube from '@tiptap/extension-youtube';
import Placeholder from '@tiptap/extension-placeholder';
import {
    Bold, Italic, Underline as UnderlineIcon, Heading2, Heading3, List, ListOrdered, Quote, Link2, ImagePlus, Images,
    Youtube as YoutubeIcon, Undo2, Redo2, Code2, Minus,
} from 'lucide-vue-next';

const props = defineProps({ modelValue: { type: String, default: '' }, placeholder: { type: String, default: 'Start writing...' }, minHeight: { type: String, default: '320px' } });
const emit = defineEmits(['update:modelValue']);

// Image with an "alignment" attribute that the public site understands (left / right / center / full).
const AlignedImage = Image.extend({
    addAttributes() {
        return {
            ...this.parent?.(),
            'data-align': {
                default: null,
                parseHTML: (el) => el.getAttribute('data-align'),
                renderHTML: (attrs) => (attrs['data-align'] ? { 'data-align': attrs['data-align'] } : {}),
            },
        };
    },
});

const source = ref(false);
const sourceText = ref('');
const library = ref(false);
const images = ref([]);
const busy = ref(false);
const fileInput = ref(null);

const editor = useEditor({
    content: props.modelValue,
    extensions: [
        StarterKit.configure({ heading: { levels: [2, 3, 4] } }),
        Underline,
        Link.configure({ openOnClick: false, autolink: true, HTMLAttributes: { rel: 'noopener' } }),
        AlignedImage.configure({ HTMLAttributes: { loading: 'lazy' } }),
        Youtube.configure({ nocookie: true, width: 640, height: 360 }),
        Placeholder.configure({ placeholder: props.placeholder }),
    ],
    editorProps: { attributes: { class: 'prose-cc prose-check focus:outline-none px-5 py-4', style: `min-height:${props.minHeight}` } },
    onUpdate: ({ editor }) => emit('update:modelValue', editor.isEmpty ? '' : editor.getHTML()),
});

watch(() => props.modelValue, (v) => {
    if (editor.value && !source.value && v !== (editor.value.isEmpty ? '' : editor.value.getHTML())) editor.value.commands.setContent(v || '', false);
});
onBeforeUnmount(() => editor.value?.destroy());

const xsrf = () => decodeURIComponent((document.cookie.split('; ').find((c) => c.startsWith('XSRF-TOKEN=')) || '').split('=')[1] || '');

async function upload(file) {
    busy.value = true;
    try {
        const body = new FormData();
        body.append('file', file);
        const res = await fetch('/admin/media/upload', { method: 'POST', body, headers: { 'X-XSRF-TOKEN': xsrf(), Accept: 'application/json' }, credentials: 'same-origin' });
        if (!res.ok) throw new Error('Upload failed');
        const data = await res.json();
        editor.value.chain().focus().setImage({ src: data.url, alt: data.name.replace(/\.[^.]+$/, '') }).run();
    } catch (e) {
        window.alert('The image could not be uploaded (max 8 MB; jpg, png, webp, gif, svg).');
    } finally {
        busy.value = false;
    }
}
const pickFile = (e) => { const f = e.target.files[0]; if (f) upload(f); e.target.value = ''; };

async function openLibrary() {
    library.value = true;
    const res = await fetch('/admin/media/images', { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
    images.value = res.ok ? await res.json() : [];
}
function insertFromLibrary(img) {
    editor.value.chain().focus().setImage({ src: img.url, alt: img.name.replace(/\.[^.]+$/, '') }).run();
    library.value = false;
}
function setLink() {
    const prev = editor.value.getAttributes('link').href || '';
    const url = window.prompt('Link address (leave empty to remove):', prev);
    if (url === null) return;
    if (url === '') editor.value.chain().focus().extendMarkRange('link').unsetLink().run();
    else editor.value.chain().focus().extendMarkRange('link').setLink({ href: url }).run();
}
function addVideo() {
    const url = window.prompt('YouTube video link:');
    if (url) editor.value.chain().focus().setYoutubeVideo({ src: url }).run();
}
const align = (value) => editor.value.chain().focus().updateAttributes('image', { 'data-align': value }).run();

function toggleSource() {
    if (!source.value) {
        sourceText.value = editor.value.isEmpty ? '' : editor.value.getHTML();
    } else {
        editor.value.commands.setContent(sourceText.value || '', false);
        emit('update:modelValue', sourceText.value);
    }
    source.value = !source.value;
}
watch(sourceText, (v) => { if (source.value) emit('update:modelValue', v); });

const btn = (active) => ['grid h-9 w-9 place-items-center rounded-lg text-slate-600 transition hover:bg-brand-50 hover:text-brand-700 disabled:opacity-40', active ? 'bg-brand-100 text-brand-800' : ''];
</script>

<template>
    <div class="overflow-hidden rounded-xl border border-slate-300 bg-white focus-within:border-brand-500 focus-within:ring-2 focus-within:ring-brand-500/20">
        <div v-if="editor" class="flex flex-wrap items-center gap-0.5 border-b border-slate-200 bg-slate-50 px-2 py-1.5">
            <template v-if="!source">
                <button type="button" title="Heading" :class="btn(editor.isActive('heading', { level: 2 }))" @click="editor.chain().focus().toggleHeading({ level: 2 }).run()"><Heading2 class="h-4 w-4" /></button>
                <button type="button" title="Sub heading" :class="btn(editor.isActive('heading', { level: 3 }))" @click="editor.chain().focus().toggleHeading({ level: 3 }).run()"><Heading3 class="h-4 w-4" /></button>
                <span class="mx-1 h-5 w-px bg-slate-300"></span>
                <button type="button" title="Bold" :class="btn(editor.isActive('bold'))" @click="editor.chain().focus().toggleBold().run()"><Bold class="h-4 w-4" /></button>
                <button type="button" title="Italic" :class="btn(editor.isActive('italic'))" @click="editor.chain().focus().toggleItalic().run()"><Italic class="h-4 w-4" /></button>
                <button type="button" title="Underline" :class="btn(editor.isActive('underline'))" @click="editor.chain().focus().toggleUnderline().run()"><UnderlineIcon class="h-4 w-4" /></button>
                <span class="mx-1 h-5 w-px bg-slate-300"></span>
                <button type="button" title="Bullet list" :class="btn(editor.isActive('bulletList'))" @click="editor.chain().focus().toggleBulletList().run()"><List class="h-4 w-4" /></button>
                <button type="button" title="Numbered list" :class="btn(editor.isActive('orderedList'))" @click="editor.chain().focus().toggleOrderedList().run()"><ListOrdered class="h-4 w-4" /></button>
                <button type="button" title="Quote" :class="btn(editor.isActive('blockquote'))" @click="editor.chain().focus().toggleBlockquote().run()"><Quote class="h-4 w-4" /></button>
                <button type="button" title="Divider" :class="btn(false)" @click="editor.chain().focus().setHorizontalRule().run()"><Minus class="h-4 w-4" /></button>
                <span class="mx-1 h-5 w-px bg-slate-300"></span>
                <button type="button" title="Link" :class="btn(editor.isActive('link'))" @click="setLink"><Link2 class="h-4 w-4" /></button>
                <button type="button" title="Upload image" :class="btn(false)" :disabled="busy" @click="fileInput.click()"><ImagePlus class="h-4 w-4" /></button>
                <button type="button" title="Choose from media library" :class="btn(false)" @click="openLibrary"><Images class="h-4 w-4" /></button>
                <button type="button" title="Embed YouTube video" :class="btn(false)" @click="addVideo"><YoutubeIcon class="h-4 w-4" /></button>
                <input ref="fileInput" type="file" accept="image/*" class="hidden" @change="pickFile" />
                <template v-if="editor.isActive('image')">
                    <span class="mx-1 h-5 w-px bg-slate-300"></span>
                    <span class="px-1 text-xs font-semibold text-slate-500">Image:</span>
                    <button v-for="a in [['left', 'Left'], ['center', 'Center'], ['right', 'Right'], ['full', 'Full width']]" :key="a[0]" type="button"
                            :class="['rounded-md px-2 py-1 text-xs font-semibold', editor.getAttributes('image')['data-align'] === a[0] ? 'bg-brand-700 text-white' : 'bg-white text-slate-700 ring-1 ring-slate-300 hover:bg-brand-50']" @click="align(a[0])">{{ a[1] }}</button>
                </template>
                <span class="mx-1 h-5 w-px bg-slate-300"></span>
                <button type="button" title="Undo" :class="btn(false)" :disabled="!editor.can().undo()" @click="editor.chain().focus().undo().run()"><Undo2 class="h-4 w-4" /></button>
                <button type="button" title="Redo" :class="btn(false)" :disabled="!editor.can().redo()" @click="editor.chain().focus().redo().run()"><Redo2 class="h-4 w-4" /></button>
            </template>
            <button type="button" class="ml-auto flex h-9 items-center gap-1.5 rounded-lg px-2.5 text-xs font-semibold text-slate-600 hover:bg-brand-50" :class="source ? 'bg-brand-100 text-brand-800' : ''" @click="toggleSource"><Code2 class="h-4 w-4" /> {{ source ? 'Back to editor' : 'HTML' }}</button>
        </div>

        <textarea v-if="source" v-model="sourceText" class="block w-full border-0 px-5 py-4 font-mono text-xs leading-relaxed outline-none" :style="{ minHeight }" spellcheck="false"></textarea>
        <EditorContent v-show="!source" :editor="editor" />

        <!-- library modal -->
        <div v-if="library" class="fixed inset-0 z-[60] grid place-items-center bg-black/50 p-4" @click.self="library = false">
            <div class="max-h-[80vh] w-full max-w-3xl overflow-y-auto rounded-2xl bg-white p-5 shadow-2xl">
                <div class="mb-4 flex items-center justify-between"><h3 class="font-display text-lg font-bold">Media library</h3><button type="button" class="rounded-lg px-3 py-1 text-sm font-semibold hover:bg-slate-100" @click="library = false">Close</button></div>
                <p v-if="!images.length" class="py-10 text-center text-sm text-slate-500">No images yet. Use the upload button to add one.</p>
                <div class="grid grid-cols-3 gap-3 sm:grid-cols-4">
                    <button v-for="i in images" :key="i.id" type="button" class="group overflow-hidden rounded-xl border border-slate-200 hover:border-brand-500" @click="insertFromLibrary(i)">
                        <img :src="i.url" :alt="i.name" class="aspect-square w-full object-cover transition group-hover:scale-105" />
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<style>
.ProseMirror p.is-editor-empty:first-child::before { content: attr(data-placeholder); float: left; color: #94a3b8; pointer-events: none; height: 0; }
.ProseMirror img.ProseMirror-selectednode { outline: 3px solid #1a7fb0; }
.ProseMirror [data-youtube-video] { margin: 1rem 0; }
</style>
