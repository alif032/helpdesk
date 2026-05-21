<script setup lang="ts">
import { Ticket } from '../Index.vue';

//Mendefinisikan Props komponen
defineProps<{
    tickets: Ticket[];
    search: string;
}>();

//Mendaftarkan Open-detail ketika diklik kembali ke komponen induk
defineEmits(['open-detail']);

//Fungsi menentukan class warna latar belakang badge berdasarkan Status tiket
const getStatusClass = (status: string | undefined) => {
    const s = status?.toLowerCase() || '';
    if (s === 'baru') return 'bg-blue-600';
    if (s === 'proses' || s === 'diproses') return 'bg-green-500';
    if (s === 'selesai') return 'bg-amber-400';
    if (s === 'pending') return 'bg-orange-600';
    if (s === 'overdue') return 'bg-red-600';
    return 'bg-gray-400';
};

//Fungsiuntuk menentukan warna  badge prioritas (SLA) tiket
const getSlaClass = (priority: string | undefined) => {
    const p = priority?.toLowerCase() || '';
    if (p === 'high' || p === 'urgent') return 'bg-red-600';
    if (p === 'medium') return 'bg-green-500';
    if (p === 'low') return 'bg-orange-400';
    return 'bg-gray-300';
};
</script>

<template>
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-100/80 border-b border-slate-200">
                <!-- ISI JUDUL TABLE MONITORING -->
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
            <!-- TABLE BODY YANG MEMISAHKAN SETIAP BARIS DENGAN GARIS DIVIDE-Y -->
            <tbody class="divide-y divide-slate-100">
                <!-- Perulangan (v-for) untuk mencetak baris tabLE dinamis sebanyak data di dalam array 'tickets' -->
                <tr v-for="ticket in tickets" :key="ticket.id" class="hover:bg-slate-50 transition-colors">
                    <td class="p-4 text-sm font-medium text-slate-900">{{ ticket.no_tiket }}</td>
                    <td class="p-4 text-sm text-slate-600">{{ ticket.source || '_' }}</td>
                    <td class="p-4 text-sm text-slate-600">{{ ticket.user?.opd?.name || '_' }}</td>
                    <td class="p-4 text-sky-600 font-medium underline underline-offset-4 decoration-sky-500">
                        {{ ticket.category?.name || ticket.subcategory?.name || '_' }}
                    </td>
                    <!-- Kolom wadah penampil badge Status Tiket -->
                    <td class="p-4 text-center">
                        <span :class="getStatusClass(ticket.status)" class="px-3 py-1 rounded-md text-xs font-bold text-white shadow-sm uppercase">
                            {{ ticket.status || '_' }}
                        </span>
                    </td>
                    <td class="p-4 text-center">
                        <!-- Jika status tiket masih 'baru', cetak badge kuning Jika status tiket masih 'baru', cetak badge kuning berkedip (animate-pulse) bertuliskan "Menunggu Validasi Katim""Menunggu Validasi Katim" -->
                        <span v-if="ticket.status?.toLowerCase() === 'baru'" 
                            class="px-2 py-1 rounded-md text-[10px] font-bold bg-amber-100 text-amber-800 shadow-sm uppercase animate-pulse inline-block">
                            Menunggu Validasi Katim
                        </span>


                        <span v-else :class="getSlaClass(ticket.priority)" class="px-3 py-1 rounded-md text-xs font-bold text-white shadow-sm uppercase min-w-[70px] inline-block">
                            {{ ticket.priority }}
                        </span>
                    </td>
                    <!-- Kolom berisi tombol interaksi operasional data -->
                    <td class="p-4 text-center">
                        <button @click="$emit('open-detail', ticket)" class="text-sky-500 hover:text-sky-700 font-bold text-sm">Detail</button>
                    </td>
                </tr>
                <tr v-if="tickets.length === 0">
                    <td colspan="7" class="p-10 text-center text-slate-400 italic font-medium">
                        {{ search ? `Data "${search}" tidak ditemukan.` : 'Belum ada data tiket.' }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>