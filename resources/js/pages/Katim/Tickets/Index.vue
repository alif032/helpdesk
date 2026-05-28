<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'
import { Head, Link, router } from '@inertiajs/vue3'
import { ref, watch } from 'vue'
import { Search, Eye, Filter, SlidersHorizontal, Building, Inbox } from 'lucide-vue-next'
import TicketStatusBadge from '@/components/Tickets/TicketStatusBadge.vue'

interface Ticket {
    id: number;
    no_tiket: string;
    title: string;
    status: string;
    priority: string;
    source: string;
    user?: { name: string };
    opd?: { name: string; code: string };
    subcategory?: { name: string };
}

const props = defineProps<{
    tickets: Ticket[];
    filters?: {
        search?: string;
        status?: string;
        source?: string;
    };
}>()

// Inisialisasi state filter dari data server/prop agar sync saat reload
const search = ref(props.filters?.search || '')
const statusFilter = ref(props.filters?.status || '')
const sourceFilter = ref(props.filters?.source || '')

// Fungsi pemicu filter terpusat
const applyFilters = () => {
    router.get('/katim/tickets', {
        search: search.value,
        status: statusFilter.value,
        source: sourceFilter.value
    }, {
        preserveState: true,
        preserveScroll: true,
        replace: true
    })
}

// Watcher responsif: jika dropdown diganti langsung kirim request otomatis
watch([statusFilter, sourceFilter], () => {
    applyFilters()
})
</script>

<template>
    <Head title="Tiket Masuk Tim" />
    
    <AppLayout :breadcrumbs="[]">
        <div class="p-6 space-y-6 bg-gray-50/50 min-h-screen">
            
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-gray-100 pb-5">
                <div>
                    <h1 class="text-xl font-bold text-gray-900 tracking-tight">Manajemen Tiket Tim</h1>
                    <p class="text-xs text-gray-500 mt-0.5">Daftar aduan gangguan dan permintaan layanan yang masuk ke dalam tim Anda.</p>
                </div>
                
                <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                    <div class="relative w-full sm:w-60">
                        <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                        <input 
                            v-model="search"
                            @keyup.enter="applyFilters"
                            type="text" 
                            placeholder="Cari nomor tiket... (Enter)" 
                            class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-xl text-xs bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-gray-700" 
                        />
                    </div>
                    
                    <div class="relative w-full sm:w-44">
                        <Filter class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                        <select 
                            v-model="statusFilter"
                            class="w-full pl-9 pr-8 py-2 border border-gray-200 rounded-xl text-xs bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-gray-700 appearance-none cursor-pointer"
                        >
                            <option value="">Semua Status</option>
                            <option value="Baru">Baru</option>
                            <option value="Proses">Dalam Pengerjaan</option>
                            <option value="Pending">Ditunda (Pending)</option>
                            <option value="Menunggu Konfirmasi">Menunggu Konfirmasi</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>

                    <div class="relative w-full sm:w-44">
                        <SlidersHorizontal class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                        <select 
                            v-model="sourceFilter"
                            class="w-full pl-9 pr-8 py-2 border border-gray-200 rounded-xl text-xs bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-gray-700 appearance-none cursor-pointer"
                        >
                            <option value="">Semua Sumber</option>
                            <option value="Client">Portal Client</option>
                            <option value="Helpdesk">Input Helpdesk</option>
                        </select>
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
                                <th class="px-6 py-4 text-center w-36">Status</th>
                                <th class="px-6 py-4 text-center w-32">Prioritas</th>
                                <th class="px-6 py-4 text-right w-24">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-xs">
                            <tr 
                                v-for="ticket in tickets" 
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
                                        class="inline-flex items-center gap-1.5 bg-slate-900 text-white px-3 py-1.5 rounded-xl text-[11px] font-bold hover:bg-blue-600 active:scale-95 transition-all shadow-sm"
                                    >
                                        <Eye class="w-3.5 h-3.5" /> 
                                        <span>Buka</span>
                                    </Link>
                                </td>
                            </tr>

                            <tr v-if="tickets.length === 0">
                                <td colspan="6" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center space-y-2.5 max-w-sm mx-auto">
                                        <div class="p-3 bg-gray-50 rounded-2xl text-gray-300">
                                            <Inbox class="w-6 h-6" />
                                        </div>
                                        <div>
                                            <p class="text-gray-800 text-xs font-bold">Tiket Tidak Ditemukan</p>
                                            <p class="text-gray-400 text-[11px] mt-0.5">Tidak ada tiket tim aktif yang ditemukan dengan kriteria ini.</p>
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