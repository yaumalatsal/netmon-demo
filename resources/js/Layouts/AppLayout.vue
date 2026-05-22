<script setup lang="ts">
import AppContent from '@/Components/AppContent.vue';
import AppSidebar from '@/Components/AppSidebar.vue';
import AppSidebarHeader from '@/Components/AppSidebarHeader.vue';
import AppShell from '@/Components/AppShell.vue';
import type { BreadcrumbItem } from '@/types';

type Props = {
    breadcrumbs?: BreadcrumbItem[];
};

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});
</script>

<template>
    <AppShell>
        <AppSidebar />
        <AppContent
            class="bg-gradient-to-b from-neutral-50 to-white dark:from-neutral-950 dark:to-neutral-950"
        >
            <div class="min-h-screen">
                <AppSidebarHeader :breadcrumbs="breadcrumbs" />
                <div class="px-4 py-6 md:px-6 lg:px-8">
                    <slot />
                </div>
            </div>
        </AppContent>
    </AppShell>
</template>
