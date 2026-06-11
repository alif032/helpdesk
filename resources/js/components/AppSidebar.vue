<script setup lang="ts">
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import {
    LayoutGrid,
    ClipboardList,
    ShieldCheck,
    TicketPlus,
    BarChart3,
    BookOpen,
} from 'lucide-vue-next';

import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import AppLogo from './AppLogo.vue';
// Import interface Auth dan NavItem yang sudah kita perbaiki tadi
import { type NavItem, type Auth } from '@/types';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';

// 1. Tambahkan generic type <{ auth: Auth }> agar page.props.auth tidak merah
const page = usePage<{ auth: Auth }>();

const permissions = computed(() => page.props.auth?.permissions || []);
const userRoles = computed(() => page.props.auth?.roles || []);

const can = (permission: string) => {
    if (userRoles.value.includes('Admin')) return true;
    return permissions.value.includes(permission);
};

const mainNavItems = computed((): NavItem[] => {
    const roles = userRoles.value;
    const isAdmin = roles.includes('Admin');
    const isHelpdesk = roles.includes('Helpdesk');
    const isClient = roles.includes('Client');
    const isKatim = roles.includes('Katim');
    const isTeknisi = roles.includes('Teknisi');

    const rawRole = roles[0]?.toLowerCase() || 'client';
    const prefix = isAdmin ? 'admin' : rawRole;

    const menus: NavItem[] = [
        {
            title: 'Dashboard',
            href: `/${prefix}/dashboard`,
            icon: LayoutGrid,
            show: can('dashboard.view'),
        },

        // --- 1. ADMIN ONLY ---
        {
            title: 'Monitoring Tiket',
            href: '/admin/monitoring-ticket',
            icon: BarChart3,
            show: isAdmin && can('ticket.view.all'),
        },

        // --- 2. CLIENT & HELPDESK ---
        {
            title: 'Input Aduan',
            href: `/${prefix}/tickets/create`,
            icon: TicketPlus,
            show: (isClient || isHelpdesk) && can('ticket.create'),
        },
        {
            title: 'Riwayat Tiket',
            href: `/${prefix}/tickets`,
            icon: ClipboardList,
            show: (isClient || isHelpdesk) && can('ticket.view.own'),
        },

        // --- 3. KATIM & TEKNISI ---
        {
            title: 'Tiket Masuk',
            href: `/${prefix}/tickets`,
            icon: ClipboardList,
            show: (isKatim || isTeknisi) && can('ticket.handle.team'),
        },
        {
            title: 'Tugas Saya',
            href: `/${prefix}/tickets/my-tasks`,
            icon: TicketPlus,
            show: isTeknisi && can('ticket.start_working'),
        },
        {
            title: 'Histori Tiket',
            href: `/${prefix}/tickets/history`,
            icon: BookOpen,
            show: (isKatim || isTeknisi) && can('ticket.view.history'),
        },

        // --- 4. MANAGEMENT SISTEM (Admin Only) ---
        {
            title: 'Management Sistem',
            href: '#',
            icon: ShieldCheck,
            show: isAdmin,
            items: [
                {
                    title: 'Management User',
                    href: '/admin/users',
                    show: can('user.manage'),
                },
                {
                    title: 'Role & Permission',
                    href: '/admin/roles',
                    show: can('role.manage'),
                },
                {
                    title: 'Pengaturan SLA',
                    href: '/admin/sla',
                    show: can('sla.manage'),
                },

                {
                    title: 'SubCategory',
                    href : '/admin/subcategories',
                    show : isAdmin,
                },
            ].filter((sub) => sub.show) as NavItem[], // Tambahkan type cast di sini
        },
    ];

    // Filter menu utama yang memiliki show: true
    return menus.filter((menu) => menu.show);
});
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link
                            :href="`/${userRoles[0]?.toLowerCase() || 'client'}/dashboard`"
                            class="rounded-xl transition-all duration-300 hover:bg-slate-50 dark:hover:bg-slate-900"
                        >
                            <div
                                class="flex h-12 w-full items-center gap-3 py-1"
                            >
                                <div
                                    class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-slate-200/50 bg-slate-100 p-1 shadow-sm dark:border-slate-700/50 dark:bg-slate-800"
                                >
                                    <img
                                        src="/image/Logo_Helpdesk.png"
                                        alt="Logo Helpdesk"
                                        class="h-full w-full object-contain"
                                    />
                                </div>

                                <div
                                    class="flex flex-col justify-center gap-0.5 text-left text-[13px] font-semibold tracking-wider uppercase group-data-[collapsible=icon]:hidden"
                                >
                                    <span
                                        class="leading-tight text-slate-900 dark:text-slate-100"
                                    >
                                        Ticketing
                                    </span>
                                    <span
                                        class="leading-tight text-blue-600 dark:text-blue-400"
                                    >
                                        Kominfo
                                    </span>
                                </div>
                            </div>
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
