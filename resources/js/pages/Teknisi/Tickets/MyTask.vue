<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import type { BreadcrumbItem } from '@/types'
import { Building, Inbox, ChevronRight, AlertCircle, Clock } from 'lucide-vue-next'
import TicketStatusBadge from '@/components/Tickets/TicketStatusBadge.vue'

defineProps<{
    my_tasks: any[];
    waiting_tasks: any[];
}>()

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/teknisi/dashboard' },
    { title: 'Tugas Saya', href: '/teknisi/my-tasks' },
]

const getPriorityTheme = (priority: string) => {
    const p = priority?.toLowerCase();
    if (p === 'high') return 'bg-rose-50 text-rose-700 border-rose-100 font-bold';
    if (p === 'medium') return 'bg-amber-50 text-amber-700 border-amber-100 font-bold';
    return 'bg-blue-50 text-blue-700 border-blue-100 font-bold';
}
</script>

<template>
    <Head title="Tugas Saya" />
    <AppLayout :breadcrumbs="[]">
        <div class="p-6 space-y-6 bg-gray-50/50 min-h-screen">
            <div class="border-b border-gray-100 pb-4">
                <h1 class="text-xl font-bold text-gray-900 tracking-tight">Tugas Saya</h1>
                <p class="text-gray-500 text-xs mt-0.5">Kelola tiket aktif yang Anda tangani dan pantau konfirmasi penyelesaian dari klien.</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-4 bg-gray-50 border-b border-gray-100 flex justify-between items-center">
                    <div class="flex items-center gap-2 text-gray-800">
                        <AlertCircle class="w-4 h-4 text-blue-600" />
                        <h3 class="text-xs font-bold uppercase tracking-wider">Tugas Aktif Sedang Dikerjakan</h3>
                    </div>
                    <span class="bg-blue-50 text-blue-600 text-[11px] px-2.5 py-0.5 rounded-lg border border-blue-100 font-bold">
                        {{ my_tasks.length }} Pekerjaan
                    </span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50/40 text-[10px] uppercase font-bold text-gray-400 border-b">
                            <tr>
                                <th class="px-6 py-3.5">Detail Laporan / Instansi</th>
                                <th class="px-6 py-3.5 w-32 text-center">Prioritas</th>
                                <th class="px-6 py-3.5 w-36 text-center">Status</th>
                                <th class="px-6 py-3.5 text-right w-36">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-xs">
                            <tr v-for="task in my_tasks" :key="task.id" class="hover:bg-blue-50/10 transition-colors">
                                <td class="px-6 py-3.5">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="font-mono text-[10px] font-bold text-blue-600 bg-blue-50/60 px-1.5 py-0.5 rounded border border-blue-100">#{{ task.no_tiket }}</span>
                                        <span class="text-gray-800 font-bold">{{ task.title }}</span>
                                    </div>
                                    <div class="text-[10px] text-gray-400 flex items-center gap-1"><Building class="w-3 h-3" /> {{ task.opd?.name || 'Instansi Umum' }}</div>
                                </td>
                                <td class="px-6 py-3.5 text-center"><span :class="getPriorityTheme(task.priority)" class="px-2 py-0.5 rounded-md border text-[9px] uppercase">{{ task.priority }}</span></td>
                                <td class="px-6 py-3.5 text-center"><TicketStatusBadge :status="task.status" /></td>
                                <td class="px-6 py-3.5 text-right">
                                    <Link :href="`/teknisi/tickets/${task.id}`" class="inline-flex items-center justify-center bg-slate-900 text-white px-3 py-1.5 rounded-xl text-[10px] font-bold hover:bg-blue-600 gap-1">
                                        <span>Kerjakan</span><ChevronRight class="w-3 h-3" />
                                    </Link>
                                </td>
                            </tr>
                            <tr v-if="my_tasks.length === 0">
                                <td colspan="4" class="px-6 py-12 text-center text-gray-400"><Inbox class="w-5 h-5 mx-auto mb-1"/> Tidak Ada Pekerjaan Aktif</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-4 bg-amber-50/60 border-b border-amber-100 flex justify-between items-center">
                    <div class="flex items-center gap-2 text-amber-900">
                        <Clock class="w-4 h-4 text-amber-600" />
                        <h3 class="text-xs font-bold uppercase tracking-wider">Menunggu Konfirmasi Klien</h3>
                    </div>
                    <span class="bg-amber-100 text-amber-800 text-[11px] px-2.5 py-0.5 rounded-lg border border-amber-200 font-bold">
                        {{ waiting_tasks.length }} Tertunda
                    </span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <tbody class="divide-y divide-gray-50 text-xs">
                            <tr v-for="w_task in waiting_tasks" :key="w_task.id" class="hover:bg-amber-50/10 transition-colors">
                                <td class="px-6 py-3.5">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="font-mono text-[10px] font-bold text-amber-600 bg-amber-50 px-1.5 py-0.5 rounded border border-amber-100">#{{ w_task.no_tiket }}</span>
                                        <span class="text-gray-800 font-bold">{{ w_task.title }}</span>
                                    </div>
                                    <div class="text-[10px] text-gray-400 flex items-center gap-1"><Building class="w-3 h-3" /> {{ w_task.opd?.name || 'Instansi Umum' }}</div>
                                </td>
                                <td class="px-6 py-3.5 w-32 text-center"><span :class="getPriorityTheme(w_task.priority)" class="px-2 py-0.5 rounded-md border text-[9px] uppercase">{{ w_task.priority }}</span></td>
                                <td class="px-6 py-3.5 w-36 text-center"><TicketStatusBadge :status="w_task.status" /></td>
                                <td class="px-6 py-3.5 text-right w-36">
                                    <Link :href="`/teknisi/tickets/${w_task.id}`" class="inline-flex items-center justify-center bg-slate-900 text-white px-3 py-1.5 rounded-xl text-[10px] font-bold hover:bg-amber-600 gap-1">
                                        <span>Pantau</span><ChevronRight class="w-3 h-3" />
                                    </Link>
                                </td>
                            </tr>
                            <tr v-if="waiting_tasks.length === 0">
                                <td colspan="4" class="px-6 py-12 text-center text-gray-400">Semua pekerjaan beres & terverifikasi!</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>