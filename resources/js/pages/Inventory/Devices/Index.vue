<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import {
    Laptop,
    Plus,
    PencilLine,
    Trash2,
    Eye,
    Shield,
    HardDrive,
} from 'lucide-vue-next';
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

type DeviceItem = {
    id: number;
    name: string;
    type?: string;
    assigned_to?: string;
    ip_address?: string;
    mac_address?: string;
    serial_number?: string;
    specs?: string;
    os?: string;
    windows_product_key?: string;
    notes?: string;
    credentials_count?: number;
};

type Props = {
    devices: DeviceItem[];
};

defineProps<Props>();
</script>

<template>
    <AppLayout :breadcrumbs="[{ title: 'Inventory', href: '/inventory' }, { title: 'Devices & PCs', href: '/devices' }]">
        <Head title="Perangkat & PC Workspace" />

        <div class="mx-auto flex w-full max-w-7xl flex-col gap-6">
            <!-- Header Banner -->
            <div
                class="rounded-4xl border border-white/70 bg-white/85 p-6 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] backdrop-blur-xl dark:border-white/10 dark:bg-slate-950/75"
            >
                <p class="text-xs font-semibold tracking-[0.2em] text-slate-500 uppercase dark:text-slate-400">
                    Inventory &bull; Devices & PCs
                </p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950 dark:text-white">
                    Manajemen Perangkat & Komputer
                </h1>
                <p class="mt-2 max-w-2xl text-sm text-slate-600 dark:text-slate-300">
                    Kelola data komputer, laptop kantor, alamat IP, penanggung jawab karyawan, serial number, serta lisensi Windows Product Key terenkripsi.
                </p>
            </div>

            <section class="grid gap-6 xl:grid-cols-[380px_minmax(0,1fr)]">
                <!-- Add Device Form -->
                <Card class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75">
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2 text-lg">
                            <Plus class="size-5" />
                            Tambah Perangkat Baru
                        </CardTitle>
                        <CardDescription>Daftarkan laptop atau PC baru ke dalam inventaris kantor.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Form
                            action="/devices"
                            method="post"
                            class="space-y-4"
                            reset-on-success
                            v-slot="{ errors, processing }"
                        >
                            <div class="space-y-2">
                                <Label for="device-name">Nama Perangkat *</Label>
                                <Input id="device-name" name="name" placeholder="cth. LAPTOP-FINANCE-01" required />
                                <InputError :message="errors.name" />
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div class="space-y-2">
                                    <Label for="device-type">Tipe</Label>
                                    <select
                                        id="device-type"
                                        name="type"
                                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs transition-[color,box-shadow] outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                                    >
                                        <option value="Laptop">Laptop</option>
                                        <option value="Desktop">Desktop PC</option>
                                        <option value="Workstation">Workstation</option>
                                        <option value="Tablet">Tablet</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                    <InputError :message="errors.type" />
                                </div>

                                <div class="space-y-2">
                                    <Label for="device-assigned">Karyawan / Divisi</Label>
                                    <Input id="device-assigned" name="assigned_to" placeholder="cth. Febrian Daffa" />
                                    <InputError :message="errors.assigned_to" />
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div class="space-y-2">
                                    <Label for="device-ip">Alamat IP</Label>
                                    <Input id="device-ip" name="ip_address" placeholder="192.168.1.100" />
                                    <InputError :message="errors.ip_address" />
                                </div>

                                <div class="space-y-2">
                                    <Label for="device-serial">Serial Number</Label>
                                    <Input id="device-serial" name="serial_number" placeholder="SN12345678" />
                                    <InputError :message="errors.serial_number" />
                                </div>
                            </div>

                            <div class="space-y-2">
                                <Label for="device-specs">Spesifikasi Hardware</Label>
                                <Input id="device-specs" name="specs" placeholder="Core i7 13th Gen, 16GB RAM, 512GB SSD" />
                                <InputError :message="errors.specs" />
                            </div>

                            <div class="space-y-2">
                                <Label for="device-os">Sistem Operasi (OS)</Label>
                                <Input id="device-os" name="os" placeholder="Windows 11 Pro 64-bit" />
                                <InputError :message="errors.os" />
                            </div>

                            <div class="space-y-2">
                                <Label for="device-win-key">Windows Product Key (Opsional & Terenkripsi)</Label>
                                <Input id="device-win-key" name="windows_product_key" type="password" placeholder="XXXXX-XXXXX-XXXXX-XXXXX-XXXXX" />
                                <InputError :message="errors.windows_product_key" />
                            </div>

                            <div class="space-y-2">
                                <Label for="device-notes">Catatan Tambahan</Label>
                                <textarea
                                    id="device-notes"
                                    name="notes"
                                    rows="2"
                                    class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs transition-[color,box-shadow] outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                                    placeholder="Keterangan garansi, lokasi, dll."
                                ></textarea>
                                <InputError :message="errors.notes" />
                            </div>

                            <Button type="submit" class="w-full" :disabled="processing">
                                <Plus class="size-4" />
                                Simpan Perangkat
                            </Button>
                        </Form>
                    </CardContent>
                </Card>

                <!-- Devices List -->
                <Card class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75">
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2 text-lg">
                            <Laptop class="size-5" />
                            Daftar Perangkat Terdaftar
                        </CardTitle>
                        <CardDescription>{{ devices.length }} unit komputer & laptop tercatat.</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div v-if="devices.length > 0" class="space-y-3">
                            <details
                                v-for="dev in devices"
                                :key="dev.id"
                                class="group rounded-2xl border border-slate-200 bg-slate-50/80 p-4 dark:border-white/10 dark:bg-white/5"
                            >
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <div class="rounded-xl bg-indigo-500/10 p-2.5 text-indigo-600 dark:text-indigo-400">
                                            <Laptop class="size-5" />
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <h3 class="font-semibold text-slate-950 dark:text-white">{{ dev.name }}</h3>
                                                <span class="rounded-full bg-slate-200 px-2 py-0.5 text-xs text-slate-700 dark:bg-white/10 dark:text-slate-300 font-medium">
                                                    {{ dev.type || 'Laptop' }}
                                                </span>
                                            </div>
                                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                                Dipegang oleh: <strong class="text-slate-700 dark:text-slate-200">{{ dev.assigned_to || 'Belum diassign' }}</strong>
                                                <span v-if="dev.ip_address" class="ml-2 font-mono text-indigo-600 dark:text-indigo-400">IP: {{ dev.ip_address }}</span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <Link :href="`/devices/${dev.id}`">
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
                                    :action="`/devices/${dev.id}`"
                                    method="put"
                                    class="mt-4 border-t border-slate-200/60 pt-4 space-y-4 dark:border-white/10"
                                    v-slot="{ errors, processing }"
                                >
                                    <div class="grid gap-3 md:grid-cols-2">
                                        <div class="space-y-1">
                                            <Label :for="`dev-name-${dev.id}`">Nama Perangkat</Label>
                                            <Input :id="`dev-name-${dev.id}`" name="name" :default-value="dev.name" required />
                                            <InputError :message="errors.name" />
                                        </div>
                                        <div class="space-y-1">
                                            <Label :for="`dev-type-${dev.id}`">Tipe</Label>
                                            <select
                                                :id="`dev-type-${dev.id}`"
                                                name="type"
                                                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs transition-[color,box-shadow] outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                                            >
                                                <option value="Laptop" :selected="dev.type === 'Laptop'">Laptop</option>
                                                <option value="Desktop" :selected="dev.type === 'Desktop'">Desktop PC</option>
                                                <option value="Workstation" :selected="dev.type === 'Workstation'">Workstation</option>
                                                <option value="Tablet" :selected="dev.type === 'Tablet'">Tablet</option>
                                                <option value="Lainnya" :selected="dev.type === 'Lainnya'">Lainnya</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="grid gap-3 md:grid-cols-2">
                                        <div class="space-y-1">
                                            <Label :for="`dev-assigned-${dev.id}`">Karyawan / Divisi</Label>
                                            <Input :id="`dev-assigned-${dev.id}`" name="assigned_to" :default-value="dev.assigned_to" />
                                        </div>
                                        <div class="space-y-1">
                                            <Label :for="`dev-ip-${dev.id}`">Alamat IP</Label>
                                            <Input :id="`dev-ip-${dev.id}`" name="ip_address" :default-value="dev.ip_address" />
                                        </div>
                                    </div>

                                    <div class="grid gap-3 md:grid-cols-2">
                                        <div class="space-y-1">
                                            <Label :for="`dev-sn-${dev.id}`">Serial Number</Label>
                                            <Input :id="`dev-sn-${dev.id}`" name="serial_number" :default-value="dev.serial_number" />
                                        </div>
                                        <div class="space-y-1">
                                            <Label :for="`dev-os-${dev.id}`">OS Version</Label>
                                            <Input :id="`dev-os-${dev.id}`" name="os" :default-value="dev.os" />
                                        </div>
                                    </div>

                                    <div class="space-y-1">
                                        <Label :for="`dev-specs-${dev.id}`">Spesifikasi</Label>
                                        <Input :id="`dev-specs-${dev.id}`" name="specs" :default-value="dev.specs" />
                                    </div>

                                    <div class="space-y-1">
                                        <Label :for="`dev-win-${dev.id}`">Update Windows Product Key (Kosongkan jika tidak diubah)</Label>
                                        <Input :id="`dev-win-${dev.id}`" name="windows_product_key" type="password" placeholder="Kosongkan jika tidak diubah" />
                                    </div>

                                    <div class="flex items-center justify-between pt-2">
                                        <Form :action="`/devices/${dev.id}`" method="delete" v-slot="{ processing: deleting }">
                                            <Button
                                                type="submit"
                                                variant="outline"
                                                size="sm"
                                                class="border-red-200 text-red-600 hover:bg-red-50 hover:text-red-700 dark:border-red-500/30 dark:text-red-300 dark:hover:bg-red-500/10"
                                                :disabled="deleting"
                                            >
                                                <Trash2 class="size-3.5" />
                                                Hapus Perangkat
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
                            Belum ada perangkat terdaftar. Tambahkan perangkat pertama Anda melalui formulir di samping.
                        </div>
                    </CardContent>
                </Card>
            </section>
        </div>
    </AppLayout>
</template>
