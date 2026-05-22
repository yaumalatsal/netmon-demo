<script setup lang="ts">
import StarterKit from '@tiptap/starter-kit';
import { useEditor, EditorContent } from '@tiptap/vue-3';
import { watch } from 'vue';

const props = defineProps<{ modelValue: string }>();
const emit = defineEmits<{ 'update:modelValue': [value: string] }>();

const editor = useEditor({
    content: props.modelValue,
    extensions: [StarterKit],
    onUpdate: ({ editor }) => {
        emit('update:modelValue', editor.getHTML());
    },
});

watch(
    () => props.modelValue,
    (val) => {
        if (editor.value && editor.value.getHTML() !== val) {
            editor.value.commands.setContent(val, false);
        }
    },
);
</script>

<style scoped>
:deep(.tiptap) {
    min-height: 8rem;
    width: 100%;
    outline: none;
}
</style>

<template>
    <div class="rounded-md border border-input bg-background">
        <!-- Toolbar -->
        <div class="flex flex-wrap gap-1 border-b border-input p-2">
            <button
                type="button"
                @click="editor?.chain().focus().toggleBold().run()"
                :class="{
                    'bg-slate-200 dark:bg-white/10': editor?.isActive('bold'),
                }"
                class="rounded px-2 py-1 text-sm font-bold hover:bg-slate-100 dark:hover:bg-white/10"
            >
                B
            </button>
            <button
                type="button"
                @click="editor?.chain().focus().toggleItalic().run()"
                :class="{
                    'bg-slate-200 dark:bg-white/10': editor?.isActive('italic'),
                }"
                class="rounded px-2 py-1 text-sm italic hover:bg-slate-100 dark:hover:bg-white/10"
            >
                I
            </button>
            <button
                type="button"
                @click="editor?.chain().focus().toggleStrike().run()"
                :class="{
                    'bg-slate-200 dark:bg-white/10': editor?.isActive('strike'),
                }"
                class="rounded px-2 py-1 text-sm line-through hover:bg-slate-100 dark:hover:bg-white/10"
            >
                S
            </button>
            <div class="mx-1 w-px bg-slate-200 dark:bg-white/10" />
            <button
                type="button"
                @click="
                    editor?.chain().focus().toggleHeading({ level: 1 }).run()
                "
                :class="{
                    'bg-slate-200 dark:bg-white/10': editor?.isActive(
                        'heading',
                        { level: 1 },
                    ),
                }"
                class="rounded px-2 py-1 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-white/10"
            >
                H1
            </button>
            <button
                type="button"
                @click="
                    editor?.chain().focus().toggleHeading({ level: 2 }).run()
                "
                :class="{
                    'bg-slate-200 dark:bg-white/10': editor?.isActive(
                        'heading',
                        { level: 2 },
                    ),
                }"
                class="rounded px-2 py-1 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-white/10"
            >
                H2
            </button>
            <button
                type="button"
                @click="
                    editor?.chain().focus().toggleHeading({ level: 3 }).run()
                "
                :class="{
                    'bg-slate-200 dark:bg-white/10': editor?.isActive(
                        'heading',
                        { level: 3 },
                    ),
                }"
                class="rounded px-2 py-1 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-white/10"
            >
                H3
            </button>
            <div class="mx-1 w-px bg-slate-200 dark:bg-white/10" />
            <button
                type="button"
                @click="editor?.chain().focus().toggleBulletList().run()"
                :class="{
                    'bg-slate-200 dark:bg-white/10':
                        editor?.isActive('bulletList'),
                }"
                class="rounded px-2 py-1 text-sm hover:bg-slate-100 dark:hover:bg-white/10"
            >
                • List
            </button>
            <button
                type="button"
                @click="editor?.chain().focus().toggleOrderedList().run()"
                :class="{
                    'bg-slate-200 dark:bg-white/10':
                        editor?.isActive('orderedList'),
                }"
                class="rounded px-2 py-1 text-sm hover:bg-slate-100 dark:hover:bg-white/10"
            >
                1. List
            </button>
            <div class="mx-1 w-px bg-slate-200 dark:bg-white/10" />
            <button
                type="button"
                @click="editor?.chain().focus().toggleCodeBlock().run()"
                :class="{
                    'bg-slate-200 dark:bg-white/10':
                        editor?.isActive('codeBlock'),
                }"
                class="rounded px-2 py-1 font-mono text-sm hover:bg-slate-100 dark:hover:bg-white/10"
            >
                { }
            </button>
            <button
                type="button"
                @click="editor?.chain().focus().toggleBlockquote().run()"
                :class="{
                    'bg-slate-200 dark:bg-white/10':
                        editor?.isActive('blockquote'),
                }"
                class="rounded px-2 py-1 text-sm hover:bg-slate-100 dark:hover:bg-white/10"
            >
                "
            </button>
        </div>

        <!-- Editor area -->
        <EditorContent
            :editor="editor"
            class="prose min-h-52 max-w-none px-3 py-2 text-sm focus-within:outline-none dark:prose-invert"
        />
    </div>
</template>
