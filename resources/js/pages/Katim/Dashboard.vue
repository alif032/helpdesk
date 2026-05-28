<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import type { BreadcrumbItem } from '@/types'
import { 
    LayoutDashboard, 
    Clock, 
    CheckCircle2, 
    PlusCircle,
    Timer,
    ChevronRight,
    History,
    UserCheck,
    Users,
    Building,
    Inbox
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

interface Ticket {
    id: number;
    no_tiket: string;
    title: string;
    status: string;
    priority: string;
    source: string;
    opd?: { name: string; code: string };
    subcategory?: { name: string };
    technician?: { name: string };
}

const props = defineProps<{
    stats: Stats;
    team_tickets: Ticket[];
    breadcrumbs: BreadcrumbItem[];
}>()
</script>

<template>
    <Head title="Dashboard Katim" />
    
    <AppLayout :breadcrumbs="[]">
        <div class="p-6 space-y-8 bg-gray-50/50 min-h-screen">
            <div class="flex items-center justify-between border-b border-gray-100 pb-5">
                <div>
                    <h1 class="text-xl font-bold text-gray-900 tracking-tight">Dashboard Ketua Tim</h1>
                    <p class="text-xs text-gray-500 mt-0.5">Monitoring progres pengerjaan tiket oleh anggota tim Anda.</p>
                </div>
                <div class="hidden md:flex items-center space-x-2 bg-blue-50 px-4 py-2 rounded-xl border border-blue-100">
                    <Users class="w-4 h-4 text-blue-600" />
                    <span class="text-xs font-bold text-blue-700">Team Monitor Active</span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-slate-100 rounded-xl text-slate-600"><LayoutDashboard class="w-6 h-6" /></div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Tiket Tim</p>
                        <p class="text-2xl font-bold text-gray-900 mt-0.5">{{ stats.total }}</p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-amber-50 rounded-xl text-amber-600"><PlusCircle class="w-6 h-6" /></div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Tiket Belum Ditangani</p>
                        <p class="text-2xl font-bold text-gray-900 mt-0.5">{{ stats.baru }}</p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-emerald-50 rounded-xl text-emerald-600"><CheckCircle2 class="w-6 h-6" /></div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Selesai</p>
                        <p class="text-2xl font-bold text-gray-900 mt-0.5">{{ stats.selesai }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-blue-50 rounded-xl text-blue-600"><Timer class="w-6 h-6" /></div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Dalam Pengerjaan</p>
                        <p class="text-2xl font-bold text-gray-900 mt-0.5">{{ stats.proses }}</p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-rose-50 rounded-xl text-rose-600"><Clock class="w-6 h-6" /></div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Tiket Pending</p>
                        <p class="text-2xl font-bold text-gray-900 mt-0.5">{{ stats.pending }}</p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-purple-50 rounded-xl text-purple-600"><UserCheck class="w-6 h-6" /></div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Menunggu Validasi</p>
                        <p class="text-2xl font-bold text-gray-900 mt-0.5">{{ stats.konfirmasi }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-5 border-b border-gray-50 flex items-center justify-between bg-white">
                    <div class="flex items-center space-x-2.5">
                        <div class="p-1.5 bg-slate-50 text-slate-500 rounded-lg border border-slate-100">
                            <History class="w-4 h-4" />
                        </div>
                        <h3 class="font-bold text-gray-800 text-sm">Aktivitas Tiket Tim Terbaru</h3>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50/70 text-[10px] uppercase tracking-widest font-bold text-gray-400 border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-4 w-28">Tiket</th>
                                <th class="px-6 py-4">Detail Aduan</th>
                                <th class="px-6 py-4">Instansi (OPD)</th>
                                <th class="px-6 py-4 w-52">Teknisi</th>
                                <th class="px-6 py-4 text-center w-36">Status</th>
                                <th class="px-6 py-4 text-center w-32">Prioritas</th>
                                <th class="px-6 py-4 text-right w-20">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-xs">
                            <tr 
                                v-for="ticket in team_tickets" 
                                :key="ticket.id" 
                                class="hover:bg-blue-50/10 transition-colors group"
                            >
                                <td class="px-6 py-4">
                                    <span class="font-mono text-xs font-bold text-blue-600 bg-blue-50/60 px-2.5 py-1 rounded-lg border border-blue-100/40">
                                        #{{ ticket.no_tiket }}
                                    </span>
                                </td>
                                
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-800 line-clamp-1 group-hover:text-blue-600 transition-colors">{{ ticket.title }}</div>
                                    <div class="flex flex-col gap-y-0.5 mt-1 text-[10px] text-gray-400 font-medium">
                                        <div>
                                            Kategori: <span class="text-gray-700 font-semibold">{{ ticket.subcategory?.name || 'Umum' }}</span>
                                        </div>
                                        <div>
                                            Sumber: <span class="text-blue-600 font-bold italic">{{ ticket.source }}</span>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <div v-if="ticket.opd" class="font-semibold text-gray-700 flex items-start gap-1.5 max-w-xs">
                                        <Building class="w-3.5 h-3.5 text-gray-400 shrink-0 mt-0.5" />
                                        <div class="leading-relaxed">
                                            <span class="line-clamp-2">{{ ticket.opd.name }}</span>
                                            <span class="inline-block mt-1 text-[9px] bg-blue-50 text-blue-600 font-mono font-bold px-1.5 py-0.5 rounded border border-blue-100/60 uppercase tracking-wider">
                                                {{ ticket.opd.code }}
                                            </span>
                                        </div>
                                    </div>
                                    <div v-else class="text-gray-400 italic flex items-center gap-1.5 font-medium">
                                        <Building class="w-3.5 h-3.5 text-gray-300" /> Internal System
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <div v-if="ticket.technician" class="flex items-center font-semibold text-gray-700 whitespace-normal">
                                        <div class="w-5 h-5 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-[9px] mr-2 font-bold uppercase border border-blue-200/30 shrink-0">
                                            {{ ticket.technician.name.charAt(0) }}
                                        </div>
                                        <span class="wrap-break-word leading-snug">{{ ticket.technician.name }}</span>
                                    </div>
                                    <span v-else class="text-gray-400 italic font-medium">Belum Diplot</span>
                                </td>

                                <td class="px-6 py-4 text-center">
                                    <TicketStatusBadge :status="ticket.status" />
                                </td>

                                <td class="px-6 py-4 text-center uppercase text-[10px] font-black tracking-wider">
                                    <span v-if="ticket.priority?.toLowerCase() === 'urgent'" class="text-purple-700 bg-purple-100 px-2.5 py-1 rounded-xl border border-purple-200 font-semibold uppercase tracking-wider text-[11px]">Urgent</span>
                                    <span v-else-if="ticket.priority?.toLowerCase() === 'high'" class="text-rose-600 bg-rose-50 px-2.5 py-1 rounded-xl border border-rose-100/70">High</span>
                                    <span v-else-if="ticket.priority?.toLowerCase() === 'medium'" class="text-amber-600 bg-amber-50 px-2.5 py-1 rounded-xl border border-amber-100/70">Medium</span>
                                    <span v-else-if="ticket.priority?.toLowerCase() === 'low'" class="text-blue-600 bg-blue-50 px-2.5 py-1 rounded-xl border border-blue-100/70">Low</span>
                                    <span v-else class="text-slate-400 italic font-normal normal-case">Unset</span>
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <Link 
                                        :href="`/katim/tickets/${ticket.id}`" 
                                        class="inline-flex items-center justify-center w-7 h-7 rounded-xl bg-white border border-gray-200 text-gray-400 hover:border-blue-500 hover:bg-blue-50 hover:text-blue-600 transition-all shadow-sm"
                                    >
                                        <ChevronRight class="w-3.5 h-3.5" />
                                    </Link>
                                </td>
                            </tr>

                            <tr v-if="team_tickets.length === 0">
                                <td colspan="7" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center space-y-2.5 max-w-sm mx-auto">
                                        <div class="p-3 bg-gray-50 rounded-2xl text-gray-300">
                                            <Inbox class="w-6 h-6" />
                                        </div>
                                        <div>
                                            <p class="text-gray-800 text-xs font-bold">Aktivitas Kosong</p>
                                            <p class="text-gray-400 text-[11px] mt-0.5">Belum ada tiket tim terbaru yang masuk.</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>