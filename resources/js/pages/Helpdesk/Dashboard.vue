<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import TicketStatusBadge from '@/components/Tickets/TicketStatusBadge.vue' // <-- Komponen badge warna terpusat
import type { BreadcrumbItem } from '@/types'
import { 
    LayoutDashboard, 
    Clock, 
    CheckCircle2, 
    PlusCircle,
    Timer,
    ChevronRight,
    History,
    UserCheck
} from 'lucide-vue-next'

interface Stats {
    total: number;
    baru: number;
    proses: number;
    pending: number;
    konfirmasi: number;
    selesai: number;
}

const props = defineProps<{
    stats: Stats;
    recent_inputs: any[];
    breadcrumbs: BreadcrumbItem[];
}>()
</script>

<template>
    <Head title="Dashboard Helpdesk" />
    
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 space-y-8 bg-slate-50/50 min-h-screen">
            
            <div>
                <h1 class="text-2xl font-black text-slate-900 uppercase tracking-tight">Dashboard Helpdesk</h1>
                <p class="text-slate-500 text-xs font-medium">Ringkasan aktivitas penanganan dan status tiket yang Anda kelola.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60 flex items-center space-x-4">
                    <div class="p-3 bg-slate-100 rounded-xl text-slate-600">
                        <LayoutDashboard class="w-5 h-5" />
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Total Aduan Masuk</p>
                        <p class="text-2xl font-bold text-slate-900">{{ stats.total }}</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60 flex items-center space-x-4">
                    <div class="p-3 bg-amber-50 rounded-xl text-amber-600">
                        <PlusCircle class="w-5 h-5" />
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Tiket Baru</p>
                        <p class="text-2xl font-bold text-slate-900">{{ stats.baru }}</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60 flex items-center space-x-4">
                    <div class="p-3 bg-emerald-50 rounded-xl text-emerald-600">
                        <CheckCircle2 class="w-5 h-5" />
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Selesai Ditangani</p>
                        <p class="text-2xl font-bold text-slate-900">{{ stats.selesai }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60 flex items-center space-x-4">
                    <div class="p-3 bg-blue-50 rounded-xl text-blue-600">
                        <Timer class="w-5 h-5" />
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Sedang Diproses</p>
                        <p class="text-2xl font-bold text-slate-900">{{ stats.proses }}</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60 flex items-center space-x-4">
                    <div class="p-3 bg-rose-50 rounded-xl text-rose-600">
                        <Clock class="w-5 h-5" />
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Status Pending</p>
                        <p class="text-2xl font-bold text-slate-900">{{ stats.pending }}</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60 flex items-center space-x-4">
                    <div class="p-3 bg-purple-50 rounded-xl text-purple-600">
                        <UserCheck class="w-5 h-5" />
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Perlu Konfirmasi</p>
                        <p class="text-2xl font-bold text-slate-900">{{ stats.konfirmasi }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <History class="w-4 h-4 text-slate-400" />
                        <h3 class="font-bold text-sm text-slate-800 uppercase tracking-wider">5 Tiket Terakhir Diinput</h3>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50/70 text-slate-400 text-[10px] uppercase tracking-widest font-black border-b border-slate-100">
                            <tr>
                                <th class="px-6 py-4">No Tiket</th>
                                <th class="px-6 py-4">Informasi Masalah & Pemohon</th>
                                <th class="px-6 py-4 text-center">Status</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            <tr v-for="ticket in recent_inputs" :key="ticket.id" class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4 font-mono font-bold text-blue-600">
                                    {{ ticket.no_tiket }}
                                </td>
                                
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-800 tracking-tight line-clamp-1">{{ ticket.title }}</div>
                                    <div class="flex items-center gap-1.5 text-xs text-slate-400 font-medium mt-0.5">
                                        <span>{{ ticket.subcategory?.name || 'Kategori Umum' }}</span>
                                        <span v-if="ticket.opd?.name" class="text-slate-300">•</span>
                                        <span v-if="ticket.opd?.name" class="text-blue-500 font-semibold">{{ ticket.opd.name }}</span>
                                    </div>
                                </td>
                                
                                <td class="px-6 py-4 text-center">
                                    <TicketStatusBadge :status="ticket.status" />
                                </td>
                                
                                <td class="px-6 py-4 text-right">
                                    <Link 
                                        :href="`/helpdesk/tickets/${ticket.id}`" 
                                        class="text-slate-400 hover:text-blue-600 hover:bg-blue-50 p-2 rounded-xl inline-flex items-center justify-center transition-all"
                                    >
                                        <ChevronRight class="w-4 h-4" />
                                    </Link>
                                </td>
                            </tr>
                            
                            <tr v-if="recent_inputs.length === 0">
                                <td colspan="4" class="px-6 py-12 text-center text-xs text-slate-400 italic uppercase font-bold tracking-wider">
                                    Belum ada tiket yang diinput ke dalam sistem.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </AppLayout>
</template>