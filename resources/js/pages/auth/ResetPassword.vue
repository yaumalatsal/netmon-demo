<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { KeyRound } from 'lucide-vue-next';
import InputError from '@/Components/InputError.vue';
import PasswordInput from '@/Components/PasswordInput.vue';
import TextLink from '@/Components/TextLink.vue';
import { Button } from '@/Components/ui/button';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import { login as loginView } from '@/routes';
import { update as resetPasswordUpdate } from '@/routes/password';

type Props = {
    email: string;
    token: string;
    passwordRules: string;
};

defineProps<Props>();
</script>

<template>
    <Head title="Reset password" />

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
                Buat password baru
            </h1>
            <p class="text-sm text-slate-600 dark:text-slate-300">
                Gunakan password yang memenuhi aturan berikut:
                {{ passwordRules }}
            </p>
        </div>

        <Form
            v-bind="resetPasswordUpdate.form()"
            class="space-y-4"
            v-slot="{ errors, processing }"
        >
            <input type="hidden" name="token" :value="token" />
            <div class="space-y-2">
                <Label for="email">Email</Label>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    :value="email"
                    autocomplete="username"
                />
                <InputError :message="errors.email" />
            </div>

            <div class="space-y-2">
                <Label for="password">Password baru</Label>
                <PasswordInput
                    id="password"
                    name="password"
                    autocomplete="new-password"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="space-y-2">
                <Label for="password_confirmation">Konfirmasi password</Label>
                <PasswordInput
                    id="password_confirmation"
                    name="password_confirmation"
                    autocomplete="new-password"
                />
            </div>

            <Button type="submit" class="w-full" :disabled="processing">
                <KeyRound class="size-4" />
                Simpan password baru
            </Button>
        </Form>

        <p class="text-center text-sm text-slate-500 dark:text-slate-400">
            Sudah selesai?
            <TextLink :href="loginView()">Kembali login</TextLink>
        </p>
    </div>
</template>
