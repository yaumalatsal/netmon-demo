<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import {
    Activity,
    ArrowLeft,
    Check,
    Copy,
    Eye,
    EyeOff,
    Key,
    Laptop,
    Plus,
    ShieldAlert,
    Trash2,
    Lock,
} from 'lucide-vue-next';
import { ref } from 'vue';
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

type CredentialItem = {
    id: number;
    label: string;
    username?: string;
};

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
    notes?: string;
    credentials: CredentialItem[];
};

type Props = {
    device: DeviceItem;
};

const props = defineProps<Props>();

// State for revealed secrets
const revealedProductKey = ref<string | null>(null);
const revealingKey = ref(false);
const copiedKey = ref(false);

const revealedSecrets = ref<Record<number, string>>({});
const revealingCredId = ref<number | null>(null);

// Reveal Product Key
const handleRevealProductKey = async () => {
    revealingKey.value = true;
    try {
        const response = await fetch(`/devices/${props.device.id}/reveal-product-key`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content || '',
                'Accept': 'application/json',
            },
        });
        const data = await response.json();
        revealedProductKey.value = data.product_key || 'Product Key tidak diset / kosong';
    } catch (e) {
        console.error(e);
    } finally {
        revealingKey.value = false;
    }
};

const copyProductKey = () => {
    if (revealedProductKey.value) {
        navigator.clipboard.writeText(revealedProductKey.value);
        copiedKey.value = true;
        setTimeout(() => (copiedKey.value = false), 2000);
    }
};

