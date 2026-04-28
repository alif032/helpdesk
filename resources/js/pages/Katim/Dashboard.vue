<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import type { BreadcrumbItem } from '@/types'
import { 
    LayoutDashboard, 
    ClipboardList, 
    CheckCircle2, 
    AlertCircle,
    Clock,
    ArrowRight
} from 'lucide-vue-next'

const props = defineProps<{
    stats: any;
    team_tickets: any[];
}>()

const breadcrumbItems: BreadcrumbItem[] = [
    { title: 'Dashboard Katim', href: '/katim/dashboard' },
]
</script>

<template>
    <Head title="Katim Dashboard" />
    
    <AppLayout :breadcrumbs="breadcrumbItems">
        <div class="p-6 space-y-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 font-sans text-blue-600">Dashboard Ketua Tim</h1>
                <p class="text-gray-500">Monitoring antrean dan progres kerja teknisi tim Anda.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-blue-50 rounded-lg text-blue-600">
                        <AlertCircle class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Tiket Baru</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats?.baru || 0 }}</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-amber-50 rounded-lg text-amber-600">
                        <Clock class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Dalam Proses</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats?.proses || 0 }}</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-rose-50 rounded-lg text-rose-600">
                        <ArrowRight class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Pending</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats?.pending || 0 }}</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-emerald-50 rounded-lg text-emerald-600">
                        <CheckCircle2 class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Selesai</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats?.selesai || 0 }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-50 flex justify-between items-center">
                    <h2 class="font-bold text-gray-800 flex items-center">
                        <ClipboardList class="w-5 h-5 mr-2 text-blue-500" />
                        Tiket Masuk Terbaru
                    </h2>
                    <Link href="/katim/tickets" class="text-sm text-blue-600 font-bold hover:underline">Lihat Semua</Link>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50 text-[11px] uppercase font-bold text-gray-400">
                            <tr>
                                <th class="px-6 py-4">Nomor</th>
                                <th class="px-6 py-4">Judul Aduan</th>
                                <th class="px-6 py-4">OPD</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            <tr v-for="ticket in team_tickets" :key="ticket.id" class="hover:bg-gray-50/50">
                                <td class="px-6 py-4 font-mono text-blue-600 font-bold">{{ ticket.no_tiket }}</td>
                                <td class="px-6 py-4 font-medium text-gray-700">{{ ticket.title }}</td>
                                <td class="px-6 py-4 text-gray-500 text-xs">{{ ticket.opd?.name }}</td>
                                <td class="px-6 py-4 text-right">
                                    <Link :href="`/katim/tickets/${ticket.id}`" class="text-xs bg-slate-100 px-3 py-1.5 rounded font-bold text-slate-600 hover:bg-blue-600 hover:text-white transition-all">VALIDASI</Link>
                                </td>
                            </tr>
                            <tr v-if="team_tickets.length === 0">
                                <td colspan="4" class="px-6 py-10 text-center text-gray-400 italic">Tidak ada tiket baru masuk.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>