<script setup lang="ts">
import { ref, computed } from 'vue';
import { Ticket } from '../Index.vue';

// --- GROUP: PROPS & EMITS ---
// Mendefinisikan data yang diterima dari komponen induk (tickets & search)
// serta event yang dikirim balik ke induk untuk membuka modal.
const props = defineProps<{
    tickets: Ticket[];
    search: string;
}>();

defineEmits(['open-detail', 'open-sla']);

// --- GROUP: STATE PAGINATION ---
// Mengatur halaman saat ini dan jumlah data yang ditampilkan per halaman.
const currentPage = ref(1);
const itemsPerPage = 6; 

// --- GROUP: LOGIKA PENGURUTAN DATA ---
// Mengurutkan tiket: status 'selesai' selalu di bawah, 
// sisanya diurutkan berdasarkan waktu pembuatan terbaru.
const sortedTickets = computed(() => {
    const data = [...(props.tickets || [])];
    return data.sort((a, b) => {
        const statusA = (a?.status || '').toLowerCase();
        const statusB = (b?.status || '').toLowerCase();
        if (statusA === 'selesai' && statusB !== 'selesai') return 1;
        if (statusA !== 'selesai' && statusB === 'selesai') return -1;
        return new Date(b.created_at || 0).getTime() - new Date(a.created_at || 0).getTime();
    });
});

// --- GROUP: LOGIKA PAGINASI DATA ---
// Membatasi tampilan maksimal 100 data lalu membaginya per halaman.
const paginatedTickets = computed(() => {
    const limited = sortedTickets.value.slice(0, 100);
    const start = (currentPage.value - 1) * itemsPerPage;
    return limited.slice(start, start + itemsPerPage);
});

// Menghitung total halaman berdasarkan jumlah tiket yang tersedia.
const totalPages = computed(() => Math.ceil(Math.min(sortedTickets.value.length, 100) / itemsPerPage));

// --- GROUP: FUNGSI STYLING DINAMIS ---
// Menentukan warna badge berdasarkan status tiket.
const getStatusClass = (status: string | undefined) => {
    const s = status?.toLowerCase() || '';
    if (s === 'baru') return 'bg-blue-600';
    if (s === 'proses' || s === 'diproses') return 'bg-green-500';
    if (s === 'selesai') return 'bg-amber-400';
    if (s === 'pending') return 'bg-orange-600';
    if (s === 'overdue') return 'bg-red-600';
    return 'bg-gray-400';
};

// Menentukan warna badge berdasarkan prioritas SLA tiket.
const getSlaClass = (priority: string | undefined) => {
    const p = priority?.toLowerCase() || '';
    if (p === 'high' || p === 'urgent') return 'bg-red-600';
    if (p === 'medium') return 'bg-green-500';
    if (p === 'low') return 'bg-orange-400';
    return 'bg-gray-300';
};
</script>

<template>
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden w-full">
        
        <table class="w-full text-left border-collapse table-fixed">
            <!-- HEADER TABLE DAN NAMA JUDUL KOLOM -->
            <thead class="bg-slate-100/80 border-b border-slate-200">
                <tr>
                    <th class="w-[100px] p-3 md:p-4 text-xs md:text-sm font-bold text-slate-700">No Tiket</th>
                    <th class="w-[120px] p-3 md:p-4 text-xs md:text-sm font-bold text-slate-700">Sumber</th>
                    <th class="w-auto p-3 md:p-4 text-xs md:text-sm font-bold text-slate-700">OPD</th>
                    <th class="w-auto p-3 md:p-4 text-xs md:text-sm font-bold text-slate-700">Bidang</th>
                    <th class="w-[140px] p-3 md:p-4 text-xs md:text-sm font-bold text-slate-700 text-center">Status</th>
                    <th class="w-[120px] p-3 md:p-4 text-xs md:text-sm font-bold text-slate-700 text-center">Prioritas</th>
                    <th class="w-[100px] p-3 md:p-4 text-xs md:text-sm font-bold text-slate-700 text-center">Aksi</th>
                </tr>
            </thead>

            <!-- ISI TABEL DAN DATA TABEL -->
            <tbody class="divide-y divide-slate-100">
                <tr v-for="ticket in paginatedTickets" :key="ticket.id" class="hover:bg-slate-50 transition-colors">
                    <td class="p-3 md:p-4 text-xs md:text-sm font-medium text-slate-900 truncate">{{ ticket.no_tiket }}</td>
                    <td class="p-3 md:p-4 text-xs md:text-sm text-slate-600 truncate">{{ ticket.source || '_' }}</td>
                    <td class="p-3 md:p-4 text-xs md:text-sm text-slate-600 truncate">{{ ticket.user?.opd?.name || '_' }}</td>
                    <td class="p-3 md:p-4 text-xs md:text-sm text-sky-600 font-medium underline truncate">
                        {{ ticket.category?.name || ticket.subcategory?.name || '_' }}
                    </td>
                    
                    <!--  MENGAMBIL DAN MENAMPILKAN STATUS TICKET -->
                    <td class="p-3 md:p-4 text-center">
                        <span :class="getStatusClass(ticket.status)" 
                              class="px-2 py-1 rounded-md text-[10px] md:text-xs font-bold text-white shadow-sm uppercase whitespace-normal break-words inline-block max-w-[120px]">
                            {{ ticket.status || '_' }}
                        </span>
                    </td>

                    <!--  PRIORITA STATUS KETIKA BELUM DI SENTUH KATIM -->
                    <td class="p-3 md:p-4 text-center">
                        <span v-if="ticket.status?.toLowerCase() === 'baru'" 
                            class="px-2 py-1 rounded-md text-[9px] md:text-[10px] font-bold bg-amber-100 text-amber-800 shadow-sm uppercase animate-pulse inline-block whitespace-normal break-words max-w-[100px]">
                            Menunggu Validasi Katim
                        </span>
                        <span v-else :class="getSlaClass(ticket.priority)" 
                              class="px-2 py-1 rounded-md text-[10px] md:text-xs font-bold text-white shadow-sm uppercase inline-block whitespace-normal break-words max-w-[100px]">
                            {{ ticket.priority }}
                        </span>
                    </td>

                    <!-- AKSI BUTTON ACTION MENAMPILKAN DETAIL TICKET -->
                    <td class="p-3 md:p-4 text-center">
                        <div class="flex items-center justify-center gap-1 md:gap-3">
                            <button @click="$emit('open-detail', ticket)" class="text-sky-500 hover:text-sky-700 font-bold text-xs md:text-sm">Detail</button>
                            <button @click="$emit('open-sla', ticket)" class="p-1 text-slate-400 hover:text-slate-700 transition-colors">
                                <svg class="w-4 h-4 md:w-5 md:h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 10a2 2 0 100 4 2 2 0 000-4zm-6 0a2 2 0 100 4 2 2 0 000-4zm12 0a2 2 0 100 4 2 2 0 000-4z" /></svg>
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- PENGATURAN PAGNATIONN UNTUK PAGE HALAMAN  -->
        <div class="p-4 border-t border-slate-200 flex items-center justify-between text-xs md:text-sm">
            <span class="text-slate-500 font-bold">Halaman {{ currentPage }} / {{ totalPages }}</span>
            <div class="flex gap-2">
                <button :disabled="currentPage === 1" @click="currentPage--" class="px-3 py-1 bg-slate-100 rounded font-bold disabled:opacity-50">Prev</button>
                <button :disabled="currentPage >= totalPages" @click="currentPage++" class="px-3 py-1 bg-slate-100 rounded font-bold disabled:opacity-50">Next</button>
            </div>
        </div>
    </div>
</template>