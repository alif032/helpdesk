<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref, watch, computed } from 'vue';
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';

// 1. Antarmuka (Interface) untuk Tipe Data Ticket
export interface Ticket {
    id: number;
    no_tiket: string;
    source?: string;
    priority?: string;
    status?: string;
    description?: string;
    proof_path?: string;
    attachment?: string;
    repair_note?: string;
    deadline?: string;
    is_overdue?: boolean;
    created_at?: string;
    user?: {
        name: string;
        opd?: {
            id: number;
            name: string;
            team: string;
        };
        [key: string]: any;
    };
    category?: {
        name: string;
    };
    histories?: Array<{
        id: number;
        status: string;
        note: string;
        created_at: string;
        attachment?: string;
        user?: { name: string };
    }>;
    [key: string]: any;
}

// 2. Menerima data dari Controller Laravel
const props = defineProps<{
    tickets: any;
    stats?: any;
    filters?: any;
    opds?: Array<{ id: number; name: string }>;
    slas?: Array<{ id: number; name: string }>;
    statuses?: string[];
}>();

// 3. Wadah Data Filter
const search = ref('');
const status = ref('');
const priority = ref('');
const opd = ref('');

// 4. Data Tiket List
const ticketsList = computed(() => {
    return Array.isArray(props.tickets) ? props.tickets : props.tickets?.data || [];
});

// 5. Fungsi Filter
const applyFilter = () => {
    const routeFunc = (window as any).route;

    if (routeFunc) {
        router.get(routeFunc('admin.monitoring-ticket'), {
            search: search.value,
            status: status.value,
            priority: priority.value,
            opd_id: opd.value,
        }, {
            preserveState: true,
            replace: true,
            preserveScroll: true
        });
    } else {
        router.get('/admin/monitoring-ticket', {
            search: search.value,
            status: status.value,
            priority: priority.value,
            opd_id: opd.value,
        });
    }
};

// Debounce untuk Pencarian Otomatis
watch(search, () => {
    const timeout = setTimeout(() => {
        applyFilter();
    }, 500);
    return () => clearTimeout(timeout);
});

// 6. Fungsi Warna Status
const getStatusClass = (status: string | undefined) => {
    const s = status?.toLowerCase() || '';
    if (s === 'baru') return 'bg-blue-600';
    if (s === 'proses' || s === 'diproses') return 'bg-green-500';
    if (s === 'selesai') return 'bg-amber-400';
    if (s === 'pending') return 'bg-orange-600';
    if (s === 'overdue') return 'bg-red-600';
    return 'bg-gray-400';
};

// 7. Fungsi Warna Prioritas/SLA
const getSlaClass = (priority: string | undefined) => {
    const p = priority?.toLowerCase() || '';
    if (p === 'high' || p === 'urgent') return 'bg-red-600';
    if (p === 'medium') return 'bg-green-500';
    if (p === 'low') return 'bg-orange-400';
    return 'bg-gray-300';
};

// 8. Fungsi untuk Lampiran (Dibuat method agar template aman dari error string concatenation)
const getAttachmentUrl = (filename: string | undefined) => {
    if (!filename) return '#';
    return '/storage/' + filename;
};

// 9. Modal Logika
const isModalOpen = ref(false);
const selectedTicket = ref<Ticket | null>(null);

const openDetail = (ticket: Ticket) => {
    selectedTicket.value = ticket;
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
    selectedTicket.value = null;
};
</script>

