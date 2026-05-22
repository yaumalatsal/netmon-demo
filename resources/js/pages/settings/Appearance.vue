<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Palette, Sparkles } from 'lucide-vue-next';
import AppearanceTabs from '@/Components/AppearanceTabs.vue';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/Components/ui/card';
</script>

<template>
    <Head title="Appearance" />

    <div class="space-y-6">
        <div class="space-y-2">
            <p
                class="text-xs font-semibold tracking-[0.2em] text-slate-500 uppercase dark:text-slate-400"
            >
                Appearance
            </p>
            <h1
                class="text-3xl font-semibold tracking-tight text-slate-950 dark:text-white"
            >
                Tema tampilan
            </h1>
            <p class="max-w-2xl text-sm text-slate-600 dark:text-slate-300">
                Pilih mode yang paling nyaman untuk membaca dan menulis catatan.
            </p>
        </div>

        <Card
            class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75"
        >
            <CardHeader>
                <CardTitle class="flex items-center gap-2 text-lg">
                    <Palette class="size-5" />
                    Pilih tema
                </CardTitle>
                <CardDescription
                    >Perubahan tersimpan di browser Anda dan akan dipakai pada
                    kunjungan berikutnya.</CardDescription
                >
            </CardHeader>
            <CardContent class="space-y-4">
                <AppearanceTabs />
                <div
                    class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400"
                >
                    <Sparkles class="size-4" />
                    <span
                        >Komponen akan menyesuaikan warna sistem bila mode
                        system dipilih.</span
                    >
                </div>
            </CardContent>
        </Card>
    </div>
</template>
