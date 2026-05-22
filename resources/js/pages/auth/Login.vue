<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { LogIn } from 'lucide-vue-next';
import InputError from '@/Components/InputError.vue';
import PasswordInput from '@/Components/PasswordInput.vue';
import TextLink from '@/Components/TextLink.vue';
import { Button } from '@/Components/ui/button';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import { register as registerView } from '@/routes';
import { store as loginStore } from '@/routes/login';
import { request as forgotPasswordRequest } from '@/routes/password';

type Props = {
    canResetPassword: boolean;
    status?: string | null;
};

defineProps<Props>();
</script>

<template>
    <Head title="Masuk" />

    <div class="space-y-6">
        <div class="space-y-2">
            <p
                class="text-xs font-semibold tracking-[0.2em] text-slate-500 uppercase dark:text-slate-400"
            >
                Masuk
            </p>
            <h1
                class="text-3xl font-semibold tracking-tight text-slate-950 dark:text-white"
            >
                Selamat datang kembali
            </h1>
            <p class="text-sm text-slate-600 dark:text-slate-300">
                Masuk untuk melanjutkan pengelolaan catatan tim Anda.
            </p>
        </div>

        <div
            v-if="status"
            class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-200"
        >
            {{ status }}
        </div>

        <Form
            v-bind="loginStore.form()"
            class="space-y-4"
            v-slot="{ errors, processing }"
        >
            <div class="space-y-2">
                <Label for="email">Email</Label>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    placeholder="nama@domain.com"
                    autofocus
                    autocomplete="username"
                />
                <InputError :message="errors.email" />
            </div>

            <div class="space-y-2">
                <div class="flex items-center justify-between gap-3">
                    <Label for="password">Password</Label>
                    <TextLink
                        v-if="canResetPassword"
                        :href="forgotPasswordRequest()"
                        class="text-xs"
                        >Lupa password?</TextLink
                    >
                </div>
                <PasswordInput
                    id="password"
                    name="password"
                    autocomplete="current-password"
                />
                <InputError :message="errors.password" />
            </div>

            <label
                class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300"
            >
                <input
                    type="checkbox"
                    name="remember"
                    class="size-4 rounded border-slate-300 text-slate-950 focus:ring-slate-950 dark:border-slate-700 dark:text-white"
                />
                Ingat saya
            </label>

            <Button type="submit" class="w-full" :disabled="processing">
                <LogIn class="size-4" />
                Masuk
            </Button>
        </Form>

        <p class="text-center text-sm text-slate-500 dark:text-slate-400">
            Belum punya akun?
            <TextLink :href="registerView()">Daftar</TextLink>
        </p>
    </div>
</template>
