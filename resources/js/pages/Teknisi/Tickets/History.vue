<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import { Building, User, Calendar, Inbox, ChevronRight } from 'lucide-vue-next'
import TicketStatusBadge from '@/components/Tickets/TicketStatusBadge.vue'
import type { BreadcrumbItem } from '@/types'

defineProps<{
    history_tickets: any[];
}>()

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/teknisi/dashboard' },
    { title: 'Histori Tiket', href: '/teknisi/tickets/history' },
]

const getPriorityTheme = (priority: string) => {
    const p = priority?.toLowerCase();
    if (p === 'high') return 'bg-rose-50 text-rose-700 border-rose-100 font-bold';
    if (p === 'medium') return 'bg-amber-50 text-amber-700 border-amber-100 font-bold';
    return 'bg-blue-50 text-blue-700 border-blue-100 font-bold';
}
</script>

<template>
    <Head title="Histori Pekerjaan" />
    <AppLayout :breadcrumbs="[]">
        <div class="p-6 space-y-6 bg-gray-50/50 min-h-screen">
            <div class="border-b border-gray-100 pb-4">
                <h1 class="text-xl font-bold text-gray-900 tracking-tight">Histori Pekerjaan Saya</h1>
                <p class="text-gray-500 text-xs mt-0.5">Daftar semua laporan aduan yang telah sukses Anda selesaikan dan tutup.</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-4 bg-emerald-900 text-white flex justify-between items-center">
                    <div class="flex items-center gap-2">
                        <Calendar class="w-4 h-4 text-emerald-400" />
                        <h3 class="text-xs font-bold uppercase tracking-wider">Arsip Tiket Selesai</h3>
                    </div>
                    <span class="bg-emerald-500/20 text-emerald-300 text-[11px] px-2.5 py-0.5 rounded-lg border border-emerald-400/30 font-bold">
                        {{ history_tickets?.length || 0 }} Selesai
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50/70 text-[10px] uppercase tracking-widest font-bold text-gray-400 border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-3.5">Detail Laporan / Instansi</th>
                                <th class="px-6 py-3.5 w-32 text-center">Prioritas</th>
                                <th class="px-6 py-3.5 w-36 text-center">Status</th>
                                <th class="px-6 py-3.5 w-44">Waktu Selesai</th>
                                <th class="px-6 py-3.5 text-right w-32">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-xs">
                            <tr v-for="ticket in history_tickets" :key="ticket.id" class="hover:bg-emerald-50/10 transition-colors group">
                                <td class="px-6 py-3.5">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="font-mono text-[10px] font-bold text-emerald-600 bg-emerald-50/60 px-1.5 py-0.5 rounded border border-emerald-100/40">#{{ ticket.no_tiket }}</span>
                                        <span class="text-gray-800 font-bold line-clamp-1 group-hover:text-emerald-600">{{ ticket.title }}</span>
                                    </div>
                                    <div class="flex flex-col gap-y-0.5 text-[10px] text-gray-400 font-medium">
                                        <div class="flex items-center gap-1 text-gray-600">
                                            <Building class="w-3 h-3 text-gray-400" />
                                            <span class="truncate">{{ ticket.opd?.name || 'Instansi Umum' }}</span>
                                        </div>
                                        <div class="flex items-center gap-3 mt-0.5">
                                            <span class="bg-slate-100 text-slate-600 px-1 rounded font-bold text-[9px] uppercase">{{ ticket.subcategory?.name || 'Umum' }}</span>
                                            <span class="flex items-center gap-0.5 text-gray-400"><User class="w-2.5 h-2.5" /> {{ ticket.user?.name || '-' }}</span>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-3.5 text-center">
                                    <span :class="getPriorityTheme(ticket.priority)" class="px-2 py-0.5 rounded-md text-[9px] uppercase border">{{ ticket.priority }}</span>
                                </td>

                                <td class="px-6 py-3.5 text-center">
                                    <TicketStatusBadge :status="ticket.status" />
                                </td>

                                <td class="px-6 py-3.5 text-gray-500 font-medium whitespace-nowrap">
                                    <div class="flex items-center gap-1.5 text-slate-600">
                                        <Calendar class="w-3.5 h-3.5 text-slate-400" />
                                        <span>{{ ticket.updated_at_formatted || ticket.updated_at }}</span>
                                    </div>
                                </td>

                                <td class="px-6 py-3.5 text-right">
                                    <Link :href="`/teknisi/tickets/${ticket.id}`" class="inline-flex items-center justify-center bg-slate-900 text-white px-3 py-1.5 rounded-xl text-[10px] font-bold hover:bg-emerald-600 transition-all gap-1">
                                        <span>Detail</span>
                                        <ChevronRight class="w-3 h-3" />
                                    </Link>
                                </td>
                            </tr>

                            <tr v-if="!history_tickets || history_tickets.length === 0">
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center space-y-2 text-gray-400">
                                        <Inbox class="w-5 h-5 text-gray-300" />
                                        <p class="text-xs font-bold text-gray-800">Belum Ada Riwayat Pekerjaan</p>
                                        <p class="text-[11px] text-gray-400 mt-0.5">Tiket yang Anda selesaikan akan diarsipkan di halaman ini.</p>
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