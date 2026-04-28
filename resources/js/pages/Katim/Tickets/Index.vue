<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import type { BreadcrumbItem } from '@/types'
import { Search, Eye, Filter } from 'lucide-vue-next'

const props = defineProps<{
    tickets: any;
}>()

const breadcrumbItems: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/katim/dashboard' },
    { title: 'Tiket Masuk', href: '/katim/tickets' },
]
</script>

<template>
    <Head title="Tiket Masuk Tim" />
    <AppLayout :breadcrumbs="breadcrumbItems">
        <div class="p-6 space-y-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <h1 class="text-2xl font-bold text-gray-900">Manajemen Tiket Tim</h1>
                <div class="relative w-full md:w-72">
                    <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                    <input type="text" placeholder="Cari No Tiket..." class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-xl text-sm focus:ring-blue-500 focus:border-blue-500" />
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-500 border-b border-slate-100">
                            <tr>
                                <th class="px-6 py-5">Info Tiket</th>
                                <th class="px-6 py-5 text-center">Status</th>
                                <th class="px-6 py-5 text-center">Prioritas</th>
                                <th class="px-6 py-5 text-right">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50 text-sm">
                            <tr v-for="ticket in tickets" :key="ticket.id" class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-mono text-xs text-blue-600 font-bold mb-1">#{{ ticket.no_tiket }}</div>
                                    <div class="font-bold text-slate-800">{{ ticket.title }}</div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">{{ ticket.opd?.name }} • {{ ticket.subcategory?.name }}</div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider"
                                        :class="ticket.status === 'Baru' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700'">
                                        {{ ticket.status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center uppercase text-[10px] font-black">
                                    <span v-if="ticket.priority === 'high'" class="text-rose-600">🔥 High</span>
                                    <span v-else-if="ticket.priority === 'medium'" class="text-amber-600">⚡ Medium</span>
                                    <span v-else-if="ticket.priority === 'low'" class="text-blue-600">💧 Low</span>
                                    <span v-else class="text-slate-300 italic font-normal">Unset</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <Link :href="`/katim/tickets/${ticket.id}`" 
                                        class="inline-flex items-center gap-2 bg-slate-900 text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-blue-600 transition-all shadow-sm">
                                        <Eye class="w-3.5 h-3.5" /> DETAIL & VALIDASI
                                    </Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>