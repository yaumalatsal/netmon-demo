<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    Activity,
    CreditCard,
    House,
    Laptop,
    LayoutDashboard,
    Server,
    Tags,
    Users,
    Wrench,
} from 'lucide-vue-next';
import { computed } from 'vue';
import AppLogo from '@/Components/AppLogo.vue';
import NavMain from '@/Components/NavMain.vue';
import NavUser from '@/Components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/Components/ui/sidebar';
import { index as notesIndex } from '@/routes/notes';
import { index as tagsIndex } from '@/routes/tags';
import { index as usersIndex } from '@/routes/users';
import type { NavItem } from '@/types';

const page = usePage<{ auth: { user?: { role: string } } }>();
const isAdmin = computed(() => page.props.auth.user?.role === 'admin');

const mainNavItems: NavItem[] = [
    {
        title: 'Notes',
        href: notesIndex(),
        icon: House,
    },
    {
        title: 'Tags',
        href: tagsIndex(),
        icon: Tags,
    },
    {
        title: 'Users',
        href: usersIndex(),
        icon: Users,
    },
];

const inventoryNavItems = computed<NavItem[]>(() => {
    const items: NavItem[] = [
        {
            title: 'Overview',
            href: '/inventory',
            icon: LayoutDashboard,
        },
        {
            title: 'Devices & PCs',
            href: '/devices',
            icon: Laptop,
        },
        {
            title: 'Servers',
            href: '/servers',
            icon: Server,
        },
        {
            title: 'Tools & Software',
            href: '/tools',
            icon: Wrench,
        },
        {
            title: 'Subscriptions',
            href: '/subscriptions',
            icon: CreditCard,
        },
    ];

    if (isAdmin.value) {
        items.push({
            title: 'Audit Logs',
            href: '/audit-log',
            icon: Activity,
        });
    }

    return items;
});
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="notesIndex()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent class="space-y-4">
            <NavMain label="Platform" :items="mainNavItems" />
            <NavMain label="IT Inventory" :items="inventoryNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
</template>
