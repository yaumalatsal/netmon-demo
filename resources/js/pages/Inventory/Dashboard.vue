<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    Activity,
    AlertTriangle,
    CheckCircle2,
    CreditCard,
    Key,
    Laptop,
    Server,
    Wrench,
} from 'lucide-vue-next';
import AppLayout from '@/Layouts/AppLayout.vue';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/Components/ui/card';

type RenewalItem = {
    id: number;
    name: string;
    vendor?: string;
    cost_per_month?: number;
    renewal_date: string;
};

type AuditLogItem = {
    id: number;
    action: string;
    detail?: string;
    created_at: string;
    user?: {
        name: string;
    };
};

type Props = {
    stats: {
        servers: number;
        devices: number;
        tools: number;
        subscriptions: number;
        credentials: number;
    };
    renewals: RenewalItem[];
    recentLogs: AuditLogItem[];
};

defineProps<Props>();

const formatDate = (dateStr: string) => {
    if (!dateStr) return '-';
    return new Date(dateStr).toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};
</script>

<template>
    <AppLayout :breadcrumbs="[{ title: 'Inventory', href: '/inventory' }, { title: 'Dashboard', href: '/inventory' }]">
        <Head title="Inventory Overview" />

        <div class="mx-auto flex w-full max-w-7xl flex-col gap-6">
            <!-- Header Banner -->
            <div
                class="flex flex-col justify-between gap-4 rounded-4xl border border-white/70 bg-white/85 p-6 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] backdrop-blur-xl sm:flex-row sm:items-center dark:border-white/10 dark:bg-slate-950/75"
            >
                <div>
                    <p class="text-xs font-semibold tracking-[0.2em] text-slate-500 uppercase dark:text-slate-400">
                        IT Inventory & Infrastructure
                    </p>
                    <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950 dark:text-white">
                        System Dashboard Overview
                    </h1>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                        Pantau perangkat, server, software lisensi, langganan, dan kunci kredensial tim secara terpusat.
                    </p>
                </div>
                <div class="flex items-center gap-2 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-4 py-2 text-xs font-semibold text-emerald-600 dark:text-emerald-400">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                    </span>
                    Live Inventory Status
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <Link href="/devices" class="group transition-transform hover:-translate-y-0.5">
                    <Card class="border-white/70 bg-white/90 shadow-sm group-hover:border-indigo-500/50 dark:border-white/10 dark:bg-slate-950/75">
                        <CardContent class="flex items-center justify-between p-5">
                            <div>
                                <p class="text-xs font-medium text-slate-500 uppercase dark:text-slate-400">Devices & PCs</p>
                                <h3 class="mt-1 text-2xl font-bold text-slate-950 dark:text-white">{{ stats.devices }}</h3>
                            </div>
                            <div class="rounded-2xl bg-indigo-500/10 p-3 text-indigo-600 dark:text-indigo-400">
                                <Laptop class="size-6" />
                            </div>
                        </CardContent>
                    </Card>
                </Link>

                <Link href="/servers" class="group transition-transform hover:-translate-y-0.5">
                    <Card class="border-white/70 bg-white/90 shadow-sm group-hover:border-cyan-500/50 dark:border-white/10 dark:bg-slate-950/75">
                        <CardContent class="flex items-center justify-between p-5">
                            <div>
                                <p class="text-xs font-medium text-slate-500 uppercase dark:text-slate-400">Servers</p>
                                <h3 class="mt-1 text-2xl font-bold text-slate-950 dark:text-white">{{ stats.servers }}</h3>
                            </div>
                            <div class="rounded-2xl bg-cyan-500/10 p-3 text-cyan-600 dark:text-cyan-400">
                                <Server class="size-6" />
                            </div>
                        </CardContent>
                    </Card>
                </Link>

                <Link href="/tools" class="group transition-transform hover:-translate-y-0.5">
                    <Card class="border-white/70 bg-white/90 shadow-sm group-hover:border-emerald-500/50 dark:border-white/10 dark:bg-slate-950/75">
                        <CardContent class="flex items-center justify-between p-5">
                            <div>
                                <p class="text-xs font-medium text-slate-500 uppercase dark:text-slate-400">Tools & License</p>
                                <h3 class="mt-1 text-2xl font-bold text-slate-950 dark:text-white">{{ stats.tools }}</h3>
                            </div>
                            <div class="rounded-2xl bg-emerald-500/10 p-3 text-emerald-600 dark:text-emerald-400">
                                <Wrench class="size-6" />
                            </div>
                        </CardContent>
                    </Card>
                </Link>

                <Link href="/subscriptions" class="group transition-transform hover:-translate-y-0.5">
                    <Card class="border-white/70 bg-white/90 shadow-sm group-hover:border-amber-500/50 dark:border-white/10 dark:bg-slate-950/75">
                        <CardContent class="flex items-center justify-between p-5">
                            <div>
                                <p class="text-xs font-medium text-slate-500 uppercase dark:text-slate-400">Subscriptions</p>
                                <h3 class="mt-1 text-2xl font-bold text-slate-950 dark:text-white">{{ stats.subscriptions }}</h3>
                            </div>
                            <div class="rounded-2xl bg-amber-500/10 p-3 text-amber-600 dark:text-amber-400">
                                <CreditCard class="size-6" />
                            </div>
                        </CardContent>
                    </Card>
                </Link>

                <div class="group transition-transform hover:-translate-y-0.5">
                    <Card class="border-white/70 bg-white/90 shadow-sm dark:border-white/10 dark:bg-slate-950/75">
                        <CardContent class="flex items-center justify-between p-5">
                            <div>
                                <p class="text-xs font-medium text-slate-500 uppercase dark:text-slate-400">Credentials</p>
                                <h3 class="mt-1 text-2xl font-bold text-slate-950 dark:text-white">{{ stats.credentials }}</h3>
                            </div>
                            <div class="rounded-2xl bg-rose-500/10 p-3 text-rose-600 dark:text-rose-400">
                                <Key class="size-6" />
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>

            <!-- Two Column Layout -->
            <div class="grid gap-6 lg:grid-cols-2">
                <!-- Critical Renewals -->
                <Card class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75">
                    <CardHeader class="border-b border-slate-100 pb-4 dark:border-white/5">
                        <CardTitle class="flex items-center gap-2 text-lg">
                            <AlertTriangle class="size-5 text-amber-500" />
                            Pembaruan Langganan (&lt; 30 Hari)
                        </CardTitle>
                        <CardDescription>Daftar layanan langganan yang akan segera memasuki masa perpanjangan.</CardDescription>
                    </CardHeader>
                    <CardContent class="pt-4">
                        <div v-if="renewals.length > 0" class="divide-y divide-slate-100 dark:divide-white/5">
                            <div v-for="sub in renewals" :key="sub.id" class="flex items-center justify-between py-3">
                                <div>
                                    <Link :href="`/subscriptions/${sub.id}`" class="font-medium text-slate-950 hover:underline dark:text-white">
                                        {{ sub.name }}
                                    </Link>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ sub.vendor || 'Vendor tidak diketahui' }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="inline-flex rounded-full bg-amber-500/10 px-2.5 py-1 text-xs font-semibold text-amber-600 dark:text-amber-400">
                                        {{ formatDate(sub.renewal_date) }}
                                    </span>
                                    <p v-if="sub.cost_per_month" class="mt-1 text-xs text-slate-500 font-mono dark:text-slate-400">
                                        Rp {{ Number(sub.cost_per_month).toLocaleString('id-ID') }}/bln
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div v-else class="flex flex-col items-center justify-center py-8 text-center text-slate-500 dark:text-slate-400">
                            <CheckCircle2 class="size-10 text-emerald-500 mb-2" />
                            <p class="text-sm">Semua langganan terpantau aman. Tidak ada pembaruan dalam 30 hari ke depan.</p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Live Audit Logs Stream -->
                <Card class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75">
                    <CardHeader class="border-b border-slate-100 pb-4 dark:border-white/5">
                        <CardTitle class="flex items-center justify-between text-lg">
                            <span class="flex items-center gap-2">
                                <Activity class="size-5 text-cyan-500" />
                                Live Activity Stream
                            </span>
                            <Link href="/audit-log" class="text-xs font-medium text-indigo-600 hover:underline dark:text-indigo-400">
                                Lihat Semua &rarr;
                            </Link>
                        </CardTitle>
                        <CardDescription>Aktivitas keamanan dan penglihatan kredensial rahasia terbaru.</CardDescription>
                    </CardHeader>
                    <CardContent class="pt-4">
                        <div v-if="recentLogs.length > 0" class="space-y-4">
                            <div v-for="log in recentLogs" :key="log.id" class="flex items-start gap-3 rounded-2xl border border-slate-100 bg-slate-50/50 p-3 dark:border-white/5 dark:bg-white/5">
                                <div class="flex size-8 shrink-0 items-center justify-center rounded-full bg-slate-900 text-xs font-bold text-white dark:bg-white dark:text-slate-950">
                                    {{ log.user?.name ? log.user.name.charAt(0).toUpperCase() : '?' }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-xs font-semibold text-slate-900 dark:text-white">
                                            {{ log.user?.name || 'Sistem' }}
                                        </p>
                                        <span class="rounded bg-cyan-500/10 px-2 py-0.5 font-mono text-[10px] font-semibold text-cyan-600 dark:text-cyan-400">
                                            {{ log.action }}
                                        </span>
                                    </div>
                                    <p class="mt-1 text-xs text-slate-600 truncate dark:text-slate-300">{{ log.detail }}</p>
                                    <p class="mt-1 text-[10px] text-slate-400 font-mono">{{ formatDate(log.created_at) }}</p>
                                </div>
                            </div>
                        </div>
                        <div v-else class="py-8 text-center text-sm text-slate-500 dark:text-slate-400">
                            Belum ada aktivitas terekam.
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
