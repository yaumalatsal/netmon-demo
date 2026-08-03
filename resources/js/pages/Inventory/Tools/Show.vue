<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import {
    Activity,
    ArrowLeft,
    Check,
    Copy,
    Eye,
    Key,
    Lock,
    Plus,
    Trash2,
    Wrench,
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

type ToolItem = {
    id: number;
    name: string;
    category?: string;
    vendor?: string;
    notes?: string;
    credentials: CredentialItem[];
};

type Props = {
    tool: ToolItem;
};

const props = defineProps<Props>();

const revealedLicenseKey = ref<string | null>(null);
const revealingKey = ref(false);
const copiedKey = ref(false);

const revealedSecrets = ref<Record<number, string>>({});
const revealingCredId = ref<number | null>(null);

const handleRevealLicenseKey = async () => {
    revealingKey.value = true;
    try {
        const response = await fetch(`/tools/${props.tool.id}/reveal-license-key`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content || '',
                'Accept': 'application/json',
            },
        });
        const data = await response.json();
        revealedLicenseKey.value = data.license_key || 'License Key tidak diset / kosong';
    } catch (e) {
        console.error(e);
    } finally {
        revealingKey.value = false;
    }
};

const copyLicenseKey = () => {
    if (revealedLicenseKey.value) {
        navigator.clipboard.writeText(revealedLicenseKey.value);
        copiedKey.value = true;
        setTimeout(() => (copiedKey.value = false), 2000);
    }
};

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
            { title: 'Tools & Software', href: '/tools' },
            { title: tool.name, href: `/tools/${tool.id}` },
        ]"
    >
        <Head :title="`Detail Software - ${tool.name}`" />

        <div class="mx-auto flex w-full max-w-6xl flex-col gap-6">
            <div class="flex items-center justify-between">
                <Link href="/tools">
                    <Button variant="ghost" size="sm" class="gap-2 text-slate-600 dark:text-slate-300">
                        <ArrowLeft class="size-4" />
                        Kembali ke Daftar Software
                    </Button>
                </Link>
            </div>

            <!-- Software Banner -->
            <div
                class="rounded-4xl border border-white/70 bg-white/85 p-6 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] backdrop-blur-xl dark:border-white/10 dark:bg-slate-950/75"
            >
                <div class="flex items-center gap-4">
                    <div class="rounded-2xl bg-emerald-500/10 p-4 text-emerald-600 dark:text-emerald-400">
                        <Wrench class="size-8" />
                    </div>
                    <div>
                        <div class="flex items-center gap-3">
                            <h1 class="text-2xl font-bold text-slate-950 dark:text-white">{{ tool.name }}</h1>
                            <span v-if="tool.category" class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 dark:bg-white/10 dark:text-slate-200">
                                {{ tool.category }}
                            </span>
                        </div>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                            Vendor: <strong class="text-slate-900 dark:text-white">{{ tool.vendor || 'Tidak ditentukan' }}</strong>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Details & Encrypted License Key Grid -->
            <div class="grid gap-6 md:grid-cols-2">
                <Card class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75">
                    <CardHeader>
                        <CardTitle class="text-lg">Informasi Software</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div class="flex justify-between border-b border-slate-100 pb-2 dark:border-white/5">
                            <span class="text-sm text-slate-500 dark:text-slate-400">Kategori</span>
                            <span class="text-sm font-semibold text-slate-900 dark:text-white">{{ tool.category || '-' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-slate-100 pb-2 dark:border-white/5">
                            <span class="text-sm text-slate-500 dark:text-slate-400">Vendor / Developer</span>
                            <span class="text-sm font-semibold text-slate-900 dark:text-white">{{ tool.vendor || '-' }}</span>
                        </div>
                        <div v-if="tool.notes" class="pt-2">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider dark:text-slate-400">Catatan</span>
                            <p class="mt-1 text-sm text-slate-700 dark:text-slate-300">{{ tool.notes }}</p>
                        </div>
                    </CardContent>
                </Card>

                <Card class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75">
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2 text-lg">
                            <Lock class="size-5 text-emerald-500" />
                            License Key (Terenkripsi)
                        </CardTitle>
                        <CardDescription>Kunci lisensi tersimpan aman. Membuka lisensi akan mencatat entri di Audit Log.</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="rounded-2xl border border-emerald-500/20 bg-emerald-500/5 p-4 dark:border-emerald-500/10">
                            <div v-if="!revealedLicenseKey">
                                <p class="text-xs text-slate-600 dark:text-slate-300">
                                    Lisensi software dalam kondisi terkunci. Klik di bawah ini untuk menampilkan License Key.
                                </p>
                                <Button
                                    @click="handleRevealLicenseKey"
                                    class="mt-3 w-full gap-2 bg-emerald-600 text-white hover:bg-emerald-700"
                                    :disabled="revealingKey"
                                >
                                    <Eye class="size-4" />
                                    {{ revealingKey ? 'Membuka Lisensi...' : 'Tampilkan License Key' }}
                                </Button>
                            </div>
                            <div v-else class="space-y-3">
                                <div class="flex items-center justify-between gap-2 rounded-xl bg-white p-3 font-mono text-sm font-bold text-slate-900 border border-slate-200 dark:bg-slate-900 dark:text-white dark:border-slate-800">
                                    <span>{{ revealedLicenseKey }}</span>
                                    <Button variant="ghost" size="sm" @click="copyLicenseKey" class="gap-1 text-xs">
                                        <Check v-if="copiedKey" class="size-3.5 text-emerald-500" />
                                        <Copy v-else class="size-3.5" />
                                        {{ copiedKey ? 'Tersalin' : 'Salin' }}
                                    </Button>
                                </div>
                                <p class="flex items-center gap-1.5 text-[11px] text-amber-600 dark:text-amber-400">
                                    <Activity class="size-3.5" />
                                    Aksi penayangan telah dicatat ke dalam Audit Log.
                                </p>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Credentials Card -->
            <Card class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2 text-lg">
                        <Key class="size-5 text-rose-500" />
                        Kredensial / Akun Terkait
                    </CardTitle>
                    <CardDescription>Akun pengguna atau login portal software ini.</CardDescription>
                </CardHeader>
                <CardContent class="space-y-6">
                    <div v-if="tool.credentials.length > 0" class="divide-y divide-slate-100 dark:divide-white/5">
                        <div v-for="cred in tool.credentials" :key="cred.id" class="flex flex-col gap-3 py-3 sm:flex-row sm:items-center sm:justify-between">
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
                        Belum ada kredensial ditautkan ke software ini.
                    </div>

                    <!-- Add New Credential Form -->
                    <div class="rounded-2xl border border-slate-200/80 bg-slate-50/60 p-4 dark:border-white/10 dark:bg-white/5">
                        <h4 class="font-semibold text-sm text-slate-950 mb-3 dark:text-white">+ Tambah Akun/Kredensial</h4>
                        <Form action="/credentials" method="post" class="grid gap-3 sm:grid-cols-3 sm:items-end" reset-on-success v-slot="{ errors, processing }">
                            <input type="hidden" name="credentialable_type" value="App\Models\Tool" />
                            <input type="hidden" name="credentialable_id" :value="tool.id" />

                            <div class="space-y-1">
                                <Label for="cred-label">Label (cth. Account Login / Admin Portal)</Label>
                                <Input id="cred-label" name="label" required placeholder="Label akun" />
                                <InputError :message="errors.label" />
                            </div>

                            <div class="space-y-1">
                                <Label for="cred-username">Username / Email</Label>
                                <Input id="cred-username" name="username" placeholder="user@company.com" />
                                <InputError :message="errors.username" />
                            </div>

                            <div class="space-y-1">
                                <Label for="cred-secret">Password / Secret *</Label>
                                <Input id="cred-secret" name="secret" type="password" required placeholder="Password login" />
                                <InputError :message="errors.secret" />
                            </div>

                            <div class="sm:col-span-3">
                                <Button type="submit" size="sm" class="w-full sm:w-auto gap-2" :disabled="processing">
                                    <Plus class="size-4" />
                                    Simpan Kredensial Software
                                </Button>
                            </div>
                        </Form>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
