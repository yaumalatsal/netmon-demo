<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { Eye, PencilLine, Plus, Server, Trash2 } from 'lucide-vue-next';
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

type ServerItem = {
    id: number;
    name: string;
    provider?: string;
    ip_address?: string;
    specs?: string;
    os?: string;
    notes?: string;
    credentials_count?: number;
};

type Props = {
    servers: ServerItem[];
};

defineProps<Props>();
</script>

<template>
    <AppLayout :breadcrumbs="[{ title: 'Inventory', href: '/inventory' }, { title: 'Servers', href: '/servers' }]">
        <Head title="Server Node Infrastructure" />

        <div class="mx-auto flex w-full max-w-7xl flex-col gap-6">
            <!-- Header Banner -->
            <div
                class="rounded-4xl border border-white/70 bg-white/85 p-6 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] backdrop-blur-xl dark:border-white/10 dark:bg-slate-950/75"
            >
                <p class="text-xs font-semibold tracking-[0.2em] text-slate-500 uppercase dark:text-slate-400">
                    Inventory &bull; Servers
                </p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950 dark:text-white">
                    Infrastruktur & Server Node
                </h1>
                <p class="mt-2 max-w-2xl text-sm text-slate-600 dark:text-slate-300">
                    Kelola data server VPS, Dedicated, Cloud Provider (AWS, GCP, DigitalOcean), alamat IP, spesifikasi, serta kredensial akses.
                </p>
            </div>

            <section class="grid gap-6 xl:grid-cols-[380px_minmax(0,1fr)]">
                <!-- Add Server Form -->
                <Card class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75">
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2 text-lg">
                            <Plus class="size-5" />
                            Tambah Server Baru
                        </CardTitle>
                        <CardDescription>Daftarkan server node baru ke inventaris.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Form
                            action="/servers"
                            method="post"
                            class="space-y-4"
                            reset-on-success
                            v-slot="{ errors, processing }"
                        >
                            <div class="space-y-2">
                                <Label for="server-name">Nama Server *</Label>
                                <Input id="server-name" name="name" placeholder="cth. App-Prod-01" required />
                                <InputError :message="errors.name" />
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div class="space-y-2">
                                    <Label for="server-provider">Provider</Label>
                                    <Input id="server-provider" name="provider" placeholder="AWS / DigitalOcean" />
                                    <InputError :message="errors.provider" />
                                </div>
                                <div class="space-y-2">
                                    <Label for="server-ip">Alamat IP</Label>
                                    <Input id="server-ip" name="ip_address" placeholder="103.124.xx.xx" />
                                    <InputError :message="errors.ip_address" />
                                </div>
                            </div>

                            <div class="space-y-2">
                                <Label for="server-specs">Spesifikasi (Specs)</Label>
                                <Input id="server-specs" name="specs" placeholder="4 vCPU, 8GB RAM, 160GB NVMe" />
                                <InputError :message="errors.specs" />
                            </div>

                            <div class="space-y-2">
                                <Label for="server-os">Sistem Operasi (OS)</Label>
                                <Input id="server-os" name="os" placeholder="Ubuntu 22.04 LTS" />
                                <InputError :message="errors.os" />
                            </div>

                            <div class="space-y-2">
                                <Label for="server-notes">Catatan Tambahan</Label>
                                <textarea
                                    id="server-notes"
                                    name="notes"
                                    rows="2"
                                    class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs transition-[color,box-shadow] outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                                    placeholder="Deskripsi fungsi server / port open"
                                ></textarea>
                                <InputError :message="errors.notes" />
                            </div>

                            <Button type="submit" class="w-full" :disabled="processing">
                                <Plus class="size-4" />
                                Simpan Server
                            </Button>
                        </Form>
                    </CardContent>
                </Card>

                <!-- Servers List -->
                <Card class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75">
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2 text-lg">
                            <Server class="size-5" />
                            Daftar Server Terdaftar
                        </CardTitle>
                        <CardDescription>{{ servers.length }} server node aktif tercatat.</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div v-if="servers.length > 0" class="space-y-3">
                            <details
                                v-for="srv in servers"
                                :key="srv.id"
                                class="group rounded-2xl border border-slate-200 bg-slate-50/80 p-4 dark:border-white/10 dark:bg-white/5"
                            >
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <div class="rounded-xl bg-cyan-500/10 p-2.5 text-cyan-600 dark:text-cyan-400">
                                            <Server class="size-5" />
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <h3 class="font-semibold text-slate-950 dark:text-white">{{ srv.name }}</h3>
                                                <span v-if="srv.provider" class="rounded-full bg-slate-200 px-2 py-0.5 text-xs text-slate-700 dark:bg-white/10 dark:text-slate-300 font-medium">
                                                    {{ srv.provider }}
                                                </span>
                                            </div>
                                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                                IP: <strong class="font-mono text-cyan-600 dark:text-cyan-400">{{ srv.ip_address || '-' }}</strong>
                                                <span v-if="srv.os" class="ml-2">OS: {{ srv.os }}</span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <Link :href="`/servers/${srv.id}`">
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
                                    :action="`/servers/${srv.id}`"
                                    method="put"
                                    class="mt-4 border-t border-slate-200/60 pt-4 space-y-4 dark:border-white/10"
                                    v-slot="{ errors, processing }"
                                >
                                    <div class="grid gap-3 md:grid-cols-2">
                                        <div class="space-y-1">
                                            <Label :for="`srv-name-${srv.id}`">Nama Server</Label>
                                            <Input :id="`srv-name-${srv.id}`" name="name" :default-value="srv.name" required />
                                            <InputError :message="errors.name" />
                                        </div>
                                        <div class="space-y-1">
                                            <Label :for="`srv-provider-${srv.id}`">Provider</Label>
                                            <Input :id="`srv-provider-${srv.id}`" name="provider" :default-value="srv.provider" />
                                        </div>
                                    </div>

                                    <div class="grid gap-3 md:grid-cols-2">
                                        <div class="space-y-1">
                                            <Label :for="`srv-ip-${srv.id}`">Alamat IP</Label>
                                            <Input :id="`srv-ip-${srv.id}`" name="ip_address" :default-value="srv.ip_address" />
                                        </div>
                                        <div class="space-y-1">
                                            <Label :for="`srv-os-${srv.id}`">Sistem Operasi (OS)</Label>
                                            <Input :id="`srv-os-${srv.id}`" name="os" :default-value="srv.os" />
                                        </div>
                                    </div>

                                    <div class="space-y-1">
                                        <Label :for="`srv-specs-${srv.id}`">Spesifikasi</Label>
                                        <Input :id="`srv-specs-${srv.id}`" name="specs" :default-value="srv.specs" />
                                    </div>

                                    <div class="space-y-1">
                                        <Label :for="`srv-notes-${srv.id}`">Catatan</Label>
                                        <textarea
                                            :id="`srv-notes-${srv.id}`"
                                            name="notes"
                                            rows="2"
                                            class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs transition-[color,box-shadow] outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                                            :value="srv.notes"
                                        ></textarea>
                                    </div>

                                    <div class="flex items-center justify-between pt-2">
                                        <Form :action="`/servers/${srv.id}`" method="delete" v-slot="{ processing: deleting }">
                                            <Button
                                                type="submit"
                                                variant="outline"
                                                size="sm"
                                                class="border-red-200 text-red-600 hover:bg-red-50 hover:text-red-700 dark:border-red-500/30 dark:text-red-300 dark:hover:bg-red-500/10"
                                                :disabled="deleting"
                                            >
                                                <Trash2 class="size-3.5" />
                                                Hapus Server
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
                            Belum ada server terdaftar. Tambahkan server pertama Anda di formulir samping.
                        </div>
                    </CardContent>
                </Card>
            </section>
        </div>
    </AppLayout>
</template>
