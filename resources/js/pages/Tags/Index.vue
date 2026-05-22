<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { PencilLine, Plus, Tags, Trash2 } from 'lucide-vue-next';
import InputError from '@/Components/InputError.vue';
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
    store as createTag,
    update as updateTag,
    destroy as deleteTag,
} from '@/routes/tags';

type TagItem = {
    id: number;
    name: string;
    color: string;
    notes_count?: number;
};

type Props = {
    tags: TagItem[];
};

defineProps<Props>();
</script>

<template>
    <Head title="Tags" />

    <div class="mx-auto flex w-full max-w-7xl flex-col gap-6">
        <div
            class="rounded-4xl border border-white/70 bg-white/85 p-6 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] backdrop-blur-xl dark:border-white/10 dark:bg-slate-950/75"
        >
            <p
                class="text-xs font-semibold tracking-[0.2em] text-slate-500 uppercase dark:text-slate-400"
            >
                Tags
            </p>
            <h1
                class="mt-2 text-3xl font-semibold tracking-tight text-slate-950 dark:text-white"
            >
                Kelola tag catatan
            </h1>
            <p
                class="mt-2 max-w-2xl text-sm text-slate-600 dark:text-slate-300"
            >
                Beri warna pada tag supaya kategori catatan lebih mudah dipindai
                di daftar utama.
            </p>
        </div>

        <section class="grid gap-6 xl:grid-cols-[340px_minmax(0,1fr)]">
            <Card
                class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75"
            >
                <CardHeader>
                    <CardTitle class="flex items-center gap-2 text-lg">
                        <Plus class="size-5" />
                        Tag baru
                    </CardTitle>
                    <CardDescription
                        >Buat tag dengan nama singkat dan warna yang mudah
                        dikenali.</CardDescription
                    >
                </CardHeader>
                <CardContent>
                    <Form
                        v-bind="createTag.form()"
                        class="space-y-4"
                        reset-on-success
                        set-defaults-on-success
                        v-slot="{ errors, processing }"
                    >
                        <div class="space-y-2">
                            <Label for="tag-name">Nama</Label>
                            <Input
                                id="tag-name"
                                name="name"
                                placeholder="Misalnya: Prioritas"
                            />
                            <InputError :message="errors.name" />
                        </div>

                        <div class="space-y-2">
                            <Label for="tag-color">Warna</Label>
                            <Input
                                id="tag-color"
                                type="color"
                                name="color"
                                class="h-11 w-full p-1"
                                default-value="#0f172a"
                            />
                            <InputError :message="errors.color" />
                        </div>

                        <Button
                            type="submit"
                            class="w-full"
                            :disabled="processing"
                        >
                            <Plus class="size-4" />
                            Simpan tag
                        </Button>
                    </Form>
                </CardContent>
            </Card>

            <div class="space-y-4">
                <Card
                    class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75"
                >
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2 text-lg">
                            <Tags class="size-5" />
                            Daftar tag
                        </CardTitle>
                        <CardDescription
                            >{{ tags.length }} tag tersedia.</CardDescription
                        >
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <details
                            v-for="tag in tags"
                            :key="tag.id"
                            class="group rounded-2xl border border-slate-200 bg-slate-50/80 p-4 dark:border-white/10 dark:bg-white/5"
                        >
                            <summary
                                class="flex cursor-pointer list-none items-center justify-between gap-3"
                            >
                                <div class="flex items-center gap-3">
                                    <span
                                        class="size-4 rounded-full ring-2 ring-white dark:ring-slate-900"
                                        :style="{ backgroundColor: tag.color }"
                                    ></span>
                                    <div>
                                        <p
                                            class="font-medium text-slate-950 dark:text-white"
                                        >
                                            {{ tag.name }}
                                        </p>
                                        <p
                                            class="text-xs text-slate-500 dark:text-slate-400"
                                        >
                                            {{ tag.notes_count ?? 0 }} catatan
                                        </p>
                                    </div>
                                </div>
                                <PencilLine
                                    class="size-4 text-slate-400 transition group-open:rotate-180"
                                />
                            </summary>

                            <Form
                                v-bind="updateTag.form(tag.id)"
                                class="mt-4 gap-4 md:items-end"
                                v-slot="{ errors, processing }"
                            >
                                <div class="space-y-2">
                                    <Label :for="`tag-name-${tag.id}`"
                                        >Nama</Label
                                    >
                                    <Input
                                        :id="`tag-name-${tag.id}`"
                                        name="name"
                                        :default-value="tag.name"
                                    />
                                    <InputError :message="errors.name" />
                                </div>
                                <div class="space-y-2">
                                    <Label :for="`tag-color-${tag.id}`"
                                        >Warna</Label
                                    >
                                    <Input
                                        :id="`tag-color-${tag.id}`"
                                        type="color"
                                        name="color"
                                        :default-value="tag.color"
                                        class="h-11 w-full p-1"
                                    />
                                    <InputError :message="errors.color" />
                                </div>
                                <div class="mt-4 flex justify-end gap-2">
                                    <Button type="submit" :disabled="processing"
                                        >Simpan</Button
                                    >
                                    <Form
                                        v-bind="deleteTag.form(tag.id)"
                                        v-slot="{ processing: deleting }"
                                    >
                                        <Button
                                            type="submit"
                                            variant="outline"
                                            class="border-red-200 text-red-600 hover:bg-red-50 hover:text-red-700 dark:border-red-500/30 dark:text-red-300 dark:hover:bg-red-500/10"
                                            :disabled="deleting"
                                        >
                                            <Trash2 class="size-4" />
                                            Hapus
                                        </Button>
                                    </Form>
                                </div>
                            </Form>
                        </details>
                    </CardContent>
                </Card>
            </div>
        </section>
    </div>
</template>
