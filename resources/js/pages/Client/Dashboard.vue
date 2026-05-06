<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import type { BreadcrumbItem } from '@/types'
import { 
    LayoutDashboard, 
    Clock, 
    CheckCircle2, 
    AlertCircle,
    PlusCircle,
    Timer,
    ChevronRight,
    History,
    Wrench,
    UserCheck
} from 'lucide-vue-next'

// Interface Stats yang lengkap sesuai Repository
interface Stats {
    total: number;
    baru: number;
    proses: number;
    pending: number;
    konfirmasi: number; // Ini status STATUS_WAITING_CONFIRMATION
    selesai: number;
}

const props = defineProps<{
    title: string; // Dashboard Client / Dashboard Helpdesk dll
    stats: Stats;
    recent_tickets: any[];
    breadcrumbs: BreadcrumbItem[];
}>()

// Helper Warna Status (Sangat Konsisten)
const getStatusTheme = (status: string) => {
    const s = status.toLowerCase();
    if (s.includes('baru')) return 'bg-amber-50 text-amber-600 border-amber-100';
    if (s.includes('proses')) return 'bg-blue-50 text-blue-600 border-blue-100';
    if (s.includes('konfirmasi')) return 'bg-purple-50 text-purple-600 border-purple-100';
    if (s.includes('selesai')) return 'bg-emerald-50 text-emerald-600 border-emerald-100';
    if (s.includes('pending')) return 'bg-rose-50 text-rose-600 border-rose-100';
    return 'bg-gray-50 text-gray-600 border-gray-100';
};
</script>

<template>
    <Head :title="props.title" />
    
    <AppLayout :breadcrumbs="props.breadcrumbs">
        <div class="p-6 space-y-8 bg-gray-50/50 min-h-screen">
            <!-- Header -->
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ props.title }}</h1>
                <p class="text-gray-500 text-sm">Pantau ringkasan data dan aktivitas tiket terbaru Anda.</p>
            </div>

            <!-- Stats Grid - Baris 1 -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-slate-100 rounded-xl text-slate-600"><LayoutDashboard class="w-6 h-6" /></div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase">Total Tiket</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-amber-50 rounded-xl text-amber-600"><PlusCircle class="w-6 h-6" /></div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase">Tiket Baru</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.baru }}</p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-emerald-50 rounded-xl text-emerald-600"><CheckCircle2 class="w-6 h-6" /></div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase">Selesai</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.selesai }}</p>
                    </div>
                </div>
            </div>

            <!-- Stats Grid - Baris 2 -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-blue-50 rounded-xl text-blue-600"><Timer class="w-6 h-6" /></div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase">Sedang Diproses</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.proses }}</p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-rose-50 rounded-xl text-rose-600"><Clock class="w-6 h-6" /></div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase">Pending</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.pending }}</p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-purple-50 rounded-xl text-purple-600"><UserCheck class="w-6 h-6" /></div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase">Butuh Konfirmasi</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.konfirmasi }}</p>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-50 flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <History class="w-5 h-5 text-gray-400" />
                        <h3 class="font-bold text-gray-800">Tiket Terbaru</h3>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50/50 text-gray-400 text-[11px] uppercase tracking-widest font-bold">
                            <tr>
                                <th class="px-6 py-4">ID Tiket</th>
                                <th class="px-6 py-4">Judul Aduan</th>
                                <th class="px-6 py-4 text-center">Status</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <tr v-for="ticket in recent_tickets" :key="ticket.id" class="hover:bg-blue-50/20 transition-colors">
                                <td class="px-6 py-4 font-bold text-blue-600 text-sm">#{{ ticket.no_tiket }}</td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-semibold text-gray-800">{{ ticket.title }}</div>
                                    <div class="text-xs text-gray-400">{{ ticket.subcategory?.name }}</div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span :class="getStatusTheme(ticket.status)" class="px-3 py-1 rounded-full text-[10px] font-bold border uppercase">
                                        {{ ticket.status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <Link :href="`/client/tickets/${ticket.id}`" class="text-blue-600 hover:bg-blue-100 p-2 rounded-lg inline-block transition-all">
                                        <ChevronRight class="w-4 h-4" />
                                    </Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>