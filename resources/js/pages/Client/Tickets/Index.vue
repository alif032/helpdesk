<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'
import { Link, Head, router, usePage } from '@inertiajs/vue3'
import TicketStatusBadge from '@/components/Tickets/TicketStatusBadge.vue'
import { Plus, Clock, AlertCircle, Eye, Layers, Calendar, Search, Filter, CheckCircle2, X } from 'lucide-vue-next'
import { ref, watch, computed } from 'vue'

const props = defineProps<{ 
    tickets: {
        data: any[];
        links: any[];
        current_page: number;
        last_page: number;
        total: number;
    }
    filters: {
        search?: string;
        status?: string;
    }
}>()

// Logika Flash Alert Reaktif dari HandleInertiaRequests
const page = usePage()
const flashSuccess = computed(() => (page.props.flash as any)?.success)
const showSuccessAlert = ref(false)

watch(flashSuccess, (newValue) => {
    if (newValue) {
        showSuccessAlert.value = true
    }
}, { immediate: true })

// State untuk Fitur Pencarian & Filter Status
const searchQuery = ref(props.filters?.search || '')
const statusFilter = ref(props.filters?.status || '')

const applyFilter = () => {
    router.get('/client/tickets', {
        search: searchQuery.value,
        status: statusFilter.value
    }, {
        preserveState: true,
        preserveScroll: true,
        replace: true
    })
}

// Jalankan filter otomatis saat opsi status dropdown berubah
watch(statusFilter, () => {
    applyFilter()
})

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

            <transition
                enter-active-class="transform ease-out duration-300 transition"
                enter-from-class="translate-y-2 opacity-0"
                enter-to-class="translate-y-0 opacity-100"
                leave-active-class="transition ease-in duration-100"
                leave-from-class="opacity-100"
                leave-to-class="opacity-0"
            >
                <div v-if="showSuccessAlert && flashSuccess" class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 shadow-sm flex items-start gap-3">
                    <CheckCircle2 class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" />
                    <div class="flex-1">
                        <h3 class="text-sm font-bold text-emerald-900">Berhasil!</h3>
                        <p class="text-xs text-emerald-700 mt-0.5">{{ flashSuccess }}</p>
                    </div>
                    <button @click="showSuccessAlert = false" class="text-emerald-400 hover:text-emerald-600 transition-colors p-0.5 rounded-lg hover:bg-emerald-100">
                        <X class="w-4 h-4" />
                    </button>
                </div>
            </transition>

            <div class="bg-white p-4 rounded-2xl border border-slate-200/60 shadow-sm grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="relative md:col-span-2">
                    <Search class="w-4 h-4 absolute left-3 top-3.5 text-slate-400" />
                    <input 
                        type="text" 
                        v-model="searchQuery" 
                        @keyup.enter="applyFilter"
                        placeholder="Cari berdasarkan nomor tiket atau judul aduan... (Tekan Enter)" 
                        class="w-full pl-9 pr-4 py-2.5 text-xs border border-slate-200 rounded-xl outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition-all text-slate-700 bg-slate-50/50 focus:bg-white"
                    />
                </div>
                <div class="relative">
                    <Filter class="w-4 h-4 absolute left-3 top-3.5 text-slate-400 pointer-events-none" />
                    <select 
                        v-model="statusFilter" 
                        class="w-full pl-9 pr-4 py-2.5 text-xs border border-slate-200 rounded-xl outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition-all text-slate-700 bg-slate-50/50 cursor-pointer appearance-none"
                    >
                        <option value="">Semua Status</option>
                        <option value="baru">Baru</option>
                        <option value="pending">Menunggu (Pending)</option>
                        <option value="proses">Diproses</option>
                        <option value="Menunggu Konfirmasi">Menunggu Konfirmasi</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm overflow-hidden">
                
                <div class="p-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-2">
                    <Clock class="w-4 h-4 text-blue-500" />
                    <span class="text-xs font-black text-slate-700 uppercase tracking-widest">Daftar Berkas Aduan Anda</span>
                    <span class="ml-2 bg-slate-200/60 text-slate-700 font-bold text-[10px] px-2 py-0.5 rounded-full">{{ tickets.total }} Tiket</span>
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
                            <tr v-for="ticket in tickets.data" :key="ticket.id" class="hover:bg-blue-50/10 transition-colors group">
                                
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

                            <tr v-if="tickets.data.length === 0">
                                <td colspan="5" class="p-20 text-center">
                                    <div class="flex flex-col items-center max-w-sm mx-auto">
                                        <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mb-3">
                                            <AlertCircle class="w-6 h-6" />
                                        </div>
                                        <h3 class="text-slate-700 font-bold text-xs uppercase tracking-wider">Belum Ada Riwayat</h3>
                                        <p class="text-slate-400 text-xs mt-1">Tidak ada data laporan ditemukan atau Anda belum pernah membuat aduan kendala.</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-if="tickets.last_page > 1" class="px-6 py-4 border-t border-slate-100 bg-slate-50/30 flex items-center justify-between">
                    <div class="text-xs text-slate-500 font-medium">
                        Menampilkan halaman <span class="font-bold text-slate-700">{{ tickets.current_page }}</span> dari <span class="font-bold text-slate-700">{{ tickets.last_page }}</span> halaman (<span class="font-bold text-slate-700">{{ tickets.total }}</span> total tiket)
                    </div>
                    <div class="flex items-center gap-1">
                        <template v-for="(link, labelIndex) in tickets.links" :key="labelIndex">
                            <Link
                                v-if="link.url"
                                :href="link.url"
                                v-html="link.label"
                                class="px-3 py-1.5 text-xs font-bold rounded-lg transition-all border select-none cursor-pointer"
                                :class="{
                                    'bg-blue-600 text-white border-blue-600 shadow-sm shadow-blue-500/10': link.active,
                                    'bg-white text-slate-600 border-slate-200 hover:bg-slate-50/80': !link.active
                                }"
                                preserve-scroll
                                preserve-state
                            />
                            <span
                                v-else
                                v-html="link.label"
                                class="px-3 py-1.5 text-xs font-bold rounded-lg transition-all border select-none text-slate-300 border-slate-100 bg-slate-50/50 cursor-not-allowed"
                            />
                        </template>
                    </div>
                </div>
            </div>

            <p class="text-center text-[10px] text-slate-400 font-bold uppercase tracking-[0.2em]">Layanan Helpdesk</p>
        </div>
    </AppLayout>
</template>