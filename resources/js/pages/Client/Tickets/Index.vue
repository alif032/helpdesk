<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'
import { Link, Head } from '@inertiajs/vue3'
import TicketStatusBadge from '@/components/Tickets/TicketStatusBadge.vue' // <-- Menggunakan badge status terpusat
import { Plus, Clock, AlertCircle, Eye, Layers, Calendar } from 'lucide-vue-next'

const props = defineProps<{ 
    tickets: any[] 
}>()

// Helper format tanggal seragam dengan halaman helpdesk
const formatDate = (dateString: string) => {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    }) + ' • ' + date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
}
</script>

<template>
    <Head title="Tiket Saya" />
    
    <AppLayout>
        <div class="p-6 space-y-6 bg-slate-50/60 min-h-screen w-full">
            
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 bg-white p-6 rounded-2xl border border-slate-200/50 shadow-sm">
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight uppercase">Riwayat Pengaduan</h1>
                    <p class="text-slate-500 text-xs font-medium mt-0.5">Pantau status penanganan kendala yang telah Anda laporkan ke pusat bantuan.</p>
                </div>
                <Link 
                    href="/client/tickets/create" 
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider transition-all shadow-md bg-blue-600 text-white hover:bg-blue-700 shadow-blue-500/10 hover:shadow-blue-500/20 self-start sm:self-auto"
                >
                    <Plus class="w-4 h-4" />
                    Buat Laporan Baru
                </Link>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm overflow-hidden">
                
                <div class="p-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-2">
                    <Clock class="w-4 h-4 text-blue-500" />
                    <span class="text-xs font-black text-slate-700 uppercase tracking-widest">Daftar Berkas Aduan Anda</span>
                    <span class="ml-2 bg-slate-200/60 text-slate-700 font-bold text-[10px] px-2 py-0.5 rounded-full">{{ tickets.length }} Tiket</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50/70 text-[10px] font-bold uppercase text-slate-400 tracking-widest border-b border-slate-100">
                            <tr>
                                <th class="px-6 py-4 w-40">Nomor Tiket</th>
                                <th class="px-6 py-4">Informasi Masalah</th>
                                <th class="px-6 py-4">Waktu Pelaporan</th>
                                <th class="px-6 py-4 text-center w-36">Status</th>
                                <th class="px-6 py-4 text-right w-24">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            <tr v-for="ticket in tickets" :key="ticket.id" class="hover:bg-blue-50/10 transition-colors group">
                                
                                <td class="px-6 py-4">
                                    <span class="font-mono font-bold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-lg border border-blue-100 block w-max text-xs">
                                        {{ ticket.no_tiket }}
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-800 tracking-tight line-clamp-1 group-hover:text-blue-600 transition-colors">
                                        {{ ticket.title }}
                                    </div>
                                    <div class="flex items-center gap-1 text-[10px] text-slate-400 font-medium mt-0.5">
                                        <Layers class="w-3 h-3 text-slate-300" />
                                        <span>{{ ticket.subcategory?.name || 'Uncategorized' }}</span>
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-1.5 text-xs text-slate-500 font-medium tabular-nums">
                                        <Calendar class="w-3.5 h-3.5 text-slate-300 shrink-0" />
                                        <span>{{ formatDate(ticket.created_at) }}</span>
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-center">
                                    <div class="inline-block scale-95 origin-center">
                                        <TicketStatusBadge :status="ticket.status" />
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <Link 
                                        :href="`/client/tickets/${ticket.id}`" 
                                        class="text-slate-400 hover:text-blue-600 hover:bg-blue-50 border border-transparent hover:border-blue-100 p-2 rounded-xl inline-flex items-center justify-center transition-all shadow-sm bg-slate-50/50"
                                    >
                                        <Eye class="w-4 h-4" />
                                    </Link>
                                </td>
                            </tr>

                            <tr v-if="tickets.length === 0">
                                <td colspan="5" class="p-20 text-center">
                                    <div class="flex flex-col items-center max-w-sm mx-auto">
                                        <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mb-3">
                                            <AlertCircle class="w-6 h-6" />
                                        </div>
                                        <h3 class="text-slate-700 font-bold text-xs uppercase tracking-wider">Belum Ada Riwayat</h3>
                                        <p class="text-slate-400 text-xs mt-1">Anda belum pernah membuat laporan atau aduan kendala di dalam sistem ini.</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <p class="text-center text-[10px] text-slate-400 font-bold uppercase tracking-[0.2em]">Layanan Helpdesk</p>
        </div>
    </AppLayout>
</template>