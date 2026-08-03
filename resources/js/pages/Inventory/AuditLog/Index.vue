<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Activity, ShieldAlert, User as UserIcon } from 'lucide-vue-next';
import AppLayout from '@/Layouts/AppLayout.vue';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/Components/ui/card';

type AuditLogItem = {
    id: number;
    action: string;
    detail?: string;
    created_at: string;
    user?: {
        id: number;
        name: string;
        email: string;
    };
};

type Props = {
    logs: {
        data: AuditLogItem[];
        current_page: number;
        last_page: number;
        links: {
            url: string | null;
            label: string;
            active: boolean;
        }[];
    };
    filters: {
        action?: string;
        user_id?: string;
    };
};

defineProps<Props>();

const formatDate = (dateStr: string) => {
    if (!dateStr) return '-';
    return new Date(dateStr).toLocaleString('id-ID', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
    });
};
</script>

<template>
    <AppLayout :breadcrumbs="[{ title: 'Inventory', href: '/inventory' }, { title: 'Audit Logs', href: '/audit-log' }]">
        <Head title="Audit Log Keamanan Inventory" />

        <div class="mx-auto flex w-full max-w-7xl flex-col gap-6">
            <!-- Header Banner -->
            <div
                class="rounded-4xl border border-white/70 bg-white/85 p-6 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] backdrop-blur-xl dark:border-white/10 dark:bg-slate-950/75"
            >
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold tracking-[0.2em] text-slate-500 uppercase dark:text-slate-400">
                            System Security &bull; Audit Trail
                        </p>
                        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950 dark:text-white">
                            Audit Log Keamanan & Akses Rahasia
                        </h1>
                        <p class="mt-2 max-w-2xl text-sm text-slate-600 dark:text-slate-300">
                            Log aktivitas penglihatan kredensial, kunci lisensi, dan perizinan sistem secara transparan untuk kebutuhan audit keamanan IT.
                        </p>
                    </div>
                    <div class="hidden sm:flex items-center gap-2 rounded-2xl bg-amber-500/10 px-4 py-2 text-xs font-semibold text-amber-600 dark:text-amber-400">
                        <ShieldAlert class="size-4" />
                        Akses Khusus Administrator
                    </div>
                </div>
            </div>

            <!-- Audit Logs List Table -->
            <Card class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2 text-lg">
                        <Activity class="size-5 text-cyan-500" />
                        Catatan Aktivitas Sistem
                    </CardTitle>
                    <CardDescription>Menampilkan urutan waktu aksi keamanan yang dilakukan oleh pengguna.</CardDescription>
                </CardHeader>
                <CardContent>
                    <div v-if="logs.data.length > 0" class="space-y-4">
                        <div class="divide-y divide-slate-100 dark:divide-white/5">
                            <div v-for="log in logs.data" :key="log.id" class="flex flex-col gap-2 py-4 sm:flex-row sm:items-center sm:justify-between">
                                <div class="flex items-start gap-3">
                                    <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-slate-900 text-xs font-bold text-white dark:bg-white dark:text-slate-950">
                                        {{ log.user?.name ? log.user.name.charAt(0).toUpperCase() : '?' }}
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="font-semibold text-slate-950 dark:text-white">{{ log.user?.name || 'Pengguna Tidak Dikenal' }}</span>
                                            <span class="rounded bg-cyan-500/10 px-2 py-0.5 font-mono text-xs font-semibold text-cyan-600 dark:text-cyan-400">
                                                {{ log.action }}
                                            </span>
                                        </div>
                                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">{{ log.detail }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="font-mono text-xs text-slate-500 dark:text-slate-400">
                                        {{ formatDate(log.created_at) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Pagination Links -->
                        <div v-if="logs.last_page > 1" class="flex items-center justify-center gap-1 pt-4">
                            <template v-for="link in logs.links" :key="link.label">
                                <Link
                                    v-if="link.url"
                                    :href="link.url"
                                    class="rounded-lg px-3 py-1 text-xs font-medium transition-colors"
                                    :class="
                                        link.active
                                            ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-950'
                                            : 'bg-slate-100 text-slate-700 hover:bg-slate-200 dark:bg-white/10 dark:text-slate-200 dark:hover:bg-white/20'
                                    "
                                    v-html="link.label"
                                />
                            </template>
                        </div>
                    </div>
                    <div v-else class="py-12 text-center text-sm text-slate-500 dark:text-slate-400">
                        Belum ada entri log audit terekam.
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
