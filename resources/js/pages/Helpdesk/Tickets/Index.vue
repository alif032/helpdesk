<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    tickets: Array,
    stats: Object,
});

const getStatusColor = (status) => {
    const colors = {
        'Menunggu': 'bg-slate-100 text-slate-700 border-slate-200',
        'Proses': 'bg-blue-50 text-blue-700 border-blue-100',
        'Selesai': 'bg-emerald-50 text-emerald-700 border-emerald-100',
    };
    return colors[status] || 'bg-gray-50 text-gray-600';
};
</script>

<template>
    <Head title="Daftar Laporan" />
    <AppLayout>
        <div class="p-6 space-y-6">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-slate-800">Riwayat Input Laporan</h1>
                <Link :href="route('helpdesk.tickets.create')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-all">
                    + Input Laporan Baru
                </Link>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="p-4 text-xs font-bold text-slate-500 uppercase">No Tiket</th>
                            <th class="p-4 text-xs font-bold text-slate-500 uppercase">Pelapor (OPD)</th>
                            <th class="p-4 text-xs font-bold text-slate-500 uppercase">Judul</th>
                            <th class="p-4 text-xs font-bold text-slate-500 uppercase">Sumber</th>
                            <th class="p-4 text-xs font-bold text-slate-500 uppercase">Status</th>
                            <th class="p-4 text-xs font-bold text-slate-500 uppercase text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="ticket in tickets" :key="ticket.id" class="hover:bg-slate-50/50 transition-colors">
                            <td class="p-4 text-sm font-medium text-slate-900">#{{ ticket.no_tiket }}</td>
                            <td class="p-4 text-sm text-slate-600">{{ ticket.opd?.name }}</td>
                            <td class="p-4 text-sm text-slate-600 truncate max-w-[200px]">{{ ticket.title }}</td>
                            <td class="p-4 text-sm font-semibold text-indigo-600">{{ ticket.source }}</td>
                            <td class="p-4">
                                <span :class="getStatusColor(ticket.status)" class="px-2.5 py-1 rounded-md text-[11px] font-bold border uppercase">
                                    {{ ticket.status }}
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                <Link :href="route('helpdesk.tickets.show', ticket.id)" class="text-indigo-600 hover:underline text-sm font-bold">
                                    Detail
                                </Link>
                            </td>
                        </tr>
                        <tr v-if="tickets.length === 0">
                            <td colspan="6" class="p-8 text-center text-slate-400 italic text-sm">Belum ada laporan yang diinput.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>