<template>
    <Head title="Monitoring Tiket" />
    <AppLayout>
        <div class="p-6">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 mb-6">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <h1 class="text-2xl font-bold text-slate-800">Tiket</h1>

                    <div class="flex flex-wrap gap-2">
                        <select v-model="status" @change="applyFilter" class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs hover:bg-slate-50 transition outline-none focus:ring-2 focus:ring-sky-500 w-36">
                            <option value="">Status</option>
                            <option v-for="s in statuses" :key="s" :value="s">{{ s }}</option>
                        </select>

                        <select v-model="priority" @change="applyFilter" class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs hover:bg-slate-50 transition outline-none focus:ring-2 focus:ring-sky-500 w-36">
                            <option value="">Priority</option>
                            <option v-for="item in slas" :key="item.id" :value="item.name">{{ item.name }}</option>
                        </select>

                        <select v-model="opd" @change="applyFilter" class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs hover:bg-slate-50 transition outline-none focus:ring-2 focus:ring-sky-500 w-40">
                            <option value="">OPD</option>
                            <option v-for="item in opds" :key="item.id" :value="item.id">{{ item.name }}</option>
                        </select>
                        
                        <div class="relative w-full md:w-64">
                            <input 
                                v-model="search" 
                                type="text" 
                                placeholder="Cari Tiket..." 
                                class="w-full border border-slate-200 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-sky-500 outline-none"
                            >
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-100/80 border-b border-slate-200">
                        <tr>
                            <th class="p-4 text-sm font-bold text-slate-700">No Tiket</th>
                            <th class="p-4 text-sm font-bold text-slate-700">Sumber</th>
                            <th class="p-4 text-sm font-bold text-slate-700">OPD</th>
                            <th class="p-4 text-sm font-bold text-slate-700">Bidang</th>
                            <th class="p-4 text-sm font-bold text-slate-700 text-center">Status</th>
                            <th class="p-4 text-sm font-bold text-slate-700 text-center">Prioritas</th>
                            <th class="p-4 text-sm font-bold text-slate-700 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr 
                            v-for="ticket in ticketsList" 
                            :key="ticket.id" 
                            class="hover:bg-slate-50 transition-colors"
                        >
                            <td class="p-4 text-sm font-medium text-slate-900">{{ ticket.no_tiket }}</td>
                            <td class="p-4 text-sm text-slate-600">{{ ticket.source || '_' }}</td>
                            <td class="p-4 text-sm text-slate-600">{{ ticket.user?.opd?.name || '_' }}</td>
                            <td class="p-4 text-sky-600 font-medium underline underline-offset-4 decoration-sky-500">
                                {{ ticket.category?.name || ticket.subcategory?.name || '_' }}
                            </td>
                            <td class="p-4 text-center">
                                <span 
                                    :class="getStatusClass(ticket.status)" 
                                    class="px-3 py-1 rounded-md text-xs font-bold text-white shadow-sm uppercase"
                                >
                                    {{ ticket.status || '_' }}
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                <span 
                                    :class="getSlaClass(ticket.priority)" 
                                    class="px-3 py-1 rounded-md text-xs font-bold text-white shadow-sm uppercase min-w-[70px] inline-block"
                                >
                                    {{ ticket.priority || '_' }}
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                <button @click="openDetail(ticket)" class="text-sky-500 hover:text-sky-700 font-bold text-sm">
                                    Detail
                                </button>
                            </td>
                        </tr>
                        <tr v-if="ticketsList.length === 0">
                            <td colspan="8" class="p-10 text-center text-slate-400 italic font-medium">
                                {{ search ? `Data "${search}" tidak ditemukan.` : 'Belum ada data tiket untuk ditampilkan.' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-6 flex justify-end items-center gap-4 text-sm font-bold">
                <div class="flex gap-2">
                    <span class="text-slate-900 cursor-pointer">«</span>
                    <span class="text-slate-900 cursor-pointer">1</span>
                    <span class="text-slate-400">|</span>
                    <span class="text-slate-400 cursor-pointer hover:text-slate-900">2</span>
                    <span class="text-slate-400">|</span>
                    <span class="text-slate-400 cursor-pointer hover:text-slate-900">3</span>
                    <span class="text-slate-900 cursor-pointer">»</span>
                </div>
            </div>
        </div>

        <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" @click="closeModal"></div>
            
            <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden animate-in zoom-in duration-200">
                <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-white">
                    <h2 class="text-lg font-bold text-slate-800 underline decoration-sky-500 decoration-2 underline-offset-4">
                        Detail Tiket - {{ selectedTicket?.no_tiket }}
                    </h2>
                    <span :class="getStatusClass(selectedTicket?.status)" class="px-4 py-1.5 rounded-lg text-[10px] font-black text-white uppercase shadow-sm">
                        {{ selectedTicket?.status || 'Baru' }}
                    </span>
                </div>

                <div class="p-6 space-y-6 overflow-y-auto max-h-[70vh]">
                    <section>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Informasi Tiket</p>
                        <div class="grid grid-cols-1 gap-y-2 text-xs">
                            <div class="flex"><span class="w-28 text-slate-500 font-medium">No. Tiket</span><span class="text-slate-800 font-bold">: {{ selectedTicket?.no_tiket }}</span></div>
                            <div class="flex"><span class="w-28 text-slate-500 font-medium">Sumber Aduan</span><span class="text-slate-800 font-bold">: {{ selectedTicket?.source || 'WhatsApp' }}</span></div>
                            <div class="flex">
                            <span class="w-28 text-slate-500 font-medium">OPD</span>
                            <span class="text-slate-800 font-bold">
                                : {{ (selectedTicket && selectedTicket.user && selectedTicket.user.opd) ? selectedTicket.user.opd.name : '-' }}
                            </span>
                        </div>
                            <div class="flex"><span class="w-28 text-slate-500 font-medium">Tanggal</span><span class="text-slate-800 font-bold">: {{ selectedTicket?.created_at ? new Date(selectedTicket.created_at).toLocaleDateString('id-ID') : '-' }}</span></div>
                        </div>
                    </section>

                    <section>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Kategori</p>
                        <div class="grid grid-cols-1 gap-y-2 text-xs border-t border-slate-100 pt-3">
                            <div class="flex">
                                <span class="w-28 text-slate-500 font-medium">Sub-kategori</span>
                                <span class="text-slate-800 font-bold">: {{ selectedTicket?.subcategory?.name || '-' }}</span>
                            </div>
                            <div class="flex">
                                <span class="w-28 text-slate-500 font-medium">Kategori</span>
                                <span class="text-slate-800 font-bold">: {{ selectedTicket?.subcategory?.team?.name || '-' }}</span>
                            </div>
                            <div class="flex"><span class="w-28 text-slate-500 font-medium">Prioritas</span><span class="text-slate-800 font-bold">: {{ selectedTicket?.priority || '-' }}</span></div>
                        </div>
                    </section>

                    <section>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Deskripsi</p>
                        <div class="bg-slate-50 p-4 rounded-xl text-xs text-slate-600 leading-relaxed border border-slate-100 italic">
                            "{{ selectedTicket?.description || 'Tidak ada deskripsi' }}"
                        </div>
                    </section>

                    <section>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Progress Ticket</p>
                        <div class="space-y-0 border-t border-slate-100 pt-4 relative">
                            
                            <div class="absolute left-1 top-4 bottom-0 w-0.5 bg-slate-200"></div>

                            <template v-if="selectedTicket">
                                <div v-for="log in selectedTicket.histories" :key="log.id" class="relative pl-8 pb-6 group">
                                    
                                    <div class="absolute left-0 top-1 w-2.5 h-2.5 bg-white rounded-full border-2 border-amber-400 z-10"></div>
                                    
                                    <div class="flex flex-col gap-1.5">
                                        <div class="flex justify-between items-center gap-2">
                                            <span class="text-[9px] font-black bg-yellow-100 text-yellow-900 px-2 py-0.5 rounded uppercase tracking-wider">
                                                [ {{ log.user ? log.user.name : 'Sistem' }} ]
                                            </span>
                                            
                                            <span class="text-[9px] text-slate-400 font-bold flex items-center gap-1 flex-shrink-0">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                {{ log.created_at ? log.created_at : '-' }}
                                            </span>
                                        </div>

                                        <p class="text-[11px] text-slate-800 font-extrabold leading-tight">
                                            {{ log.status }}
                                        </p>
                                        
                                        <p class="text-[10px] text-slate-600 font-medium leading-relaxed">
                                            {{ log.note }}
                                        </p>

                                        <div v-if="log.attachment" class="flex justify-between items-center bg-slate-50 p-2.5 rounded-lg border border-slate-100 mt-1 shadow-inner">
                                            <div class="flex items-center gap-2 overflow-hidden pr-2">
                                                <svg class="w-3.5 h-3.5 text-sky-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.414 6.586a6 6 0 108.486 8.486L20.5 13"></path>
                                                </svg>
                                                <span class="text-[10px] font-bold text-slate-700 truncate">
                                                    {{ log.attachment }}
                                                </span>
                                            </div>
                                            
                                            <div class="flex gap-2.5 text-[9px] font-black flex-shrink-0">
                                                <a :href="'/storage/' + log.attachment" target="_blank" class="text-sky-600 hover:text-sky-800 underline decoration-sky-300">
                                                    [ Preview ]
                                                </a>
                                                <a :href="'/storage/' + log.attachment" download class="text-emerald-600 hover:text-emerald-800 underline decoration-emerald-300">
                                                    [ Download ]
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div v-if="selectedTicket.histories && selectedTicket.histories.length === 0" class="text-center py-6 text-[10px] text-slate-400 italic bg-slate-50 rounded-xl border border-slate-100">
                                    Belum ada jejak aktivitas untuk tiket ini.
                                </div>
                            </template>
                        </div>
                    </section>
                </div>

                <div class="p-5 bg-slate-50 border-t border-slate-100 text-center">
                    <button @click="closeModal" class="w-full py-3 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-50 transition-all shadow-sm active:scale-[0.98]">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>