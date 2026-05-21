<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import { ref, computed } from 'vue'
import TicketStatusBadge from '@/components/Tickets/TicketStatusBadge.vue'
import { Eye, Search, CheckCircle2, Building2, Calendar, User, ArrowRight } from 'lucide-vue-next'

const props = defineProps<{
    tickets: any[];
    stats: any;
}>()

// State untuk filter pencarian lokal di frontend
const searchQuery = ref('')

// Filter tiket secara realtime berdasarkan Nomor Tiket atau Judul
const filteredTickets = computed(() => {
    return props.tickets.filter(ticket => {
        const search = searchQuery.value.toLowerCase()
        return (
            ticket.no_tiket.toLowerCase().includes(search) ||
            ticket.title.toLowerCase().includes(search)
        )
    })
})

// Helper format tanggal minimalis dan informatif
const formatDate = (dateString: string) => {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    });
};
</script>

<template>
    <Head title="Riwayat Tiket Selesai" />
    
    <AppLayout :breadcrumbs="[]">
        <div class="p-6 space-y-6 bg-slate-50/60 min-h-screen">
            
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 bg-white p-6 rounded-2xl border border-slate-200/50 shadow-sm">
                <div>
                    <div class="flex items-center gap-2 text-blue-600 font-bold text-xs uppercase tracking-widest">
                        <CheckCircle2 class="w-4 h-4 text-emerald-500" />
                        Arsip Sistem
                    </div>
                    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight mt-1">Riwayat Laporan Selesai</h1>
                    <p class="text-slate-500 text-xs mt-0.5">Daftar seluruh aduan manual yang telah diselesaikan dan ditutup oleh tim teknis.</p>
                </div>
                <Link 
                    href="/helpdesk/tickets/create" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl font-semibold text-xs tracking-wide transition-all shadow-md shadow-blue-500/10 hover:shadow-blue-500/20 flex items-center justify-center gap-2 self-start sm:self-auto"
                >
                    + Input Laporan Baru
                </Link>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm overflow-hidden">
                
                <div class="p-5 border-b border-slate-100 bg-slate-50/30 flex flex-col sm:flex-row gap-4 justify-between sm:items-center">
                    <div class="relative w-full sm:w-80">
                        <Search class="absolute left-3.5 top-3 text-slate-400 w-4 h-4" />
                        <input 
                            v-model="searchQuery"
                            type="text" 
                            placeholder="Cari nomor tiket atau judul aduan..." 
                            class="pl-10 pr-4 py-2.5 w-full border border-slate-200 bg-white rounded-xl text-xs font-medium focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all placeholder:text-slate-400 shadow-inner"
                        >
                    </div>
                    
                    <div class="text-xs font-semibold text-slate-600 bg-white border border-slate-200 px-4 py-2.5 rounded-xl flex items-center gap-3 shadow-sm self-start sm:self-auto">
                        <span class="text-slate-400 uppercase tracking-wider text-[10px] font-bold">Total Rekaman:</span>
                        <span class="font-black text-slate-800 text-base">{{ filteredTickets.length }}</span>
                    </div>
                </div>

                <div v-if="filteredTickets.length === 0" class="p-20 text-center">
                    <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-3">
                        <Search class="w-6 h-6" />
                    </div>
                    <h3 class="text-slate-700 font-bold text-sm">Tidak Ada Riwayat Ditemukan</h3>
                    <p class="text-slate-400 text-xs mt-1">Data tidak tersedia atau tidak cocok dengan kata kunci pencarian Anda.</p>
                </div>

                <div v-else class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50/70 text-[11px] font-bold uppercase text-slate-500 tracking-wider border-b border-slate-200/60">
                            <tr>
                                <th class="px-6 py-4.5 w-40">Kode Tiket</th>
                                <th class="px-6 py-4.5">Detail Masalah</th>
                                <th class="px-6 py-4.5">Instansi Pelapor</th>
                                <th class="px-6 py-4.5">Selesai Oleh</th>
                                <th class="px-6 py-4.5 text-center w-32">Status</th>
                                <th class="px-6 py-4.5 text-center w-24">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            <tr v-for="ticket in filteredTickets" :key="ticket.id" class="hover:bg-blue-50/20 transition-colors group">
                                
                                <td class="px-6 py-4">
                                    <span class="font-mono font-bold text-blue-600 bg-blue-50 px-2.5 py-1.5 rounded-lg border border-blue-100 block w-max">
                                        {{ ticket.no_tiket }}
                                    </span>
                                </td>
                                
                                <td class="px-6 py-4 max-w-sm">
                                    <div class="font-semibold text-slate-800 tracking-tight line-clamp-1 group-hover:text-blue-600 transition-colors">
                                        {{ ticket.title }}
                                    </div>
                                    <div class="flex items-center gap-3 text-slate-400 font-medium text-[11px] mt-1">
                                        <span class="flex items-center gap-1">
                                            <Calendar class="w-3.5 h-3.5" />
                                            Masuk: {{ formatDate(ticket.created_at) }}
                                        </span>
                                        <ArrowRight class="w-3 h-3 text-slate-300" />
                                        <span class="text-emerald-600 font-semibold bg-emerald-50 px-1.5 py-0.5 rounded">
                                            Selesai: {{ formatDate(ticket.completed_at) }}
                                        </span>
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-1.5 font-semibold text-slate-700">
                                        <Building2 class="w-3.5 h-3.5 text-slate-400 shrink-0" />
                                        <span class="line-clamp-1">{{ ticket.opd?.name || '-' }}</span>
                                    </div>
                                    <div class="text-[10px] text-slate-400 font-medium mt-1 pl-5">
                                        Media: <span class="text-slate-600 underline decoration-slate-200 font-semibold">{{ ticket.source_information?.name || 'Manual' }}</span>
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-1.5 text-slate-700 font-medium">
                                        <User class="w-3.5 h-3.5 text-slate-400 shrink-0" />
                                        <span>{{ ticket.technician?.name || 'Tim Teknik' }}</span>
                                    </div>
                                    <div class="text-[10px] text-slate-400 font-semibold mt-1 pl-5 uppercase tracking-wider">
                                        {{ ticket.team?.name || 'No Team' }}
                                    </div>
                                </td>
                                
                                <td class="px-6 py-4 text-center">
                                    <div class="inline-block scale-95 origin-center">
                                        <TicketStatusBadge :status="ticket.status" />
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-center">
                                    <Link 
                                        :href="`/helpdesk/tickets/${ticket.id}`" 
                                        class="text-slate-400 hover:text-blue-600 hover:bg-blue-50 border border-transparent hover:border-blue-100 p-2 rounded-xl inline-flex items-center justify-center transition-all shadow-sm bg-slate-50/50"
                                        title="Lihat Detail Riwayat"
                                    >
                                        <Eye class="w-4 h-4" />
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