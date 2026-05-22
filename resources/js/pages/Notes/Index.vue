<script setup lang="ts">
import { Form, Head, Link, usePage } from '@inertiajs/vue3';
import DOMPurify from 'dompurify';
import {
    AlertCircle,
    ArrowUpDown,
    BookText,
    CalendarDays,
    Check,
    FilePlus2,
    Filter,
    PencilLine,
    Plus,
    Eye,
} from 'lucide-vue-next';
// import { marked } from 'marked';
import { computed, reactive, ref } from 'vue';
import InputError from '@/Components/InputError.vue';
import RichTextEditor from '@/Components/RichTextEditor.vue';
import { Button } from '@/Components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/Components/ui/card';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import {
    store as createNote,
    update as updateNote,
    index as notesIndex,
} from '@/routes/notes';

type TagItem = {
    id: number;
    name: string;
    color: string;
};

type AttachmentItem = {
    id: number;
    filename: string;
    url: string;
    mime_type: string;
    size: number;
    is_image: boolean;
};

type NoteItem = {
    id: number;
    title: string;
    content: string | null;
    visibility: 'public' | 'private' | string;
    created_at?: string;
    user?: {
        id: number;
        name: string;
    } | null;
    tags: TagItem[];
    attachments: AttachmentItem[];
};

type Props = {
    notes: {
        data: NoteItem[];
        current_page: number;
        last_page: number;
        links: {
            url: string | null;
            label: string;
            active: boolean;
        }[];
    };
    tags: TagItem[];
    filters: {
        search?: string | null;
        tags?: Array<string | number> | null;
        date?: string | null;
    };
};

const props = defineProps<Props>();
const page = usePage<{ auth: { user: { id: number } } }>();

console.log('Received props:', props);

const currentUserId = computed(() => page.props.auth.user.id);
const selectedFilterTagIds = computed(
    () => new Set((props.filters.tags ?? []).map((tagId) => String(tagId))),
);
const selectedFilterTagLabel = computed(() => {
    const selectedTags = props.tags.filter((tag) =>
        selectedFilterTagIds.value.has(String(tag.id)),
    );

    if (selectedTags.length === 0) {
        return 'Pilih tag';
    }

    if (selectedTags.length <= 2) {
        return selectedTags.map((tag) => tag.name).join(', ');
    }

    return `${selectedTags.length} tag dipilih`;
});
const editingNoteId = ref<number | null>(null);

const noteForm = reactive({
    title: '',
    content: '',
    visibility: 'public' as 'public' | 'private',
    tagIds: [] as number[],
});

const activeNoteForm = computed(() =>
    editingNoteId.value
        ? updateNote.form(editingNoteId.value)
        : createNote.form(),
);

const resetNoteForm = () => {
    editingNoteId.value = null;
    noteForm.title = '';
    noteForm.content = '';
    noteForm.visibility = 'public';
    noteForm.tagIds = [];
};

const startEditing = (note: NoteItem) => {
    editingNoteId.value = note.id;
    noteForm.title = note.title;
    noteForm.content = note.content ?? '';
    noteForm.visibility = note.visibility === 'private' ? 'private' : 'public';
    noteForm.tagIds = note.tags.map((tag) => tag.id);

    document.getElementById('note-form')?.scrollIntoView({
        behavior: 'smooth',
        block: 'start',
    });
};

const toggleTag = (tagId: number, checked: boolean) => {
    noteForm.tagIds = checked
        ? Array.from(new Set([...noteForm.tagIds, tagId]))
        : noteForm.tagIds.filter((selectedTagId) => selectedTagId !== tagId);
};

const renderContent = (html: string | null | undefined) => {
    if (!html) {
        return '';
    }

    return DOMPurify.sanitize(html);
};

const previewContent = (html: string | null | undefined, maxLength = 160) => {
    if (!html) {
        return 'Tidak ada isi catatan.';
    }

    const plainText = html
        .replace(/<[^>]*>/g, ' ') // hapus semua HTML tags
        .replace(/&nbsp;/g, ' ')
        .replace(/&amp;/g, '&')
        .replace(/&lt;/g, '<')
        .replace(/&gt;/g, '>')
        .replace(/&quot;/g, '"')
        .replace(/\s+/g, ' ')
        .trim();

    if (plainText.length <= maxLength) {
        return plainText;
    }

    return `${plainText.slice(0, maxLength).trimEnd()}...`;
};

