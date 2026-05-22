<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { SendHorizontal } from 'lucide-vue-next';
import InputError from '@/Components/InputError.vue';
import TextLink from '@/Components/TextLink.vue';
import { Button } from '@/Components/ui/button';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import { login as loginView } from '@/routes';
import { email as forgotPasswordEmail } from '@/routes/password';

type Props = {
    status?: string | null;
};

defineProps<Props>();
</script>

<template>
    <Head title="Lupa password" />

    <div class="space-y-6">
        <div class="space-y-2">
            <p
                class="text-xs font-semibold tracking-[0.2em] text-slate-500 uppercase dark:text-slate-400"
            >
                Reset
            </p>
            <h1
                class="text-3xl font-semibold tracking-tight text-slate-950 dark:text-white"
            >
                Lupa password
            </h1>
            <p class="text-sm text-slate-600 dark:text-slate-300">
                Masukkan email akun dan kami kirim tautan reset jika email
                terdaftar.
            </p>
        </div>

        <div
            v-if="status"
            class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-200"
        >
            {{ status }}
        </div>

        <Form
            v-bind="forgotPasswordEmail.form()"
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
                    autocomplete="username"
                />
                <InputError :message="errors.email" />
            </div>

            <Button type="submit" class="w-full" :disabled="processing">
                <SendHorizontal class="size-4" />
                Kirim tautan reset
            </Button>
        </Form>

        <p class="text-center text-sm text-slate-500 dark:text-slate-400">
            Kembali ke
            <TextLink :href="loginView()">login</TextLink>
        </p>
    </div>
</template>
