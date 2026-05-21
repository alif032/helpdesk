<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import type { BreadcrumbItem } from '@/types'
import { History, Search, ChevronRight, User, Building, Filter, Inbox, Layers } from 'lucide-vue-next'
import { ref, computed } from 'vue'
import TicketStatusBadge from '@/components/Tickets/TicketStatusBadge.vue'

interface Ticket {
    id: number;
    no_tiket: string;
    title: string;
    status: string;
    source: string;
    created_at: string;
    updated_at: string;
    user: { name: string };
    technician: { name: string } | null;
    subcategory: { name: string };
    opd?: { name: string; code: string };
}

const props = defineProps<{
    history_tickets: Ticket[];
}>()

const searchQuery = ref('')
const sourceFilter = ref('')

const breadcrumbItems: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/katim/dashboard' },
    { title: 'Riwayat Tiket Tim', href: '/katim/tickets/history' },
]

// Sistem Filter Arsip Lokal Komplit
const filteredTickets = computed(() => {
    if (!props.history_tickets) return [];
    
    const query = searchQuery.value.toLowerCase();
    const source = sourceFilter.value;
    
    return props.history_tickets.filter(ticket => {
        const matchesSearch = (
            ticket.no_tiket.toLowerCase().includes(query) ||
            ticket.title.toLowerCase().includes(query) ||
            (ticket.technician?.name.toLowerCase().includes(query) ?? false) ||
            (ticket.opd?.name.toLowerCase().includes(query) ?? false)
        );
        
        const matchesSource = source ? ticket.source === source : true;
        
        return matchesSearch && matchesSource;
    });
})

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    })
}
</script>

<template>
    <Head title="Riwayat Tiket Tim" />
    
    <AppLayout :breadcrumbs="[]">
        <div class="p-6 space-y-6 bg-gray-50/50 min-h-screen">
            
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-gray-100 pb-5">
                <div>
                    <h1 class="text-xl font-bold text-gray-900 tracking-tight flex items-center gap-2">
                        Riwayat Tiket Tim
                    </h1>
                    <p class="text-xs text-gray-500 mt-0.5">Daftar arsip seluruh aduan yang telah diselesaikan oleh tim Anda.</p>
                </div>

                <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
                    <div class="relative w-full sm:w-44">
                        <Filter class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" />
                        <select 
                            v-model="sourceFilter"
                            class="w-full pl-9 pr-8 py-2 border border-gray-200 rounded-xl text-xs bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-gray-700 appearance-none cursor-pointer"
                        >
                            <option value="">Semua Sumber</option>
                            <option value="Client">Portal Client</option>
                            <option value="Helpdesk">Input Helpdesk</option>
                        </select>
                    </div>

                    <div class="relative w-full sm:w-64">
                        <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                        <input 
                            v-model="searchQuery"
                            type="text" 
                            placeholder="Cari nomor, judul, atau teknisi..." 
                            class="w-full pl-9 pr-4 py-2 bg-white border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm placeholder:text-gray-400 text-gray-700"
                        />
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50/70 text-[10px] uppercase tracking-widest font-bold text-gray-400 border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-4 w-28">Tiket</th>
                                <th class="px-6 py-4">Detail Aduan</th>
                                <th class="px-6 py-4">Instansi (OPD)</th>
                                <th class="px-6 py-4">Teknisi Pelaksana</th>
                                <th class="px-6 py-4 text-center w-36">Status</th>
                                <th class="px-6 py-4 w-36">Tanggal Selesai</th>
                                <th class="px-6 py-4 text-right w-24">Aksi</th>
                            </tr>
                        </thead>
                        
                        <tbody class="divide-y divide-gray-50 text-xs">
                            <tr 
                                v-for="ticket in filteredTickets" 
                                :key="ticket.id" 
                                class="hover:bg-blue-50/10 transition-colors group"
                            >
                                <td class="px-6 py-4">
                                    <span class="font-mono text-xs font-bold text-blue-600 bg-blue-50/60 px-2.5 py-1 rounded-lg border border-blue-100/40">
                                        #{{ ticket.no_tiket }}
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-800 line-clamp-1 group-hover:text-blue-600 transition-colors">
                                        {{ ticket.title }}
                                    </div>
                                    <div class="flex flex-col gap-y-0.5 mt-1 text-[10px] text-gray-400 font-medium">
                                        <div class="flex items-center gap-1">
                                            <span>Kategori:</span>
                                            <span class="text-gray-700 font-semibold flex items-center gap-1">
                                                <Layers class="w-2.5 h-2.5 text-gray-400" />
                                                {{ ticket.subcategory?.name || 'Umum' }}
                                            </span>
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
                                    <div v-if="ticket.technician" class="flex items-center font-semibold text-gray-700">
                                        <div class="w-5 h-5 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-[9px] mr-2 font-bold uppercase border border-blue-200/30">
                                            {{ ticket.technician.name.charAt(0) }}
                                        </div>
                                        <span class="line-clamp-1">{{ ticket.technician.name }}</span>
                                    </div>
                                    <span v-else class="text-gray-400 italic font-medium">Tidak ada pelaksana</span>
                                </td>

                                <td class="px-6 py-4 text-center">
                                    <TicketStatusBadge :status="ticket.status" />
                                </td>

                                <td class="px-6 py-4 text-gray-600 font-medium whitespace-nowrap">
                                    {{ formatDate(ticket.updated_at) }}
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <Link 
                                        :href="`/katim/tickets/${ticket.id}`" 
                                        class="inline-flex items-center gap-1.5 bg-slate-900 text-white px-3 py-1.5 rounded-xl text-[11px] font-bold hover:bg-blue-600 active:scale-95 transition-all shadow-sm"
                                    >
                                        <span>Buka</span>
                                        <ChevronRight class="w-3.5 h-3.5" />
                                    </Link>
                                </td>
                            </tr>

                            <tr v-if="filteredTickets.length === 0">
                                <td colspan="7" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center space-y-2.5 max-w-sm mx-auto">
                                        <div class="p-3 bg-gray-50 rounded-2xl text-gray-300">
                                            <Inbox class="w-6 h-6" />
                                        </div>
                                        <div>
                                            <p class="text-gray-800 text-xs font-bold">Arsip Histori Kosong</p>
                                            <p class="text-gray-400 text-[11px] mt-0.5">Tidak ada riwayat tiket selesai yang sesuai kriteria penelusuran Anda.</p>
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