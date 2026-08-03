<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import {
    AlertTriangle,
    CreditCard,
    Eye,
    PencilLine,
    Plus,
    Trash2,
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

type SubscriptionItem = {
    id: number;
    name: string;
    vendor?: string;
    cost_per_month?: number;
    billing_cycle?: string;
    renewal_date?: string;
    owner_note?: string;
    credentials_count?: number;
};

type Props = {
    subscriptions: SubscriptionItem[];
};

defineProps<Props>();

const formatDate = (dateStr?: string) => {
    if (!dateStr) return '-';
    return new Date(dateStr).toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};

const isRenewingSoon = (dateStr?: string) => {
    if (!dateStr) return false;
    const diffTime = new Date(dateStr).getTime() - new Date().getTime();
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    return diffDays >= 0 && diffDays <= 30;
};
</script>

<template>
    <AppLayout :breadcrumbs="[{ title: 'Inventory', href: '/inventory' }, { title: 'Subscriptions', href: '/subscriptions' }]">
        <Head title="Manajemen Langganan & Subscriptions" />

        <div class="mx-auto flex w-full max-w-7xl flex-col gap-6">
            <!-- Header Banner -->
            <div
                class="rounded-4xl border border-white/70 bg-white/85 p-6 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] backdrop-blur-xl dark:border-white/10 dark:bg-slate-950/75"
            >
                <p class="text-xs font-semibold tracking-[0.2em] text-slate-500 uppercase dark:text-slate-400">
                    Inventory &bull; Subscriptions
                </p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950 dark:text-white">
                    Langganan Layanan & SaaS
                </h1>
                <p class="mt-2 max-w-2xl text-sm text-slate-600 dark:text-slate-300">
                    Pantau pengeluaran langganan bulanan/tahunan, tanggal perpanjangan otomatis, vendor penyedia, serta kredensial tagihan.
                </p>
            </div>

            <section class="grid gap-6 xl:grid-cols-[380px_minmax(0,1fr)]">
                <!-- Add Subscription Form -->
                <Card class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75">
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2 text-lg">
                            <Plus class="size-5" />
                            Tambah Langganan Baru
                        </CardTitle>
                        <CardDescription>Daftarkan layanan langganan atau SaaS baru.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Form
                            action="/subscriptions"
                            method="post"
                            class="space-y-4"
                            reset-on-success
                            v-slot="{ errors, processing }"
                        >
                            <div class="space-y-2">
                                <Label for="sub-name">Nama Layanan / Langganan *</Label>
                                <Input id="sub-name" name="name" placeholder="cth. Google Workspace / ChatGPT Plus" required />
                                <InputError :message="errors.name" />
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div class="space-y-2">
                                    <Label for="sub-vendor">Vendor</Label>
                                    <Input id="sub-vendor" name="vendor" placeholder="Google / OpenAI" />
                                    <InputError :message="errors.vendor" />
                                </div>
                                <div class="space-y-2">
                                    <Label for="sub-cost">Biaya / Bulan (IDR)</Label>
                                    <Input id="sub-cost" name="cost_per_month" type="number" step="0.01" placeholder="150000" />
                                    <InputError :message="errors.cost_per_month" />
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div class="space-y-2">
                                    <Label for="sub-cycle">Siklus Tagihan</Label>
                                    <select
                                        id="sub-cycle"
                                        name="billing_cycle"
                                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs transition-[color,box-shadow] outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                                    >
                                        <option value="Monthly">Bulanan (Monthly)</option>
                                        <option value="Yearly">Tahunan (Yearly)</option>
                                        <option value="Quarterly">Triwulan (Quarterly)</option>
                                        <option value="One-Time">Sekali Bayar</option>
                                    </select>
                                    <InputError :message="errors.billing_cycle" />
                                </div>
                                <div class="space-y-2">
                                    <Label for="sub-date">Tanggal Perpanjangan</Label>
                                    <Input id="sub-date" name="renewal_date" type="date" />
                                    <InputError :message="errors.renewal_date" />
                                </div>
                            </div>

                            <div class="space-y-2">
                                <Label for="sub-note">Catatan Pemilik / Penanggung Jawab</Label>
                                <Input id="sub-note" name="owner_note" placeholder="Dikelola oleh Divisi IT / Febrian" />
                                <InputError :message="errors.owner_note" />
                            </div>

                            <Button type="submit" class="w-full" :disabled="processing">
                                <Plus class="size-4" />
                                Simpan Langganan
                            </Button>
                        </Form>
                    </CardContent>
                </Card>

                <!-- Subscriptions List -->
                <Card class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75">
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2 text-lg">
                            <CreditCard class="size-5" />
                            Daftar Langganan Aktif
                        </CardTitle>
                        <CardDescription>{{ subscriptions.length }} layanan langganan tercatat.</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div v-if="subscriptions.length > 0" class="space-y-3">
                            <details
                                v-for="sub in subscriptions"
                                :key="sub.id"
                                class="group rounded-2xl border border-slate-200 bg-slate-50/80 p-4 dark:border-white/10 dark:bg-white/5"
                            >
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <div class="rounded-xl bg-amber-500/10 p-2.5 text-amber-600 dark:text-amber-400">
                                            <CreditCard class="size-5" />
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <h3 class="font-semibold text-slate-950 dark:text-white">{{ sub.name }}</h3>
                                                <span v-if="isRenewingSoon(sub.renewal_date)" class="flex items-center gap-1 rounded-full bg-amber-500/10 px-2 py-0.5 text-xs font-semibold text-amber-600 dark:text-amber-400">
                                                    <AlertTriangle class="size-3" />
                                                    Pembaruan &lt; 30 Hari
                                                </span>
                                            </div>
                                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                                Vendor: <strong class="text-slate-700 dark:text-slate-200">{{ sub.vendor || '-' }}</strong>
                                                &bull; Perpanjangan: <span class="font-mono text-slate-900 font-medium dark:text-slate-100">{{ formatDate(sub.renewal_date) }}</span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <Link :href="`/subscriptions/${sub.id}`">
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
                                    :action="`/subscriptions/${sub.id}`"
                                    method="put"
                                    class="mt-4 border-t border-slate-200/60 pt-4 space-y-4 dark:border-white/10"
                                    v-slot="{ errors, processing }"
                                >
                                    <div class="space-y-1">
                                        <Label :for="`sub-name-${sub.id}`">Nama Langganan</Label>
                                        <Input :id="`sub-name-${sub.id}`" name="name" :default-value="sub.name" required />
                                        <InputError :message="errors.name" />
                                    </div>

                                    <div class="grid gap-3 md:grid-cols-2">
                                        <div class="space-y-1">
                                            <Label :for="`sub-vendor-${sub.id}`">Vendor</Label>
                                            <Input :id="`sub-vendor-${sub.id}`" name="vendor" :default-value="sub.vendor" />
                                        </div>
                                        <div class="space-y-1">
                                            <Label :for="`sub-cost-${sub.id}`">Biaya / Bulan (IDR)</Label>
                                            <Input :id="`sub-cost-${sub.id}`" name="cost_per_month" type="number" step="0.01" :default-value="sub.cost_per_month" />
                                        </div>
                                    </div>

                                    <div class="grid gap-3 md:grid-cols-2">
                                        <div class="space-y-1">
                                            <Label :for="`sub-cycle-${sub.id}`">Siklus Tagihan</Label>
                                            <select
                                                :id="`sub-cycle-${sub.id}`"
                                                name="billing_cycle"
                                                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs transition-[color,box-shadow] outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                                            >
                                                <option value="Monthly" :selected="sub.billing_cycle === 'Monthly'">Bulanan (Monthly)</option>
                                                <option value="Yearly" :selected="sub.billing_cycle === 'Yearly'">Tahunan (Yearly)</option>
                                                <option value="Quarterly" :selected="sub.billing_cycle === 'Quarterly'">Triwulan (Quarterly)</option>
                                                <option value="One-Time" :selected="sub.billing_cycle === 'One-Time'">Sekali Bayar</option>
                                            </select>
                                        </div>
                                        <div class="space-y-1">
                                            <Label :for="`sub-date-${sub.id}`">Tanggal Perpanjangan</Label>
                                            <Input :id="`sub-date-${sub.id}`" name="renewal_date" type="date" :default-value="sub.renewal_date ? sub.renewal_date.substring(0, 10) : ''" />
                                        </div>
                                    </div>

                                    <div class="space-y-1">
                                        <Label :for="`sub-note-${sub.id}`">Catatan Pemilik</Label>
                                        <Input :id="`sub-note-${sub.id}`" name="owner_note" :default-value="sub.owner_note" />
                                    </div>

                                    <div class="flex items-center justify-between pt-2">
                                        <Form :action="`/subscriptions/${sub.id}`" method="delete" v-slot="{ processing: deleting }">
                                            <Button
                                                type="submit"
                                                variant="outline"
                                                size="sm"
                                                class="border-red-200 text-red-600 hover:bg-red-50 hover:text-red-700 dark:border-red-500/30 dark:text-red-300 dark:hover:bg-red-500/10"
                                                :disabled="deleting"
                                            >
                                                <Trash2 class="size-3.5" />
                                                Hapus Langganan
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
                            Belum ada layanan langganan terdaftar. Tambahkan pertama kali di formulir samping.
                        </div>
                    </CardContent>
                </Card>
            </section>
        </div>
    </AppLayout>
</template>
