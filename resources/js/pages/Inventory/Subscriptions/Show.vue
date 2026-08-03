<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import {
    AlertTriangle,
    ArrowLeft,
    CreditCard,
    Eye,
    Key,
    Plus,
    Trash2,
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

type SubscriptionItem = {
    id: number;
    name: string;
    vendor?: string;
    cost_per_month?: number;
    billing_cycle?: string;
    renewal_date?: string;
    owner_note?: string;
    credentials: CredentialItem[];
};

type Props = {
    subscription: SubscriptionItem;
};

const props = defineProps<Props>();

const formatDate = (dateStr?: string) => {
    if (!dateStr) return '-';
    return new Date(dateStr).toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const revealedSecrets = ref<Record<number, string>>({});
const revealingCredId = ref<number | null>(null);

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
            { title: 'Subscriptions', href: '/subscriptions' },
            { title: subscription.name, href: `/subscriptions/${subscription.id}` },
        ]"
    >
        <Head :title="`Detail Langganan - ${subscription.name}`" />

        <div class="mx-auto flex w-full max-w-6xl flex-col gap-6">
            <div class="flex items-center justify-between">
                <Link href="/subscriptions">
                    <Button variant="ghost" size="sm" class="gap-2 text-slate-600 dark:text-slate-300">
                        <ArrowLeft class="size-4" />
                        Kembali ke Daftar Langganan
                    </Button>
                </Link>
            </div>

            <!-- Header Banner -->
            <div
                class="rounded-4xl border border-white/70 bg-white/85 p-6 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] backdrop-blur-xl dark:border-white/10 dark:bg-slate-950/75"
            >
                <div class="flex items-center gap-4">
                    <div class="rounded-2xl bg-amber-500/10 p-4 text-amber-600 dark:text-amber-400">
                        <CreditCard class="size-8" />
                    </div>
                    <div>
                        <div class="flex items-center gap-3">
                            <h1 class="text-2xl font-bold text-slate-950 dark:text-white">{{ subscription.name }}</h1>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 dark:bg-white/10 dark:text-slate-200">
                                {{ subscription.billing_cycle || 'Bulanan' }}
                            </span>
                        </div>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                            Vendor: <strong class="text-slate-900 dark:text-white">{{ subscription.vendor || 'Tidak ditentukan' }}</strong>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Details Card -->
            <Card class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75">
                <CardHeader>
                    <CardTitle class="text-lg">Informasi Tagihan & Perpanjangan</CardTitle>
                </CardHeader>
                <CardContent class="grid gap-4 sm:grid-cols-2">
                    <div class="space-y-1">
                        <span class="text-xs text-slate-500 uppercase font-medium dark:text-slate-400">Biaya per Bulan</span>
                        <p class="text-lg font-bold text-slate-900 font-mono dark:text-white">
                            {{ subscription.cost_per_month ? `Rp ${Number(subscription.cost_per_month).toLocaleString('id-ID')}` : '-' }}
                        </p>
                    </div>
                    <div class="space-y-1">
                        <span class="text-xs text-slate-500 uppercase font-medium dark:text-slate-400">Tanggal Perpanjangan Berikutnya</span>
                        <p class="text-lg font-bold text-amber-600 dark:text-amber-400">
                            {{ formatDate(subscription.renewal_date) }}
                        </p>
                    </div>
                    <div class="space-y-1 sm:col-span-2">
                        <span class="text-xs text-slate-500 uppercase font-medium dark:text-slate-400">Catatan Pemilik / Penanggung Jawab</span>
                        <p class="text-sm text-slate-700 dark:text-slate-300">{{ subscription.owner_note || '-' }}</p>
                    </div>
                </CardContent>
            </Card>

            <!-- Credentials Card -->
            <Card class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2 text-lg">
                        <Key class="size-5 text-rose-500" />
                        Kredensial / Akun Layanan
                    </CardTitle>
                    <CardDescription>Akun billing / admin portal untuk mengelola perpanjangan langganan ini.</CardDescription>
                </CardHeader>
                <CardContent class="space-y-6">
                    <div v-if="subscription.credentials.length > 0" class="divide-y divide-slate-100 dark:divide-white/5">
                        <div v-for="cred in subscription.credentials" :key="cred.id" class="flex flex-col gap-3 py-3 sm:flex-row sm:items-center sm:justify-between">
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
                        Belum ada kredensial ditautkan ke langganan ini.
                    </div>

                    <!-- Add New Credential Form -->
                    <div class="rounded-2xl border border-slate-200/80 bg-slate-50/60 p-4 dark:border-white/10 dark:bg-white/5">
                        <h4 class="font-semibold text-sm text-slate-950 mb-3 dark:text-white">+ Tambah Akun/Kredensial</h4>
                        <Form action="/credentials" method="post" class="grid gap-3 sm:grid-cols-3 sm:items-end" reset-on-success v-slot="{ errors, processing }">
                            <input type="hidden" name="credentialable_type" value="App\Models\Subscription" />
                            <input type="hidden" name="credentialable_id" :value="subscription.id" />

                            <div class="space-y-1">
                                <Label for="cred-label">Label (cth. Admin Billing Portal)</Label>
                                <Input id="cred-label" name="label" required placeholder="Label akun" />
                                <InputError :message="errors.label" />
                            </div>

                            <div class="space-y-1">
                                <Label for="cred-username">Username / Email</Label>
                                <Input id="cred-username" name="username" placeholder="billing@company.com" />
                                <InputError :message="errors.username" />
                            </div>

                            <div class="space-y-1">
                                <Label for="cred-secret">Password / Secret *</Label>
                                <Input id="cred-secret" name="secret" type="password" required placeholder="Password portal" />
                                <InputError :message="errors.secret" />
                            </div>

                            <div class="sm:col-span-3">
                                <Button type="submit" size="sm" class="w-full sm:w-auto gap-2" :disabled="processing">
                                    <Plus class="size-4" />
                                    Simpan Kredensial Langganan
                                </Button>
                            </div>
                        </Form>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
