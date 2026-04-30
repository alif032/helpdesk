<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { Eye, Search, Filter } from 'lucide-vue-next';

const props = defineProps<{
    tickets: any[];
    stats: any;
}>();

const breadcrumbs = [
    { title: 'Dashboard', href: '/helpdesk/dashboard' },
    { title: 'Riwayat Tiket', href: '/helpdesk/tickets' },
];

const getStatusBadge = (status: string) => {
    const classes = {
        'Baru': 'bg-blue-50 text-blue-700 border-blue-200',
        'Proses': 'bg-amber-50 text-amber-700 border-amber-200',
        'Pending': 'bg-rose-50 text-rose-700 border-rose-200',
        'Selesai': 'bg-emerald-50 text-emerald-700 border-emerald-200',
    };
    return classes[status] || 'bg-gray-50 text-gray-600 border-gray-200';
};
</script>

<template>
    <Head title="Riwayat Tiket" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 space-y-6">
            <div class="flex justify-between items-end">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Riwayat Laporan</h1>
                    <p class="text-slate-500 text-sm">Daftar seluruh aduan yang telah Anda masukkan ke sistem.</p>
                </div>
                <Link href="/helpdesk/tickets/create" class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl font-bold text-sm shadow-sm hover:bg-indigo-700 transition-all">
                    + Input Laporan Baru
                </Link>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                    <div class="relative w-72">
                        <Search class="absolute left-3 top-2.5 text-slate-400" :size="16" />
                        <input type="text" placeholder="Cari nomor tiket atau judul..." class="pl-10 pr-4 py-2 w-full border-slate-200 rounded-lg text-xs focus:ring-indigo-500">
                    </div>
                    <button class="flex items-center gap-2 text-xs font-bold text-slate-600 border border-slate-200 px-4 py-2 rounded-lg bg-white italic">
                        <Filter :size="14" /> Filter Status
                    </button>
                </div>

                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 text-[10px] font-black uppercase text-slate-500 tracking-widest">
                        <tr>
                            <th class="px-6 py-4">Nomor Tiket</th>
                            <th class="px-6 py-4">Informasi Aduan</th>
                            <th class="px-6 py-4">OPD Pelapor</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="ticket in tickets" :key="ticket.id" class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 font-mono text-xs font-bold text-indigo-600">#{{ ticket.no_tiket }}</td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-bold text-slate-800">{{ ticket.title }}</p>
                                <p class="text-[10px] text-slate-400 italic">Sumber: {{ ticket.source }}</p>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600 font-medium">{{ ticket.opd?.name }}</td>
                            <td class="px-6 py-4 text-center">
                                <span :class="getStatusBadge(ticket.status)" class="px-3 py-1 rounded-full text-[10px] font-bold uppercase border">
                                    {{ ticket.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <Link :href="`/helpdesk/tickets/${ticket.id}`" class="inline-flex p-2 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-all">
                                    <Eye :size="18" />
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>