<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import type { BreadcrumbItem } from '@/types'
import { 
    LayoutDashboard, 
    CheckCircle2, 
    Timer,
    ChevronRight,
    ClipboardList,
    Layers,
    UserCheck,
    Clock,
    Inbox,
    Building,
    User,
    AlertCircle
} from 'lucide-vue-next'
import TicketStatusBadge from '@/components/Tickets/TicketStatusBadge.vue'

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
    my_tasks: any[];
    available_pool: any[];
    breadcrumbs: BreadcrumbItem[];
}>()
</script>

<template>
    <Head title="Dashboard Teknisi" />
    
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 space-y-6 bg-gray-50/50 min-h-screen">
            <div class="border-b border-gray-100 pb-4">
                <h1 class="text-xl font-bold text-gray-900 tracking-tight">Dashboard Teknisi</h1>
                <p class="text-gray-500 text-xs mt-0.5">Kelola tugas harian dan pantau antrean tiket tim Anda secara real-time.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-2.5 bg-blue-50 text-blue-600 rounded-xl">
                        <Timer class="w-5 h-5" />
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Sedang Dikerjakan</p>
                        <p class="text-xl font-bold text-gray-900 mt-0.5">{{ stats.proses }}</p>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-2.5 bg-amber-50 text-amber-600 rounded-xl">
                        <UserCheck class="w-5 h-5" />
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Menunggu Konfirmasi</p>
                        <p class="text-xl font-bold text-gray-900 mt-0.5">{{ stats.konfirmasi }}</p>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-2.5 bg-emerald-50 text-emerald-600 rounded-xl">
                        <CheckCircle2 class="w-5 h-5" />
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Total Selesai</p>
                        <p class="text-xl font-bold text-gray-900 mt-0.5">{{ stats.selesai }}</p>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-2.5 bg-slate-100 text-slate-600 rounded-xl">
                        <LayoutDashboard class="w-5 h-5" />
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Total Penugasan</p>
                        <p class="text-xl font-bold text-gray-900 mt-0.5">{{ stats.total }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                
                <div class="lg:col-span-5 space-y-3">
                    <div class="flex items-center justify-between px-1">
                        <div class="flex items-center gap-2">
                            <ClipboardList class="w-4 h-4 text-blue-600" />
                            <h3 class="font-bold text-gray-800 text-sm">Tugas Saya Saat Ini</h3>
                        </div>
                        <Link href="/teknisi/tickets/my-tasks" class="text-[11px] font-semibold text-blue-600 hover:underline">
                            Lihat Semua
                        </Link>
                    </div>
                    
                    <div class="space-y-3">
                        <div 
                            v-for="task in my_tasks" 
                            :key="task.id" 
                            class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm transition-all cursor-pointer group flex flex-col justify-between min-h-[140px]" 
                            :class="task.status?.toLowerCase() === 'konfirmasi' ? 'hover:border-amber-200 bg-amber-50/5' : 'hover:border-blue-200'"
                            @click="$inertia.visit(`/teknisi/tickets/${task.id}`)"
                        >
                            <div>
                                <div class="flex justify-between items-center mb-2">
                                    <span class="font-mono text-[10px] font-bold text-blue-600 bg-blue-50/60 px-1.5 py-0.5 rounded border border-blue-100/40">
                                        #{{ task.no_tiket }}
                                    </span>
                                    <TicketStatusBadge :status="task.status" />
                                </div>

                                <h4 class="font-bold text-gray-800 text-xs line-clamp-1 group-hover:text-blue-600 transition-colors">
                                    {{ task.title }}
                                </h4>
                                
                                <div class="mt-2 space-y-1 text-[10px] text-gray-400 font-medium">
                                    <div class="flex items-center gap-1 text-gray-600">
                                        <Building class="w-3 h-3 text-gray-400 shrink-0" />
                                        <span class="truncate">{{ task.opd?.name || 'Instansi Umum' }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="bg-slate-100 text-slate-600 px-1 rounded font-bold text-[9px] uppercase tracking-wide">
                                            {{ task.subcategory?.name || 'Umum' }}
                                        </span>
                                        <span class="flex items-center gap-0.5">
                                            <User class="w-2.5 h-2.5" /> {{ task.user?.name || '-' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between pt-2.5 mt-3 border-t border-gray-50 text-[10px] font-medium text-gray-400">
                                <div class="flex items-center">
                                    <Clock class="w-3 h-3 mr-1 text-gray-300" />
                                    {{ new Date(task.created_at).toLocaleDateString('id-ID', { day: '2-digit', month: 'short' }) }}
                                </div>
                                <div class="font-bold flex items-center gap-0.5 opacity-0 group-hover:opacity-100 transition-all"
                                     :class="task.status?.toLowerCase() === 'konfirmasi' ? 'text-amber-600' : 'text-blue-600'">
                                    <span>Buka</span> 
                                    <ChevronRight class="w-3 h-3" />
                                </div>
                            </div>
                        </div>
                        
                        <div v-if="my_tasks.length === 0" class="bg-white rounded-2xl border border-gray-100 p-8 text-center shadow-sm">
                            <div class="p-2.5 bg-gray-50 rounded-xl text-gray-300 w-10 h-10 flex items-center justify-center mx-auto mb-2">
                                <CheckCircle2 class="w-5 h-5 text-gray-400" />
                            </div>
                            <p class="text-gray-800 text-xs font-bold">Tidak Ada Tugas Aktif</p>
                            <p class="text-gray-400 text-[11px] mt-0.5 max-w-xs mx-auto">Semua pekerjaan Anda telah selesai. Silakan ambil tugas baru di kolom antrean.</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-3">
                    <div class="flex items-center gap-2 px-1">
                        <Layers class="w-4 h-4 text-amber-500" />
                        <h3 class="font-bold text-gray-800 text-sm">Antrean Tiket Tim</h3>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead class="bg-gray-50/70 text-[10px] uppercase tracking-widest font-bold text-gray-400 border-b border-gray-100">
                                    <tr>
                                        <th class="px-6 py-3.5">Detail Aduan / Instansi</th>
                                        <th class="px-6 py-3.5 text-right w-28">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50 text-xs">
                                    <tr 
                                        v-for="pool in available_pool" 
                                        :key="pool.id" 
                                        class="hover:bg-blue-50/10 transition-colors group"
                                    >
                                        <td class="px-6 py-3.5">
                                            <div class="flex items-center gap-2 mb-1">
                                                <span class="font-mono text-[10px] font-bold text-blue-600 bg-blue-50/60 px-1.5 py-0.5 rounded border border-blue-100/40">
                                                    #{{ pool.no_tiket }}
                                                </span>
                                                <span class="text-gray-800 font-bold line-clamp-1 group-hover:text-blue-600 transition-colors">
                                                    {{ pool.title }}
                                                </span>
                                            </div>
                                            
                                            <div class="flex flex-col gap-y-0.5 text-[10px] text-gray-400 font-medium">
                                                <div class="flex items-center gap-1 text-gray-600">
                                                    <Building class="w-3 h-3 text-gray-400 shrink-0" />
                                                    <span class="truncate">{{ pool.opd?.name || 'Instansi Umum' }}</span>
                                                    <span v-if="pool.opd?.code" class="text-[9px] bg-blue-50 text-blue-600 font-mono font-bold px-1 rounded border border-blue-100/40 uppercase">
                                                        {{ pool.opd.code }}
                                                    </span>
                                                </div>
                                                <div class="flex items-center gap-3 mt-0.5">
                                                    <span class="bg-slate-100 text-slate-600 px-1 rounded font-bold text-[9px] uppercase tracking-wide">
                                                        {{ pool.subcategory?.name || 'Umum' }}
                                                    </span>
                                                    <span class="flex items-center gap-0.5 text-gray-400">
                                                        <User class="w-2.5 h-2.5" /> {{ pool.user?.name || '-' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <td class="px-6 py-3.5 text-right">
                                            <Link 
                                                :href="`/teknisi/tickets/${pool.id}`" 
                                                class="inline-flex items-center justify-center bg-slate-900 text-white px-3 py-1.5 rounded-xl text-[10px] font-bold hover:bg-blue-600 active:scale-95 transition-all shadow-sm whitespace-nowrap"
                                            >
                                                <span>Ambil Tugas</span>
                                            </Link>
                                        </td>
                                    </tr>

                                    <tr v-if="available_pool.length === 0">
                                        <td colspan="2" class="px-6 py-12 text-center">
                                            <div class="flex flex-col items-center justify-center space-y-2 max-w-xs mx-auto">
                                                <div class="p-2.5 bg-gray-50 rounded-xl text-gray-300">
                                                    <Inbox class="w-5 h-5" />
                                                </div>
                                                <div>
                                                    <p class="text-gray-800 text-xs font-bold">Antrean Tiket Kosong</p>
                                                    <p class="text-gray-400 text-[10px] mt-0.5">Belum ada tiket baru dari klien yang masuk ke dalam antrean regu Anda.</p>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="p-3 bg-gray-50/70 text-center border-t border-gray-100">
                            <Link 
                                href="/teknisi/tickets" 
                                class="text-[11px] font-bold text-gray-500 hover:text-blue-600 transition-colors inline-flex items-center gap-1"
                            >
                                <span>Lihat Semua Antrean</span>
                                <ChevronRight class="w-3 h-3" />
                            </Link>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AppLayout>
</template>