// Reveal Credential Secret
const handleRevealCredential = async (credId: number) => {
    revealingCredId.value = credId;
    try {
        const response = await fetch(`/credentials/${credId}/reveal`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content || '',
                'Accept': 'application/json',
            },
        });
        const data = await response.json();
        revealedSecrets.value[credId] = data.secret;
    } catch (e) {
        console.error(e);
    } finally {
        revealingCredId.value = null;
    }
};
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Inventory', href: '/inventory' },
            { title: 'Devices & PCs', href: '/devices' },
            { title: device.name, href: `/devices/${device.id}` },
        ]"
    >
        <Head :title="`Detail Perangkat - ${device.name}`" />

        <div class="mx-auto flex w-full max-w-6xl flex-col gap-6">
            <!-- Back button & Header -->
            <div class="flex items-center justify-between">
                <Link href="/devices">
                    <Button variant="ghost" size="sm" class="gap-2 text-slate-600 dark:text-slate-300">
                        <ArrowLeft class="size-4" />
                        Kembali ke Daftar Perangkat
                    </Button>
                </Link>
            </div>

            <!-- Main Device Overview Banner -->
            <div
                class="rounded-4xl border border-white/70 bg-white/85 p-6 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] backdrop-blur-xl dark:border-white/10 dark:bg-slate-950/75"
            >
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-4">
                        <div class="rounded-2xl bg-indigo-500/10 p-4 text-indigo-600 dark:text-indigo-400">
                            <Laptop class="size-8" />
                        </div>
                        <div>
                            <div class="flex items-center gap-3">
                                <h1 class="text-2xl font-bold text-slate-950 dark:text-white">{{ device.name }}</h1>
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 dark:bg-white/10 dark:text-slate-200">
                                    {{ device.type || 'Laptop/PC' }}
                                </span>
                            </div>
                            <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                                Penanggung Jawab: <strong class="text-slate-900 dark:text-white">{{ device.assigned_to || 'Belum diassign' }}</strong>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Details Grid -->
            <div class="grid gap-6 md:grid-cols-2">
                <!-- Hardware & Network Specifications -->
                <Card class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75">
                    <CardHeader>
                        <CardTitle class="text-lg">Spesifikasi & Jaringan</CardTitle>
                        <CardDescription>Informasi teknis perangkat lunak dan keras.</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div class="flex justify-between border-b border-slate-100 pb-2 dark:border-white/5">
                            <span class="text-sm text-slate-500 dark:text-slate-400">Alamat IP</span>
                            <span class="font-mono text-sm font-semibold text-indigo-600 dark:text-indigo-400">{{ device.ip_address || '-' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-slate-100 pb-2 dark:border-white/5">
                            <span class="text-sm text-slate-500 dark:text-slate-400">MAC Address</span>
                            <span class="font-mono text-sm font-semibold text-slate-900 dark:text-white">{{ device.mac_address || '-' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-slate-100 pb-2 dark:border-white/5">
                            <span class="text-sm text-slate-500 dark:text-slate-400">Serial Number</span>
                            <span class="font-mono text-sm font-semibold text-slate-900 dark:text-white">{{ device.serial_number || '-' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-slate-100 pb-2 dark:border-white/5">
                            <span class="text-sm text-slate-500 dark:text-slate-400">Sistem Operasi (OS)</span>
                            <span class="text-sm font-semibold text-slate-900 dark:text-white">{{ device.os || '-' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-slate-100 pb-2 dark:border-white/5">
                            <span class="text-sm text-slate-500 dark:text-slate-400">Hardware Specs</span>
                            <span class="text-sm text-slate-800 text-right dark:text-slate-200">{{ device.specs || '-' }}</span>
                        </div>
                        <div v-if="device.notes" class="pt-2">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider dark:text-slate-400">Catatan</span>
                            <p class="mt-1 text-sm text-slate-700 dark:text-slate-300">{{ device.notes }}</p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Encrypted Windows Product Key Section -->
                <Card class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75">
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2 text-lg">
                            <Lock class="size-5 text-indigo-500" />
                            Windows Product Key (Terenkripsi)
                        </CardTitle>
                        <CardDescription>Lisensi Windows disimpan aman secara terenkripsi. Penglihatan kunci akan dicatat di Audit Log.</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="rounded-2xl border border-indigo-500/20 bg-indigo-500/5 p-4 dark:border-indigo-500/10">
                            <div v-if="!revealedProductKey">
                                <p class="text-xs text-slate-600 dark:text-slate-300">
                                    Lisensi terkunci untuk keamanan. Klik tombol di bawah ini untuk melihat Windows Product Key.
                                </p>
                                <Button
                                    @click="handleRevealProductKey"
                                    class="mt-3 w-full gap-2 bg-indigo-600 text-white hover:bg-indigo-700"
                                    :disabled="revealingKey"
                                >
                                    <Eye class="size-4" />
                                    {{ revealingKey ? 'Membuka Lisensi...' : 'Buka & Tampilkan Product Key' }}
                                </Button>
                            </div>
                            <div v-else class="space-y-3">
                                <div class="flex items-center justify-between gap-2 rounded-xl bg-white p-3 font-mono text-sm font-bold text-slate-900 border border-slate-200 dark:bg-slate-900 dark:text-white dark:border-slate-800">
                                    <span>{{ revealedProductKey }}</span>
                                    <Button variant="ghost" size="sm" @click="copyProductKey" class="gap-1 text-xs">
                                        <Check v-if="copiedKey" class="size-3.5 text-emerald-500" />
                                        <Copy v-else class="size-3.5" />
                                        {{ copiedKey ? 'Tersalin' : 'Salin' }}
                                    </Button>
                                </div>
                                <p class="flex items-center gap-1.5 text-[11px] text-amber-600 dark:text-amber-400">
                                    <Activity class="size-3.5" />
                                    Aksi penayangan telah dicatat ke dalam Audit Log keamanan.
                                </p>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Credentials Section -->
            <Card class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75">
                <CardHeader class="flex flex-row items-center justify-between">
                    <div>
                        <CardTitle class="flex items-center gap-2 text-lg">
                            <Key class="size-5 text-rose-500" />
                            Kredensial Terkait
                        </CardTitle>
                        <CardDescription>Akun administrator, RDP, atau akses remote untuk perangkat ini.</CardDescription>
                    </div>
                </CardHeader>
                <CardContent class="space-y-6">
                    <!-- Existing Credentials List -->
                    <div v-if="device.credentials.length > 0" class="divide-y divide-slate-100 dark:divide-white/5">
                        <div v-for="cred in device.credentials" :key="cred.id" class="flex flex-col gap-3 py-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h4 class="font-semibold text-slate-950 dark:text-white">{{ cred.label }}</h4>
                                <p v-if="cred.username" class="text-xs text-slate-500 dark:text-slate-400 font-mono">
                                    Username: {{ cred.username }}
                                </p>
                            </div>
                            <div class="flex items-center gap-3">
                                <div v-if="revealedSecrets[cred.id]" class="rounded-xl bg-slate-900 px-3 py-1.5 font-mono text-xs text-emerald-400 dark:bg-slate-900">
                                    {{ revealedSecrets[cred.id] }}
                                </div>
                                <Button
                                    v-else
                                    variant="outline"
                                    size="sm"
                                    class="gap-1.5 text-xs"
                                    @click="handleRevealCredential(cred.id)"
                                    :disabled="revealingCredId === cred.id"
                                >
                                    <Eye class="size-3.5" />
                                    {{ revealingCredId === cred.id ? 'Memuat...' : 'Lihat Secret' }}
                                </Button>

                                <Form :action="`/credentials/${cred.id}`" method="delete">
                                    <Button variant="ghost" size="sm" class="text-red-500 hover:text-red-700">
                                        <Trash2 class="size-3.5" />
                                    </Button>
                                </Form>
                            </div>
                        </div>
                    </div>
                    <div v-else class="py-4 text-center text-sm text-slate-500 dark:text-slate-400">
                        Belum ada kredensial khusus yang ditautkan ke perangkat ini.
                    </div>

                    <!-- Add New Credential Form -->
                    <div class="rounded-2xl border border-slate-200/80 bg-slate-50/60 p-4 dark:border-white/10 dark:bg-white/5">
                        <h4 class="font-semibold text-sm text-slate-950 mb-3 dark:text-white">+ Tambah Kredensial Baru</h4>
                        <Form action="/credentials" method="post" class="grid gap-3 sm:grid-cols-3 sm:items-end" reset-on-success v-slot="{ errors, processing }">
                            <input type="hidden" name="credentialable_type" value="App\Models\Device" />
                            <input type="hidden" name="credentialable_id" :value="device.id" />

                            <div class="space-y-1">
                                <Label for="cred-label">Label (cth. Admin Local / RDP)</Label>
                                <Input id="cred-label" name="label" required placeholder="Label kredensial" />
                                <InputError :message="errors.label" />
                            </div>

                            <div class="space-y-1">
                                <Label for="cred-username">Username</Label>
                                <Input id="cred-username" name="username" placeholder="administrator" />
                                <InputError :message="errors.username" />
                            </div>

                            <div class="space-y-1">
                                <Label for="cred-secret">Password / Key Secret *</Label>
                                <Input id="cred-secret" name="secret" type="password" required placeholder="Password rahasia" />
                                <InputError :message="errors.secret" />
                            </div>

                            <div class="sm:col-span-3">
                                <Button type="submit" size="sm" class="w-full sm:w-auto gap-2" :disabled="processing">
                                    <Plus class="size-4" />
                                    Simpan Kredensial
                                </Button>
                            </div>
                        </Form>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