const visibilityOptions = [
    { value: 'public', label: 'Public' },
    { value: 'private', label: 'Private' },
] as const;

const humanFileSize = (size: number) => {
    if (size < 1024) {
        return `${size} B`;
    }

    const units = ['KB', 'MB', 'GB'];
    let value = size / 1024;
    let unitIndex = 0;

    while (value >= 1024 && unitIndex < units.length - 1) {
        value /= 1024;
        unitIndex += 1;
    }

    return `${value.toFixed(value >= 10 ? 0 : 1)} ${units[unitIndex]}`;
};

const formatNoteDate = (date: string) =>
    new Intl.DateTimeFormat('id-ID', {
        dateStyle: 'medium',
        timeStyle: 'short',
    }).format(new Date(date));
</script>

<template>
    <Head title="Notes" />

    <div class="mx-auto flex w-full max-w-7xl flex-col gap-6">
        <div
            class="flex flex-col gap-3 rounded-4xl border border-white/70 bg-white/85 p-6 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] backdrop-blur-xl lg:flex-row lg:items-end lg:justify-between dark:border-white/10 dark:bg-slate-950/75"
        >
            <div class="space-y-2">
                <p
                    class="text-xs font-semibold tracking-[0.2em] text-slate-500 uppercase dark:text-slate-400"
                >
                    Notes
                </p>
                <h1
                    class="text-3xl font-semibold tracking-tight text-slate-950 dark:text-white"
                >
                    Kelola catatan tim
                </h1>
                <p class="max-w-2xl text-sm text-slate-600 dark:text-slate-300">
                    Buat, cari, dan perbarui catatan dengan tag, lampiran, dan
                    visibilitas yang jelas.
                </p>
            </div>
            <div
                class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400"
            >
                <Filter class="size-4" />
                <span>{{ notes.data.length }} catatan tampil</span>
            </div>
        </div>

        <!-- <section class="gap-6"> -->
        <Card
            class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75"
        >
            <CardHeader>
                <CardTitle class="flex items-center gap-2 text-lg">
                    <FilePlus2 class="size-5" />
                    Catatan baru
                </CardTitle>
                <CardDescription
                    >Buat catatan baru berikut tag dan lampiran jika
                    dibutuhkan.</CardDescription
                >
            </CardHeader>
            <CardContent>
                <Form
                    id="note-form"
                    :key="editingNoteId ?? 'create'"
                    v-bind="activeNoteForm"
                    :onSuccess="resetNoteForm"
                    enctype="multipart/form-data"
                    class="space-y-4"
                    v-slot="{ errors, processing }"
                >
                    <div class="space-y-2">
                        <div class="flex items-center justify-between gap-3">
                            <Label for="note-title">Judul</Label>
                            <span
                                v-if="editingNoteId"
                                class="rounded-full bg-amber-100 px-2.5 py-1 text-[11px] font-medium text-amber-700 dark:bg-amber-500/15 dark:text-amber-200"
                            >
                                Mode edit
                            </span>
                        </div>
                        <Input
                            id="note-title"
                            name="title"
                            v-model="noteForm.title"
                            placeholder="Misalnya: Rapat sprint"
                        />
                        <InputError :message="errors.title" />
                    </div>

                    <div class="space-y-2">
                        <Label for="note-content">Isi</Label>
                        <RichTextEditor v-model="noteForm.content" />
                        <!-- Field hidden untuk submit form -->
                        <input
                            type="hidden"
                            name="content"
                            :value="noteForm.content"
                        />
                        <InputError :message="errors.content" />
                    </div>

                    <div class="space-y-2">
                        <Label for="note-visibility">Visibilitas</Label>
                        <select
                            id="note-visibility"
                            name="visibility"
                            :value="noteForm.visibility"
                            @change="
                                noteForm.visibility = (
                                    $event.target as HTMLSelectElement
                                ).value as 'public' | 'private'
                            "
                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs transition-[color,box-shadow] outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                        >
                            <option
                                v-for="option in visibilityOptions"
                                :key="option.value"
                                :value="option.value"
                            >
                                {{ option.label }}
                            </option>
                        </select>
                        <InputError :message="errors.visibility" />
                    </div>

                    <div class="space-y-3">
                        <Label>Tag</Label>
                        <div
                            class="flex gap-2 rounded-xl border border-dashed border-slate-200 p-3 dark:border-white/10"
                        >
                            <label
                                v-for="tag in tags"
                                :key="tag.id"
                                class="flex items-center gap-3 rounded-lg px-2 py-1.5 text-sm hover:bg-slate-50 dark:hover:bg-white/5"
                            >
                                <input
                                    type="checkbox"
                                    name="tag_ids[]"
                                    :value="tag.id"
                                    :checked="noteForm.tagIds.includes(tag.id)"
                                    @change="
                                        toggleTag(
                                            tag.id,
                                            ($event.target as HTMLInputElement)
                                                .checked,
                                        )
                                    "
                                    class="size-4 rounded border-slate-300 text-slate-950 focus:ring-slate-950 dark:border-slate-700 dark:text-white"
                                />
                                <span
                                    class="inline-flex size-2.5 rounded-full"
                                    :style="{ backgroundColor: tag.color }"
                                ></span>
                                <span>{{ tag.name }}</span>
                            </label>
                        </div>
                        <InputError :message="errors.tag_ids" />
                    </div>

                    <div class="space-y-2">
                        <Label for="note-files">Lampiran</Label>
                        <Input
                            id="note-files"
                            type="file"
                            name="files[]"
                            multiple
                        />
                        <InputError :message="errors.files" />
                    </div>

                    <div class="flex justify-end gap-2">
                        <Button
                            v-if="editingNoteId"
                            type="button"
                            variant="outline"
                            @click="resetNoteForm"
                        >
                            Batal edit
                        </Button>
                        <Button
                            type="submit"
                            class="flex"
                            :disabled="processing"
                        >
                            <Plus v-if="!editingNoteId" class="size-4" />
                            <Check v-else class="size-4" />
                            {{
                                editingNoteId
                                    ? 'Perbarui catatan'
                                    : 'Simpan catatan'
                            }}
                        </Button>
                    </div>
                </Form>
            </CardContent>
        </Card>

        <div class="space-y-4">
            <Card
                class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75"
            >
                <CardHeader>
                    <CardTitle class="flex items-center gap-2 text-lg">
                        <BookText class="size-5" />
                        Filter
                    </CardTitle>
                    <CardDescription
                        >Cari berdasarkan judul, isi, atau tag
                        tertentu.</CardDescription
                    >
                </CardHeader>
                <CardContent>
                    <Form
                        v-bind="notesIndex.form()"
                        method="get"
                        class=""
                        v-slot="{ processing }"
                    >
                        <div
                            class="grid gap-4 md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_220px_auto] md:items-end"
                        >
                            <div class="space-y-2">
                                <Label for="search">Pencarian</Label>
                                <Input
                                    id="search"
                                    name="search"
                                    :default-value="filters.search ?? ''"
                                    placeholder="Cari catatan"
                                />
                            </div>
                            <div class="space-y-2">
                                <Label for="date">Tanggal</Label>
                                <div class="relative">
                                    <CalendarDays
                                        class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-slate-400"
                                    />
                                    <Input
                                        id="date"
                                        type="date"
                                        name="date"
                                        :default-value="filters.date ?? ''"
                                        class="pl-9"
                                    />
                                </div>
                            </div>
                            <div class="space-y-3 md:col-span-2">
                                <Label>Tag (bisa pilih lebih dari satu)</Label>
                                <details class="group relative">
                                    <summary
                                        class="flex h-10 cursor-pointer list-none items-center justify-between rounded-xl border border-dashed border-slate-200 bg-white px-3 text-sm text-slate-700 shadow-xs transition hover:bg-slate-50 dark:border-white/10 dark:bg-slate-950 dark:text-slate-200 dark:hover:bg-slate-900"
                                    >
                                        <span class="truncate">{{
                                            selectedFilterTagLabel
                                        }}</span>
                                        <ArrowUpDown
                                            class="size-4 shrink-0 text-slate-400 transition group-open:rotate-180"
                                        />
                                    </summary>

                                    <div
                                        class="absolute z-20 mt-2 w-full rounded-xl border border-slate-200 bg-white p-2 shadow-lg dark:border-white/10 dark:bg-slate-950"
                                    >
                                        <div
                                            class="max-h-56 space-y-1 overflow-auto pr-1"
                                        >
                                            <label
                                                v-for="tag in tags"
                                                :key="tag.id"
                                                class="flex items-center gap-2 rounded-md px-2 py-1.5 text-sm hover:bg-slate-50 dark:hover:bg-white/5"
                                            >
                                                <input
                                                    type="checkbox"
                                                    name="tags[]"
                                                    :value="tag.id"
                                                    :checked="
                                                        selectedFilterTagIds.has(
                                                            String(tag.id),
                                                        )
                                                    "
                                                    class="size-4 rounded border-slate-300 text-slate-950 focus:ring-slate-950 dark:border-slate-700 dark:text-white"
                                                />
                                                <span
                                                    class="inline-flex size-2.5 rounded-full"
                                                    :style="{
                                                        backgroundColor:
                                                            tag.color,
                                                    }"
                                                ></span>
                                                <span class="truncate">{{
                                                    tag.name
                                                }}</span>
                                            </label>
                                        </div>
                                    </div>
                                </details>
                            </div>
                        </div>
                        <div class="mt-4 flex justify-end gap-2">
                            <Button
                                as-child
                                variant="outline"
                                class="text-slate-600 dark:text-slate-300"
                            >
                                <Link :href="notesIndex()">Hapus filter</Link>
                            </Button>
                            <Button
                                type="submit"
                                variant="secondary"
                                :disabled="processing"
                            >
                                <Filter class="size-4" />
                                Terapkan
                            </Button>
                        </div>
                    </Form>
                </CardContent>
            </Card>

            <div v-if="notes.data.length > 0" class="space-y-4">
                <details
                    v-for="note in props.notes.data"
                    :key="note.id"
                    class="group rounded-[1.75rem] border border-white/70 bg-white/90 p-5 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] backdrop-blur-xl transition hover:-translate-y-0.5 hover:shadow-[0_30px_90px_-50px_rgba(15,23,42,0.4)] dark:border-white/10 dark:bg-slate-950/75"
                >
                    <summary
                        class="flex cursor-pointer list-none items-start justify-between gap-4"
                    >
                        <div class="space-y-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2
                                    class="text-lg font-semibold text-slate-950 dark:text-white"
                                >
                                    {{ note.title }}
                                </h2>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <span
                                    v-for="tag in note.tags"
                                    :key="tag.id"
                                    class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700 dark:bg-white/5 dark:text-slate-200"
                                >
                                    <span
                                        class="size-2 rounded-full"
                                        :style="{
                                            backgroundColor: tag.color,
                                        }"
                                    ></span>
                                    {{ tag.name }}
                                </span>
                            </div>

                            <div
                                class="max-w-3xl text-sm leading-6 text-slate-600 group-open:hidden dark:text-slate-300"
                            >
                                <p class="line-clamp-3 whitespace-pre-line">
                                    {{ previewContent(note.content) }}
                                </p>
                            </div>
                            <div
                                class="flex flex-wrap items-center gap-3 text-xs text-slate-500 dark:text-slate-400"
                            >
                                <span
                                    class="rounded-full bg-slate-100 px-1.5 py-0.5 text-xs tracking-wide text-slate-600 dark:bg-white/5 dark:text-slate-300"
                                    >{{ note.visibility }}</span
                                >
                                <span
                                    class="rounded-full bg-slate-100 px-1.5 py-0.5 text-xs tracking-wide text-slate-600 dark:bg-white/5 dark:text-slate-300"
                                    v-if="note.user"
                                    >ditulis oleh {{ note.user.name }}</span
                                >
                                <span
                                    class="rounded-full bg-slate-100 px-1.5 py-0.5 text-xs tracking-wide text-slate-600 dark:bg-white/5 dark:text-slate-300"
                                    v-if="note.created_at"
                                    >{{ formatNoteDate(note.created_at) }}</span
                                >
                                <span
                                    class="rounded-full bg-slate-100 px-1.5 py-0.5 text-xs tracking-wide text-slate-600 dark:bg-white/5 dark:text-slate-300"
                                    v-if="note.attachments.length"
                                    >{{
                                        note.attachments.length
                                    }}
                                    lampiran</span
                                >
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="flex items-center gap-2">
                                <button
                                    v-if="note.user?.id === currentUserId"
                                    type="button"
                                    class="inline-flex items-center gap-1 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:border-slate-300 hover:bg-slate-50 dark:border-white/10 dark:bg-white/5 dark:text-slate-200 dark:hover:bg-white/10"
                                    @click.stop="startEditing(note)"
                                >
                                    <PencilLine class="size-3.5" />
                                    Edit
                                </button>
                            </div>
                            <ArrowUpDown
                                class="mt-1 size-4 shrink-0 text-slate-400 transition group-open:rotate-180"
                            />
                        </div>
                    </summary>

                    <div class="mt-5 gap-6">
                        <div class="grid grid-cols-3 gap-6">
                            <div
                                class="col-span-2 space-y-3 rounded-2xl border border-slate-200 bg-slate-50/70 p-4 dark:border-white/10 dark:bg-white/5"
                            >
                                <div
                                    v-html="renderContent(note.content)"
                                    class="note-content prose max-w-none text-sm dark:prose-invert"
                                />
                            </div>

                            <div v-if="note.attachments.length">
                                <div
                                    v-for="attachment in note.attachments"
                                    :key="attachment.id"
                                    class="rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-white/10 dark:bg-white/5"
                                >
                                    <div
                                        class="flex items-start justify-between gap-3"
                                    >
                                        <div>
                                            <p
                                                class="font-medium text-slate-900 dark:text-white"
                                            >
                                                {{ attachment.filename }}
                                            </p>
                                            <p
                                                class="mt-1 text-xs text-slate-500 dark:text-slate-400"
                                            >
                                                {{
                                                    humanFileSize(
                                                        attachment.size,
                                                    )
                                                }}
                                                · {{ attachment.mime_type }}
                                            </p>
                                        </div>
                                        <a
                                            :href="attachment.url"
                                            target="_blank"
                                            rel="noreferrer"
                                            class="mt-3 inline-flex text-sm font-medium text-slate-900 underline decoration-slate-300 underline-offset-4 dark:text-white dark:decoration-slate-600"
                                        >
                                            <Eye class="size-4" />
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <p
                                v-else
                                class="h-fit rounded-2xl border border-dashed border-slate-200 px-4 py-3 text-sm text-slate-500 dark:border-white/10 dark:text-slate-400"
                            >
                                Tidak ada lampiran.
                            </p>
                        </div>
                    </div>
                </details>
            </div>
            <Card
                v-else
                class="border-dashed border-slate-300 bg-white/80 shadow-none dark:border-white/10 dark:bg-white/5"
            >
                <CardContent
                    class="flex flex-col items-center justify-center gap-3 py-16 text-center"
                >
                    <AlertCircle class="size-10 text-slate-400" />
                    <div class="space-y-1">
                        <p
                            class="text-lg font-semibold text-slate-900 dark:text-white"
                        >
                            Belum ada catatan
                        </p>
                        <p class="text-sm text-slate-500 dark:text-slate-400">
                            Gunakan form untuk mulai menambahkan catatan
                            pertama.
                        </p>
                    </div>
                </CardContent>
            </Card>
            <div
                v-if="notes.last_page > 1"
                class="flex items-center justify-center gap-1"
            >
                <template v-for="link in notes.links" :key="link.label">
                    <Link
                        v-if="link.url"
                        :href="link.url"
                        preserve-scroll
                        class="inline-flex h-9 min-w-9 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 text-sm text-slate-700 transition hover:bg-slate-50 dark:border-white/10 dark:bg-white/5 dark:text-slate-200 dark:hover:bg-white/10"
                        :class="{
                            'border-slate-950 hover:bg-slate-200 dark:border-white dark:bg-white dark:text-slate-950':
                                link.active,
                        }"
                    >
                        <span v-html="link.label" />
                    </Link>
                    <span
                        v-else
                        class="inline-flex h-9 min-w-9 items-center justify-center rounded-xl px-3 text-sm text-slate-400"
                        v-html="link.label"
                    />
                </template>
            </div>
        </div>
        <!-- </section> -->
    </div>
</template>
