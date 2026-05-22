<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { BrainCircuit, LockKeyhole, UserCircle2 } from 'lucide-vue-next';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { edit as appearanceEdit } from '@/routes/appearance';
import { edit as profileEdit } from '@/routes/profile';
import { edit as securityEdit } from '@/routes/security';
import type { NavItem } from '@/types';

const { whenCurrentUrl } = useCurrentUrl();

const navItems: NavItem[] = [
    { title: 'Profile', href: profileEdit(), icon: UserCircle2 },
    { title: 'Security', href: securityEdit(), icon: LockKeyhole },
    { title: 'Appearance', href: appearanceEdit(), icon: BrainCircuit },
];

const activeClasses =
    'bg-slate-900 text-white dark:bg-white dark:text-slate-950';
</script>

<template>
    <div class="grid gap-6 lg:grid-cols-[260px_minmax(0,1fr)]">
        <aside
            class="rounded-[1.75rem] border border-white/70 bg-white/85 p-3 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] backdrop-blur-xl dark:border-white/10 dark:bg-slate-950/75"
        >
            <div class="px-4 py-4">
                <p
                    class="text-xs font-semibold tracking-[0.18em] text-slate-500 uppercase dark:text-slate-400"
                >
                    Settings
                </p>
                <h2
                    class="mt-2 text-lg font-semibold text-slate-900 dark:text-white"
                >
                    Preferensi akun
                </h2>
            </div>
            <nav class="space-y-1 p-1">
                <Link
                    v-for="item in navItems"
                    :key="item.title"
                    :href="item.href"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-white/5 dark:hover:text-white"
                    :class="whenCurrentUrl(item.href, activeClasses)"
                >
                    <component :is="item.icon" class="size-4" />
                    {{ item.title }}
                </Link>
            </nav>
        </aside>

        <section
            class="min-w-0 rounded-[1.75rem] border border-white/70 bg-white/85 p-6 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] backdrop-blur-xl sm:p-8 dark:border-white/10 dark:bg-slate-950/75"
        >
            <slot />
        </section>
    </div>
</template>
