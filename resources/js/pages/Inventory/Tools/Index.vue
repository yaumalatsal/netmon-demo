<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { Eye, PencilLine, Plus, Trash2, Wrench } from 'lucide-vue-next';
import InputError from '@/Components/InputError.vue';
import AppLayout from '@/Layouts/AppLayout.vue';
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

type ToolItem = {
    id: number;
    name: string;
    category?: string;
    vendor?: string;
    license_key?: string;
    notes?: string;
    credentials_count?: number;
};

type Props = {
    tools: ToolItem[];
};

defineProps<Props>();
</script>

<template>
    <AppLayout :breadcrumbs="[{ title: 'Inventory', href: '/inventory' }, { title: 'Tools & Software', href: '/tools' }]">
        <Head title="Tools & Software Lisensi" />

        <div class="mx-auto flex w-full max-w-7xl flex-col gap-6">
            <!-- Header Banner -->
            <div
                class="rounded-4xl border border-white/70 bg-white/85 p-6 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] backdrop-blur-xl dark:border-white/10 dark:bg-slate-950/75"
            >
                <p class="text-xs font-semibold tracking-[0.2em] text-slate-500 uppercase dark:text-slate-400">
                    Inventory &bull; Tools & Software
                </p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950 dark:text-white">
                    Software, Aplikasi & Lisensi Tim
                </h1>
                <p class="mt-2 max-w-2xl text-sm text-slate-600 dark:text-slate-300">
                    Manajemen perangkat lunak, alat produktivitas IT, lisensi software terenkripsi, vendor, serta kredensial akun tim.
                </p>
            </div>

            <section class="grid gap-6 xl:grid-cols-[380px_minmax(0,1fr)]">
                <!-- Add Tool Form -->
                <Card class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75">
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2 text-lg">
                            <Plus class="size-5" />
                            Tambah Software Baru
                        </CardTitle>
                        <CardDescription>Daftarkan lisensi software atau tools baru.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Form
                            action="/tools"
                            method="post"
                            class="space-y-4"
                            reset-on-success
                            v-slot="{ errors, processing }"
                        >
                            <div class="space-y-2">
                                <Label for="tool-name">Nama Software / Tool *</Label>
                                <Input id="tool-name" name="name" placeholder="cth. Adobe Creative Cloud / JetBrains" required />
                                <InputError :message="errors.name" />
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div class="space-y-2">
                                    <Label for="tool-category">Kategori</Label>
                                    <Input id="tool-category" name="category" placeholder="Design / IDE / DevOps" />
                                    <InputError :message="errors.category" />
                                </div>
                                <div class="space-y-2">
                                    <Label for="tool-vendor">Vendor</Label>
                                    <Input id="tool-vendor" name="vendor" placeholder="Adobe / JetBrains Inc." />
                                    <InputError :message="errors.vendor" />
                                </div>
                            </div>

                            <div class="space-y-2">
                                <Label for="tool-license">License Key (Opsional & Terenkripsi)</Label>
                                <Input id="tool-license" name="license_key" type="password" placeholder="XXXX-XXXX-XXXX-XXXX" />
                                <InputError :message="errors.license_key" />
                            </div>

                            <div class="space-y-2">
                                <Label for="tool-notes">Catatan Tambahan</Label>
                                <textarea
                                    id="tool-notes"
                                    name="notes"
                                    rows="2"
                                    class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs transition-[color,box-shadow] outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                                    placeholder="Jumlah seat, syarat penggunaan, dll."
                                ></textarea>
                                <InputError :message="errors.notes" />
                            </div>

                            <Button type="submit" class="w-full" :disabled="processing">
                                <Plus class="size-4" />
                                Simpan Software
                            </Button>
                        </Form>
                    </CardContent>
                </Card>

                <!-- Tools List -->
                <Card class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75">
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2 text-lg">
                            <Wrench class="size-5" />
                            Daftar Tools & Software
                        </CardTitle>
                        <CardDescription>{{ tools.length }} software dan aplikasi tercatat.</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div v-if="tools.length > 0" class="space-y-3">
                            <details
                                v-for="tl in tools"
                                :key="tl.id"
                                class="group rounded-2xl border border-slate-200 bg-slate-50/80 p-4 dark:border-white/10 dark:bg-white/5"
                            >
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <div class="rounded-xl bg-emerald-500/10 p-2.5 text-emerald-600 dark:text-emerald-400">
                                            <Wrench class="size-5" />
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <h3 class="font-semibold text-slate-950 dark:text-white">{{ tl.name }}</h3>
                                                <span v-if="tl.category" class="rounded-full bg-slate-200 px-2 py-0.5 text-xs text-slate-700 dark:bg-white/10 dark:text-slate-300 font-medium">
                                                    {{ tl.category }}
                                                </span>
                                            </div>
                                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                                Vendor: <strong class="text-slate-700 dark:text-slate-200">{{ tl.vendor || '-' }}</strong>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <Link :href="`/tools/${tl.id}`">
                                            <Button variant="outline" size="sm" class="h-8 gap-1">
                                                <Eye class="size-3.5" />
                                                Detail
                                            </Button>
                                        </Link>
                                        <PencilLine class="size-4 text-slate-400 transition group-open:rotate-180" />
                                    </div>
                                </summary>

                                <!-- Edit Form -->
                                <Form
                                    :action="`/tools/${tl.id}`"
                                    method="put"
                                    class="mt-4 border-t border-slate-200/60 pt-4 space-y-4 dark:border-white/10"
                                    v-slot="{ errors, processing }"
                                >
                                    <div class="space-y-1">
                                        <Label :for="`tl-name-${tl.id}`">Nama Software</Label>
                                        <Input :id="`tl-name-${tl.id}`" name="name" :default-value="tl.name" required />
                                        <InputError :message="errors.name" />
                                    </div>

                                    <div class="grid gap-3 md:grid-cols-2">
                                        <div class="space-y-1">
                                            <Label :for="`tl-category-${tl.id}`">Kategori</Label>
                                            <Input :id="`tl-category-${tl.id}`" name="category" :default-value="tl.category" />
                                        </div>
                                        <div class="space-y-1">
                                            <Label :for="`tl-vendor-${tl.id}`">Vendor</Label>
                                            <Input :id="`tl-vendor-${tl.id}`" name="vendor" :default-value="tl.vendor" />
                                        </div>
                                    </div>

                                    <div class="space-y-1">
                                        <Label :for="`tl-license-${tl.id}`">Update License Key (Kosongkan jika tidak diubah)</Label>
                                        <Input :id="`tl-license-${tl.id}`" name="license_key" type="password" placeholder="Kosongkan jika tidak diubah" />
                                    </div>

                                    <div class="space-y-1">
                                        <Label :for="`tl-notes-${tl.id}`">Catatan</Label>
                                        <textarea
                                            :id="`tl-notes-${tl.id}`"
                                            name="notes"
                                            rows="2"
                                            class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs transition-[color,box-shadow] outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                                            :value="tl.notes"
                                        ></textarea>
                                    </div>

                                    <div class="flex items-center justify-between pt-2">
                                        <Form :action="`/tools/${tl.id}`" method="delete" v-slot="{ processing: deleting }">
                                            <Button
                                                type="submit"
                                                variant="outline"
                                                size="sm"
                                                class="border-red-200 text-red-600 hover:bg-red-50 hover:text-red-700 dark:border-red-500/30 dark:text-red-300 dark:hover:bg-red-500/10"
                                                :disabled="deleting"
                                            >
                                                <Trash2 class="size-3.5" />
                                                Hapus Tool
                                            </Button>
                                        </Form>

                                        <Button type="submit" size="sm" :disabled="processing">
                                            <PencilLine class="size-3.5" />
                                            Simpan Perubahan
                                        </Button>
                                    </div>
                                </Form>
                            </details>
                        </div>
                        <div v-else class="py-12 text-center text-sm text-slate-500 dark:text-slate-400">
                            Belum ada software terdaftar. Tambahkan software pertama Anda di formulir samping.
                        </div>
                    </CardContent>
                </Card>
            </section>
        </div>
    </AppLayout>
</template>
