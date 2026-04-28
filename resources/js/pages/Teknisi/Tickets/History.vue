<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import { CheckCircle, Calendar } from 'lucide-vue-next'

const props = defineProps<{
    history_tickets: any[];
}>()
</script>

<template>
    <Head title="Histori Pekerjaan" />
    <AppLayout>
        <div class="p-6 space-y-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Histori Pekerjaan Saya</h1>
                <p class="text-sm text-gray-500">Daftar laporan yang telah berhasil Anda selesaikan.</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 border-b border-slate-100 font-black text-slate-400 uppercase text-[10px]">
                            <tr>
                                <th class="px-6 py-4 tracking-tighter">Tiket Selesai</th>
                                <th class="px-6 py-4">Waktu Selesai</th>
                                <th class="px-6 py-4 text-right">Detail</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <tr v-for="ticket in history_tickets" :key="ticket.id" class="group hover:bg-emerald-50/30 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-800">{{ ticket.title }}</div>
                                    <div class="text-[11px] text-slate-400 font-mono">#{{ ticket.no_tiket }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2 text-slate-500">
                                        <Calendar class="w-3.5 h-3.5" />
                                        <span class="text-xs">{{ ticket.updated_at_formatted || ticket.updated_at }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <Link :href="`/teknisi/tickets/${ticket.id}`" class="text-[10px] font-bold text-slate-400 group-hover:text-emerald-600 underline uppercase">
                                        Lihat Laporan
                                    </Link>
                                </td>
                            </tr>
                            <tr v-if="history_tickets?.length === 0">
                                <td colspan="3" class="px-6 py-10 text-center text-gray-400 italic">Anda belum memiliki riwayat pekerjaan selesai.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>