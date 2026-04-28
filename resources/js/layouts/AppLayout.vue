<script setup lang="ts">
import { ref, computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import { 
    LogOut, Menu, X, LayoutGrid, ClipboardList, 
    ShieldCheck, Clock, TicketPlus, BarChart3, BookOpen 
} from 'lucide-vue-next'
import AppLogo from '@/components/AppLogo.vue' // Pastikan path benar

defineProps({
    breadcrumbs: {
        type: Array,
        default: () => []
    }
})

const page = usePage()
const user = page.props.auth?.user
const permissions = computed(() => page.props.auth?.permissions || [])
const userRoles = computed(() => page.props.auth?.roles || [])
const isMobileMenuOpen = ref(false)

const toggleMobileMenu = () => {
    isMobileMenuOpen.value = !isMobileMenuOpen.value
}

// Logic Permission yang sama dengan AppSidebar
const can = (permission: string) => {
    if (userRoles.value.includes('Admin')) return true
    return permissions.value.includes(permission)
}

// Logic Menu yang sama persis dengan AppSidebar
const mainNavItems = computed(() => {
    const roles = userRoles.value
    const isAdmin = roles.includes('Admin')
    const isHelpdesk = roles.includes('Helpdesk')
    const isClient = roles.includes('Client')
    const isKatim = roles.includes('Katim')
    const isTeknisi = roles.includes('Teknisi')

    const rawRole = roles[0]?.toLowerCase() || 'client'
    const prefix = isAdmin ? 'admin' : rawRole

    const menus = [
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
            title: 'Histori Tiket',
            href: `/${prefix}/tickets/history`,
            icon: BookOpen,
            show: (isKatim || isTeknisi) && can('ticket.view.history'),
        },
        // Management Sistem (Hanya untuk Admin)
        {
            title: 'Management Sistem',
            href: '#',
            icon: ShieldCheck,
            show: isAdmin,
            isSub: true,
            items: [
                { title: 'User', href: '/admin/users' },
                { title: 'Roles', href: '/admin/roles' },
                { title: 'OPD', href: '/admin/opd' },
                { title: 'SLA', href: '/admin/sla' },
                { title: 'Kategori', href: '/admin/categories' },
            ]
        },
    ]

    return menus.filter((menu) => menu.show)
})
</script>

<template>
    <div class="min-h-screen flex flex-col md:flex-row bg-sky-50/50 relative overflow-x-hidden font-sans">

        <header class="md:hidden bg-white border-b border-sky-100 px-4 py-3 flex justify-between items-center sticky top-0 z-40 shadow-sm">
            <div class="flex items-center gap-2">
                <AppLogo class="scale-75 origin-left" />
            </div>
            <button @click="toggleMobileMenu" class="p-2 text-sky-600 hover:bg-sky-50 rounded-md transition-colors">
                <Menu v-if="!isMobileMenuOpen" class="w-6 h-6" />
                <X v-else class="w-6 h-6" />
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
            <aside v-if="isMobileMenuOpen" class="fixed inset-y-0 right-0 z-50 w-72 bg-white shadow-2xl flex flex-col md:hidden">
                <div class="p-5 flex justify-between items-center border-b border-sky-50 bg-sky-50/30">
                    <span class="font-bold text-sky-600 italic">Menu Navigasi</span>
                    <button @click="toggleMobileMenu" class="p-1 hover:bg-white rounded-full shadow-sm">
                        <X class="w-6 h-6 text-sky-400" />
                    </button>
                </div>
                
                <nav class="p-4 space-y-1 flex-1 overflow-y-auto">
                    <template v-for="item in mainNavItems" :key="item.title">
                        <Link 
                            :href="item.href" 
                            @click="item.isSub ? null : toggleMobileMenu()"
                            class="flex items-center gap-3 p-3 rounded-xl text-slate-700 hover:bg-sky-50 hover:text-sky-600 font-medium transition-colors"
                        >
                            <component :is="item.icon" class="w-5 h-5 text-sky-500" />
                            {{ item.title }}
                        </Link>

                        <div v-if="item.items && item.show" class="ml-9 mt-1 space-y-1 border-l-2 border-sky-100 pl-4">
                            <Link 
                                v-for="sub in item.items" 
                                :key="sub.title" 
                                :href="sub.href"
                                @click="toggleMobileMenu"
                                class="block py-2 text-sm text-slate-500 hover:text-sky-600 transition-colors"
                            >
                                {{ sub.title }}
                            </Link>
                        </div>
                    </template>
                </nav>

                <div class="p-6 border-t border-sky-50">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-full bg-sky-500 flex items-center justify-center text-white font-bold shadow-md shadow-sky-200">
                            {{ user?.name?.charAt(0) }}
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-slate-800 leading-none truncate">{{ user?.name }}</p>
                            <span class="text-xs text-sky-500 font-medium italic">{{ userRoles[0] }}</span>
                        </div>
                    </div>
                    <Link href="/logout" method="post" as="button" class="w-full py-3 bg-red-50 text-red-500 font-bold rounded-xl flex items-center justify-center gap-2 hover:bg-red-100 transition-colors">
                        <LogOut class="w-4 h-4" /> Keluar Aplikasi
                    </Link>
                </div>
            </aside>
        </transition>

        <div v-if="isMobileMenuOpen" @click="isMobileMenuOpen = false" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-40 md:hidden"></div>

        <main class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <div class="flex-1 overflow-y-auto p-4 md:p-8 lg:p-10 bg-sky-50/30">
                <slot />
            </div>
        </main>

    </div>
</template>