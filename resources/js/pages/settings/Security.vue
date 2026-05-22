<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { KeyRound, ShieldCheck } from 'lucide-vue-next';
import InputError from '@/Components/InputError.vue';
import PasswordInput from '@/Components/PasswordInput.vue';
import { Button } from '@/Components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/Components/ui/card';
import { Label } from '@/Components/ui/label';
import { update as updatePassword } from '@/routes/user-password';

type Props = {
    passwordRules: string;
};

defineProps<Props>();
</script>

<template>
    <Head title="Security" />

    <div class="space-y-6">
        <div class="space-y-2">
            <p
                class="text-xs font-semibold tracking-[0.2em] text-slate-500 uppercase dark:text-slate-400"
            >
                Security
            </p>
            <h1
                class="text-3xl font-semibold tracking-tight text-slate-950 dark:text-white"
            >
                Perbarui password
            </h1>
            <p class="max-w-2xl text-sm text-slate-600 dark:text-slate-300">
                Gunakan password yang kuat agar akses akun tetap aman.
            </p>
        </div>

        <Card
            class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75"
        >
            <CardHeader>
                <CardTitle class="flex items-center gap-2 text-lg">
                    <KeyRound class="size-5" />
                    Password baru
                </CardTitle>
                <CardDescription
                    >Aturan password saat ini:
                    {{ passwordRules }}</CardDescription
                >
            </CardHeader>
            <CardContent>
                <Form
                    v-bind="updatePassword.form()"
                    class="max-w-2xl space-y-4"
                    v-slot="{ errors, processing, wasSuccessful }"
                >
                    <div class="space-y-2">
                        <Label for="current-password">Password saat ini</Label>
                        <PasswordInput
                            id="current-password"
                            name="current_password"
                        />
                        <InputError :message="errors.current_password" />
                    </div>

                    <div class="space-y-2">
                        <Label for="new-password">Password baru</Label>
                        <PasswordInput id="new-password" name="password" />
                        <InputError :message="errors.password" />
                    </div>

                    <div class="space-y-2">
                        <Label for="new-password-confirmation"
                            >Konfirmasi password</Label
                        >
                        <PasswordInput
                            id="new-password-confirmation"
                            name="password_confirmation"
                        />
                    </div>

                    <div class="flex items-center gap-3">
                        <Button type="submit" :disabled="processing">
                            <ShieldCheck class="size-4" />
                            Simpan password
                        </Button>
                        <span
                            v-if="wasSuccessful"
                            class="text-sm text-emerald-600 dark:text-emerald-300"
                            >Tersimpan.</span
                        >
                    </div>
                </Form>
            </CardContent>
        </Card>
    </div>
</template>
