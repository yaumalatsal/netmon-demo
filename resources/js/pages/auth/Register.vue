<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { UserPlus } from 'lucide-vue-next';
import InputError from '@/Components/InputError.vue';
import PasswordInput from '@/Components/PasswordInput.vue';
import TextLink from '@/Components/TextLink.vue';
import { Button } from '@/Components/ui/button';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import { login as loginView } from '@/routes';
import { store as registerStore } from '@/routes/register';

type Props = {
    passwordRules: string;
};

defineProps<Props>();
</script>

<template>
    <Head title="Daftar" />

    <div class="space-y-6">
        <div class="space-y-2">
            <p
                class="text-xs font-semibold tracking-[0.2em] text-slate-500 uppercase dark:text-slate-400"
            >
                Daftar
            </p>
            <h1
                class="text-3xl font-semibold tracking-tight text-slate-950 dark:text-white"
            >
                Buat akun baru
            </h1>
            <p class="text-sm text-slate-600 dark:text-slate-300">
                Password harus mengikuti aturan berikut: {{ passwordRules }}
            </p>
        </div>

        <Form
            v-bind="registerStore.form()"
            class="space-y-4"
            v-slot="{ errors, processing }"
        >
            <div class="space-y-2">
                <Label for="name">Nama</Label>
                <Input
                    id="name"
                    name="name"
                    placeholder="Nama lengkap"
                    autocomplete="name"
                />
                <InputError :message="errors.name" />
            </div>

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

            <div class="space-y-2">
                <Label for="password">Password</Label>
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
                <UserPlus class="size-4" />
                Daftar
            </Button>
        </Form>

        <p class="text-center text-sm text-slate-500 dark:text-slate-400">
            Sudah punya akun?
            <TextLink :href="loginView()">Kembali ke login</TextLink>
        </p>
    </div>
</template>
