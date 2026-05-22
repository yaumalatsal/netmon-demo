<script setup lang="ts">
import { Form, Head, usePage } from '@inertiajs/vue3';
import {
    Shield,
    ShieldOff,
    UserPlus,
    Users,
    PencilLine,
    Trash2,
} from 'lucide-vue-next';
import { computed } from 'vue';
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
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import {
    store as createUser,
    update as updateUser,
    destroy as deleteUser,
} from '@/routes/users';

type UserItem = {
    id: number;
    name: string;
    email: string;
    role: 'admin' | 'member' | string;
    notes_count?: number;
};

type Props = {
    users: UserItem[];
};

defineProps<Props>();

const page = usePage<{ auth: { user: { id: number } } }>();
const currentUserId = computed(() => page.props.auth.user.id);
</script>

<template>
    <Head title="Users" />

    <div class="mx-auto flex w-full max-w-7xl flex-col gap-6">
        <div
            class="rounded-4xl border border-white/70 bg-white/85 p-6 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] backdrop-blur-xl dark:border-white/10 dark:bg-slate-950/75"
        >
            <p
                class="text-xs font-semibold tracking-[0.2em] text-slate-500 uppercase dark:text-slate-400"
            >
                Users
            </p>
            <h1
                class="mt-2 text-3xl font-semibold tracking-tight text-slate-950 dark:text-white"
            >
                Kelola pengguna
            </h1>
            <p
                class="mt-2 max-w-2xl text-sm text-slate-600 dark:text-slate-300"
            >
                Buat akun admin atau member, lalu ubah peran dan identitasnya
                dari halaman ini.
            </p>
        </div>

        <section class="grid gap-6 xl:grid-cols-[360px_minmax(0,1fr)]">
            <Card
                class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75"
            >
                <CardHeader>
                    <CardTitle class="flex items-center gap-2 text-lg">
                        <UserPlus class="size-5" />
                        Pengguna baru
                    </CardTitle>
                    <CardDescription
                        >Buat akun anggota tim dengan peran yang
                        sesuai.</CardDescription
                    >
                </CardHeader>
                <CardContent>
                    <Form
                        v-bind="createUser.form()"
                        class="space-y-4"
                        reset-on-success
                        set-defaults-on-success
                        v-slot="{ errors, processing }"
                    >
                        <div class="space-y-2">
                            <Label for="user-name">Nama</Label>
                            <Input
                                id="user-name"
                                name="name"
                                placeholder="Nama lengkap"
                            />
                            <InputError :message="errors.name" />
                        </div>

                        <div class="space-y-2">
                            <Label for="user-email">Email</Label>
                            <Input
                                id="user-email"
                                name="email"
                                type="email"
                                placeholder="nama@domain.com"
                            />
                            <InputError :message="errors.email" />
                        </div>

                        <div class="space-y-2">
                            <Label for="user-password">Password</Label>
                            <PasswordInput id="user-password" name="password" />
                            <InputError :message="errors.password" />
                        </div>

                        <div class="space-y-2">
                            <Label for="user-role">Peran</Label>
                            <select
                                id="user-role"
                                name="role"
                                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs transition-[color,box-shadow] outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                            >
                                <option value="member">Member</option>
                                <option value="admin">Admin</option>
                            </select>
                            <InputError :message="errors.role" />
                        </div>

                        <Button
                            type="submit"
                            class="w-full"
                            :disabled="processing"
                        >
                            <UserPlus class="size-4" />
                            Simpan pengguna
                        </Button>
                    </Form>
                </CardContent>
            </Card>

            <Card
                class="border-white/70 bg-white/90 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)] dark:border-white/10 dark:bg-slate-950/75"
            >
                <CardHeader>
                    <CardTitle class="flex items-center gap-2 text-lg">
                        <Users class="size-5" />
                        Daftar pengguna
                    </CardTitle>
                    <CardDescription
                        >{{ users.length }} akun terdaftar.</CardDescription
                    >
                </CardHeader>
                <CardContent class="space-y-3">
                    <details
                        v-for="user in users"
                        :key="user.id"
                        class="group rounded-2xl border border-slate-200 bg-slate-50/80 p-4 dark:border-white/10 dark:bg-white/5"
                    >
                        <summary
                            class="flex cursor-pointer list-none items-center justify-between gap-3"
                        >
                            <div class="space-y-1">
                                <div class="flex items-center gap-3">
                                    <p
                                        class="font-medium text-slate-950 dark:text-white"
                                    >
                                        {{ user.name }}
                                    </p>
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-medium"
                                        :class="
                                            user.role === 'admin'
                                                ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-950'
                                                : 'bg-slate-200 text-slate-700 dark:bg-white/10 dark:text-slate-200'
                                        "
                                    >
                                        <Shield
                                            v-if="user.role === 'admin'"
                                            class="size-3.5"
                                        />
                                        <ShieldOff v-else class="size-3.5" />
                                        {{ user.role }}
                                    </span>
                                </div>
                                <p
                                    class="text-sm text-slate-500 dark:text-slate-400"
                                >
                                    {{ user.email }}
                                </p>
                            </div>
                            <PencilLine
                                class="size-4 text-slate-400 transition group-open:rotate-180"
                            />
                        </summary>

                        <Form
                            v-bind="updateUser.form(user.id)"
                            class="mt-4 grid gap-4 md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_180px] md:items-end"
                            v-slot="{ errors, processing }"
                        >
                            <div class="space-y-2">
                                <Label :for="`user-name-${user.id}`"
                                    >Nama</Label
                                >
                                <Input
                                    :id="`user-name-${user.id}`"
                                    name="name"
                                    :default-value="user.name"
                                />
                                <InputError :message="errors.name" />
                            </div>
                            <div class="space-y-2">
                                <Label :for="`user-email-${user.id}`"
                                    >Email</Label
                                >
                                <Input
                                    :id="`user-email-${user.id}`"
                                    name="email"
                                    type="email"
                                    :default-value="user.email"
                                />
                                <InputError :message="errors.email" />
                            </div>
                            <div class="space-y-2">
                                <Label :for="`user-role-${user.id}`"
                                    >Peran</Label
                                >
                                <select
                                    :id="`user-role-${user.id}`"
                                    name="role"
                                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs transition-[color,box-shadow] outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                                >
                                    <option
                                        value="member"
                                        :selected="user.role === 'member'"
                                    >
                                        Member
                                    </option>
                                    <option
                                        value="admin"
                                        :selected="user.role === 'admin'"
                                    >
                                        Admin
                                    </option>
                                </select>
                                <InputError :message="errors.role" />
                            </div>

                            <div class="space-y-2 md:col-span-2">
                                <Label :for="`user-password-${user.id}`"
                                    >Password baru</Label
                                >
                                <PasswordInput
                                    :id="`user-password-${user.id}`"
                                    name="password"
                                    placeholder="Kosongkan jika tidak diubah"
                                />
                                <InputError :message="errors.password" />
                            </div>

                            <div class="flex flex-wrap gap-2 md:justify-end">
                                <Button type="submit" :disabled="processing">
                                    <PencilLine class="size-4" />
                                    Simpan
                                </Button>
                                <Form
                                    v-if="user.id !== currentUserId"
                                    v-bind="deleteUser.form(user.id)"
                                    v-slot="{ processing: deleting }"
                                >
                                    <Button
                                        type="submit"
                                        variant="outline"
                                        class="border-red-200 text-red-600 hover:bg-red-50 hover:text-red-700 dark:border-red-500/30 dark:text-red-300 dark:hover:bg-red-500/10"
                                        :disabled="deleting"
                                    >
                                        <Trash2 class="size-4" />
                                        Hapus
                                    </Button>
                                </Form>
                            </div>
                        </Form>
                    </details>
                </CardContent>
            </Card>
        </section>
    </div>
</template>
