<script setup lang="ts">
import { ref, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import {
    LogOut,
    Menu,
    X,
    LayoutGrid,
    ClipboardList,
    ShieldCheck,
    TicketPlus,
    BarChart3,
    BookOpen,
} from 'lucide-vue-next';
import AppLogo from '@/components/AppLogo.vue';
// 1. Import Types
import { type Auth, type NavItem } from '@/types';

defineProps<{
    breadcrumbs?: { title: string; href?: string }[];
}>();

// 2. Generic Type untuk Auth
const page = usePage<{ auth: Auth }>();
const user = computed(() => page.props.auth?.user);
const permissions = computed(() => page.props.auth?.permissions || []);
const userRoles = computed(() => page.props.auth?.roles || []);
const isMobileMenuOpen = ref(false);

const toggleMobileMenu = () => {
    isMobileMenuOpen.value = !isMobileMenuOpen.value;
};

const can = (permission: string) => {
    if (userRoles.value.includes('Admin')) return true;
    return permissions.value.includes(permission);
};

// 3. Gunakan NavItem[] agar sinkron dengan Sidebar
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
        {
            title: 'Monitoring Tiket',
            href: `/admin/monitoring-ticket`,
            icon: BarChart3,
            show: isAdmin && can('ticket.view.all'),
        },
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
        {
            title: 'Management Sistem',
            href: '#',
            icon: ShieldCheck,
            show: isAdmin,
            items: [
                {
                    title: 'User',
                    href: '/admin/users',
                    show: can('user.manage'),
                },
                {
                    title: 'Roles',
                    href: '/admin/roles',
                    show: can('role.manage'),
                },
                { title: 'OPD', href: '/admin/opd', show: true },
                { title: 'SLA', href: '/admin/sla', show: can('sla.manage') },
                { title: 'Kategori', href: '/admin/categories', show: true },
            ].filter((sub) => sub.show) as NavItem[],
        },
    ];

    return menus.filter((menu) => menu.show);
});
</script>

<template>
    <div
        class="relative flex min-h-screen flex-col overflow-x-hidden bg-sky-50/50 font-sans md:flex-row"
    >
        <header
            class="sticky top-0 z-40 flex items-center justify-between border-b border-sky-100 bg-white px-4 py-3 shadow-sm md:hidden"
        >
            <div class="flex items-center gap-2">
                <AppLogo class="origin-left scale-75" />
            </div>
            <button
                @click="toggleMobileMenu"
                class="rounded-md p-2 text-sky-600 transition-colors hover:bg-sky-50"
            >
                <Menu v-if="!isMobileMenuOpen" class="h-6 w-6" />
                <X v-else class="h-6 w-6" />
            </button>
        </header>

        <slot name="sidebar" />

        <transition
            enter-active-class="transition duration-300 ease-out"
            enter-from-class="translate-x-full"
            enter-to-class="translate-x-0"
            leave-active-class="transition duration-200 ease-in"
            leave-from-class="translate-x-0"
            leave-to-class="translate-x-full"
        >
            <aside
                v-if="isMobileMenuOpen"
                class="fixed inset-y-0 right-0 z-50 flex w-72 flex-col bg-white shadow-2xl md:hidden"
            >
                <div
                    class="flex items-center justify-between border-b border-sky-50 bg-sky-50/30 p-5"
                >
                    <span class="font-bold text-sky-600 italic"
                        >Menu Navigasi</span
                    >
                    <button
                        @click="toggleMobileMenu"
                        class="rounded-full p-1 shadow-sm hover:bg-white"
                    >
                        <X class="h-6 w-6 text-sky-400" />
                    </button>
                </div>

                <nav class="flex-1 space-y-1 overflow-y-auto p-4">
                    <template v-for="item in mainNavItems" :key="item.title">
                        <Link
                            v-if="!item.items"
                            :href="item.href"
                            @click="toggleMobileMenu"
                            class="flex items-center gap-3 rounded-xl p-3 font-medium text-slate-700 transition-colors hover:bg-sky-50 hover:text-sky-600"
                        >
                            <component
                                :is="item.icon"
                                v-if="item.icon"
                                class="h-5 w-5 text-sky-500"
                            />
                            {{ item.title }}
                        </Link>

                        <div v-else class="space-y-1">
                            <div
                                class="flex items-center gap-3 p-3 text-xs font-semibold tracking-wider text-slate-400 uppercase"
                            >
                                <component
                                    :is="item.icon"
                                    v-if="item.icon"
                                    class="h-4 w-4"
                                />
                                {{ item.title }}
                            </div>
                            <div
                                class="ml-4 space-y-1 border-l-2 border-sky-100 pl-4"
                            >
                                <Link
                                    v-for="sub in item.items"
                                    :key="sub.title"
                                    :href="sub.href"
                                    @click="toggleMobileMenu"
                                    class="block py-2 text-sm font-medium text-slate-600 transition-colors hover:text-sky-600"
                                >
                                    {{ sub.title }}
                                </Link>
                            </div>
                        </div>
                    </template>
                </nav>

                <div class="border-t border-sky-50 p-6">
                    <div class="mb-4 flex items-center gap-3">
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-full bg-sky-500 font-bold text-white shadow-md"
                        >
                            {{ user?.name?.charAt(0) }}
                        </div>
                        <div class="min-w-0">
                            <p
                                class="truncate leading-none font-bold text-slate-800"
                            >
                                {{ user?.name }}
                            </p>
                            <span
                                class="text-xs font-medium text-sky-500 italic"
                                >{{ userRoles[0] }}</span
                            >
                        </div>
                    </div>
                    <Link
                        href="/logout"
                        method="post"
                        as="button"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-red-50 py-3 font-bold text-red-500 transition-colors hover:bg-red-100"
                    >
                        <LogOut class="h-4 w-4" /> Keluar
                    </Link>
                </div>
            </aside>
        </transition>

        <div
            v-if="isMobileMenuOpen"
            @click="isMobileMenuOpen = false"
            class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-sm md:hidden"
        ></div>

        <main class="flex min-w-0 flex-1 flex-col overflow-hidden">
            <div class="flex-1 overflow-y-auto bg-sky-50/30 p-4 md:p-8 lg:p-10">
                <slot />
            </div>
        </main>
    </div>
</template>
