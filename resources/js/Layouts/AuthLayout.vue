<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    CircleCheck,
    Layers3,
    NotebookPen,
    ShieldCheck,
} from 'lucide-vue-next';
import AppLogo from '@/Components/AppLogo.vue';
import { login, register } from '@/routes';
</script>

<template>
    <div
        class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(15,23,42,0.18),_transparent_34%),linear-gradient(180deg,_#f8fafc_0%,_#eef2ff_100%)] text-neutral-950 dark:bg-[radial-gradient(circle_at_top_left,_rgba(59,130,246,0.25),_transparent_30%),linear-gradient(180deg,_#020617_0%,_#0f172a_100%)] dark:text-neutral-50"
    >
        <div
            class="mx-auto grid min-h-screen w-full max-w-7xl gap-6 px-4 py-6 lg:grid-cols-[1.05fr_0.95fr] lg:px-6"
        >
            <section
                class="relative overflow-hidden rounded-[2rem] border border-white/60 bg-white/80 p-8 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.45)] backdrop-blur-xl lg:p-10 dark:border-white/10 dark:bg-slate-950/70"
            >
                <div
                    class="absolute inset-0 bg-[linear-gradient(135deg,_rgba(15,23,42,0.06),_transparent_35%,_rgba(59,130,246,0.08))] dark:bg-[linear-gradient(135deg,_rgba(255,255,255,0.05),_transparent_38%,_rgba(96,165,250,0.08))]"
                ></div>
                <div
                    class="relative flex h-full flex-col justify-between gap-10"
                >
                    <div class="flex items-center gap-3">
                        <AppLogo />
                    </div>

                    <div class="max-w-xl space-y-6">
                        <span
                            class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold tracking-[0.2em] text-slate-600 uppercase dark:border-white/10 dark:bg-white/5 dark:text-slate-300"
                        >
                            <Layers3 class="size-3.5" />
                            Team Notes
                        </span>
                        <div class="space-y-4">
                            <h1
                                class="text-4xl font-semibold tracking-tight sm:text-5xl"
                            >
                                Catat, atur, dan kirim kerja tim dari satu
                                tempat.
                            </h1>
                            <p
                                class="max-w-lg text-base leading-7 text-slate-600 dark:text-slate-300"
                            >
                                Login untuk mengelola catatan, tag, pengguna,
                                dan pengaturan keamanan dengan alur yang
                                sederhana dan cepat.
                            </p>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-3">
                            <div
                                class="rounded-2xl border border-slate-200 bg-white/80 p-4 dark:border-white/10 dark:bg-white/5"
                            >
                                <NotebookPen
                                    class="mb-3 size-5 text-slate-900 dark:text-white"
                                />
                                <p class="text-sm font-medium">Catatan rapi</p>
                                <p
                                    class="mt-1 text-sm text-slate-500 dark:text-slate-400"
                                >
                                    Tulisan, lampiran, dan tag dalam satu alur.
                                </p>
                            </div>
                            <div
                                class="rounded-2xl border border-slate-200 bg-white/80 p-4 dark:border-white/10 dark:bg-white/5"
                            >
                                <ShieldCheck
                                    class="mb-3 size-5 text-slate-900 dark:text-white"
                                />
                                <p class="text-sm font-medium">Akses aman</p>
                                <p
                                    class="mt-1 text-sm text-slate-500 dark:text-slate-400"
                                >
                                    Login, reset kata sandi, dan verifikasi
                                    tetap konsisten.
                                </p>
                            </div>
                            <div
                                class="rounded-2xl border border-slate-200 bg-white/80 p-4 dark:border-white/10 dark:bg-white/5"
                            >
                                <CircleCheck
                                    class="mb-3 size-5 text-slate-900 dark:text-white"
                                />
                                <p class="text-sm font-medium">
                                    Workflow cepat
                                </p>
                                <p
                                    class="mt-1 text-sm text-slate-500 dark:text-slate-400"
                                >
                                    Navigasi dan form dibuat langsung untuk
                                    dipakai.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="flex items-center justify-center">
                <div
                    class="w-full max-w-md rounded-[2rem] border border-white/60 bg-white/90 p-6 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.45)] backdrop-blur-xl sm:p-8 dark:border-white/10 dark:bg-slate-950/85"
                >
                    <slot />
                    <div
                        class="mt-8 flex items-center justify-between gap-3 text-sm text-slate-500 dark:text-slate-400"
                    >
                        <Link
                            :href="login()"
                            class="hover:text-slate-900 dark:hover:text-white"
                            >Masuk</Link
                        >
                        <Link
                            :href="register()"
                            class="hover:text-slate-900 dark:hover:text-white"
                            >Daftar</Link
                        >
                    </div>
                </div>
            </section>
        </div>
    </div>
</template>
