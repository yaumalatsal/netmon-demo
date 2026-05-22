<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { ShieldCheck } from 'lucide-vue-next';
import InputError from '@/Components/InputError.vue';
import PasswordInput from '@/Components/PasswordInput.vue';
import { Button } from '@/Components/ui/button';
import { Label } from '@/Components/ui/label';
import { confirm as confirmPassword } from '@/routes/password';
</script>

<template>
    <Head title="Confirm password" />

    <div class="space-y-6">
        <div class="space-y-2">
            <p
                class="text-xs font-semibold tracking-[0.2em] text-slate-500 uppercase dark:text-slate-400"
            >
                Confirm
            </p>
            <h1
                class="text-3xl font-semibold tracking-tight text-slate-950 dark:text-white"
            >
                Konfirmasi password
            </h1>
            <p class="text-sm text-slate-600 dark:text-slate-300">
                Masukkan password untuk melanjutkan ke aksi sensitif.
            </p>
        </div>

        <Form
            v-bind="confirmPassword.form()"
            class="space-y-4"
            v-slot="{ errors, processing }"
        >
            <div class="space-y-2">
                <Label for="password">Password</Label>
                <PasswordInput
                    id="password"
                    name="password"
                    autocomplete="current-password"
                />
                <InputError :message="errors.password" />
            </div>

            <Button type="submit" class="w-full" :disabled="processing">
                <ShieldCheck class="size-4" />
                Konfirmasi
            </Button>
        </Form>
    </div>
</template>
