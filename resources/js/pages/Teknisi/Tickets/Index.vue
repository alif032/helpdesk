<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import { Eye, Search } from 'lucide-vue-next'

const props = defineProps<{
    available_tasks: any[];
    my_tasks: any[];
}>()
</script>

<template>
    <Head title="Tiket Masuk & Aktif" />
    <AppLayout>
        <div class="p-6 space-y-6">
            <h1 class="text-2xl font-bold text-gray-900">Manajemen Pekerjaan</h1>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-5 bg-slate-900 text-white flex justify-between items-center">
                    <h3 class="text-sm font-bold uppercase tracking-widest">Daftar Antrean Tiket Tim</h3>
                    <span class="bg-blue-500 text-xs px-2 py-1 rounded font-bold">{{ available_tasks.length }} Tiket</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 border-b border-slate-100 font-bold text-slate-500 uppercase text-[10px]">
                            <tr>
                                <th class="px-6 py-4">Informasi Tiket</th>
                                <th class="px-6 py-4">Prioritas</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <tr v-for="ticket in available_tasks" :key="ticket.id" class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-800">{{ ticket.title }}</div>
                                    <div class="text-[11px] text-slate-400">#{{ ticket.no_tiket }} • {{ ticket.opd?.name }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span :class="{
                                        'text-rose-600 font-black': ticket.priority === 'high',
                                        'text-amber-600 font-black': ticket.priority === 'medium',
                                        'text-blue-600 font-black': ticket.priority === 'low'
                                    }" class="text-[10px] uppercase">
                                        {{ ticket.priority }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <Link :href="`/teknisi/tickets/${ticket.id}`" class="inline-flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-lg text-[10px] font-bold hover:bg-blue-700 shadow-sm transition-all uppercase">
                                        <Eye class="w-3 h-3" /> Ambil Pekerjaan
                                    </Link>
                                </td>
                            </tr>
                            <tr v-if="available_tasks.length === 0">
                                <td colspan="3" class="px-6 py-10 text-center text-gray-400 italic italic">Tidak ada antrean baru.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>