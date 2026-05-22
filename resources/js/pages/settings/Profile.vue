<script setup lang="ts">
import { Form, Head, usePage } from '@inertiajs/vue3';
import { CircleAlert, UserPen } from 'lucide-vue-next';
import DeleteUser from '@/Components/DeleteUser.vue';
import InputError from '@/Components/InputError.vue';
import { Button } from '@/Components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/Components/ui/card';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import { update as profileUpdate } from '@/routes/profile';

type Props = {
    mustVerifyEmail: boolean;
    status?: string | null;
};

defineProps<Props>();

const page = usePage<{
    auth: {
        user: { name: string; email: string; email_verified_at: string | null };
    };
}>();
</script>

<template>
    <Head title="Profile" />

    <div class="space-y-6">
        <div class="space-y-2">
            <p
                class="text-xs font-semibold tracking-[0.2em] text-slate-500 uppercase dark:text-slate-400"
            >
                Profile
            </p>
            <h1
                class="text-3xl font-semibold tracking-tight text-slate-950 dark:text-white"
            >
                Info akun
            </h1>
            <p class="max-w-2xl text-sm text-slate-600 dark:text-slate-300">
                Ubah nama dan email akun, lalu hapus akun jika memang sudah
                tidak dipakai.
            </p>
        </div>

        <Card
            class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75"
        >
            <CardHeader>
                <CardTitle class="flex items-center gap-2 text-lg">
                    <UserPen class="size-5" />
                    Edit profil
                </CardTitle>
                <CardDescription
                    >Perubahan nama atau email akan langsung tersimpan ke akun
                    Anda.</CardDescription
                >
            </CardHeader>
            <CardContent>
                <div
                    v-if="status"
                    class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-200"
                >
                    {{ status }}
                </div>

                <div
                    v-if="
                        mustVerifyEmail &&
                        !page.props.auth.user.email_verified_at
                    "
                    class="mb-4 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-700 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-200"
                >
                    <div class="flex items-start gap-3">
                        <CircleAlert class="mt-0.5 size-4" />
                        <p>
                            Email belum terverifikasi. Setelah email diubah,
                            verifikasi perlu dikirim ulang.
                        </p>
                    </div>
                </div>

                <Form
                    v-bind="profileUpdate.form()"
                    class="max-w-2xl space-y-4"
                    v-slot="{ errors, processing, wasSuccessful }"
                >
                    <div class="space-y-2">
                        <Label for="profile-name">Nama</Label>
                        <Input
                            id="profile-name"
                            name="name"
                            :value="page.props.auth.user.name"
                        />
                        <InputError :message="errors.name" />
                    </div>

                    <div class="space-y-2">
                        <Label for="profile-email">Email</Label>
                        <Input
                            id="profile-email"
                            name="email"
                            type="email"
                            :value="page.props.auth.user.email"
                        />
                        <InputError :message="errors.email" />
                    </div>

                    <div class="flex items-center gap-3">
                        <Button type="submit" :disabled="processing"
                            >Simpan perubahan</Button
                        >
                        <span
                            v-if="wasSuccessful"
                            class="text-sm text-emerald-600 dark:text-emerald-300"
                            >Tersimpan.</span
                        >
                    </div>
                </Form>
            </CardContent>
        </Card>

        <DeleteUser />
    </div>
</template>
