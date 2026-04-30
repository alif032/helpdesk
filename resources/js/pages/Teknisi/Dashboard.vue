<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import type { BreadcrumbItem } from '@/types'
import { 
    LayoutDashboard, 
    CheckCircle2, 
    Timer,
    ChevronRight,
    ClipboardList,
    Layers,
    UserCheck,
    Clock,
    AlertCircle
} from 'lucide-vue-next'

interface Stats {
    total: number;
    baru: number;
    proses: number;
    pending: number;
    konfirmasi: number;
    selesai: number;
}

const props = defineProps<{
    stats: Stats;
    my_tasks: any[];
    available_pool: any[];
    breadcrumbs: BreadcrumbItem[];
}>()

const getStatusTheme = (status: string) => {
    const s = status.toLowerCase();
    if (s.includes('baru')) return 'bg-amber-50 text-amber-600 border-amber-100';
    if (s.includes('proses')) return 'bg-blue-50 text-blue-600 border-blue-100';
    if (s.includes('konfirmasi')) return 'bg-purple-50 text-purple-600 border-purple-100';
    if (s.includes('selesai')) return 'bg-emerald-50 text-emerald-600 border-emerald-100';
    if (s.includes('pending')) return 'bg-rose-50 text-rose-600 border-rose-100';
    return 'bg-gray-50 text-gray-600 border-gray-100';
};
</script>

<template>
    <Head title="Dashboard Teknisi" />
    
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 space-y-8 bg-gray-50/50 min-h-screen">
            <!-- Header -->
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Dashboard Teknisi</h1>
                <p class="text-gray-500 text-sm">Kelola tugas harian dan pantau antrean tiket tim Anda.</p>
            </div>

            <!-- Ringkasan Performa (Stats) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-blue-50 rounded-xl text-blue-600"><Timer class="w-6 h-6" /></div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-tight">Sedang Dikerjakan</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.proses }}</p>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-purple-50 rounded-xl text-purple-600"><UserCheck class="w-6 h-6" /></div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-tight">Menunggu Konfirmasi</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.konfirmasi }}</p>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-emerald-50 rounded-xl text-emerald-600"><CheckCircle2 class="w-6 h-6" /></div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-tight">Total Selesai</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.selesai }}</p>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-slate-100 rounded-xl text-slate-600"><LayoutDashboard class="w-6 h-6" /></div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-tight">Total Penugasan</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Kolom Kiri: Tugas Saya (WIP) -->
                <div class="space-y-4">
                    <div class="flex items-center space-x-2">
                        <ClipboardList class="w-5 h-5 text-blue-600" />
                        <h3 class="font-bold text-gray-800 text-lg">Tugas Saya Saat Ini</h3>
                    </div>
                    
                    <div class="space-y-4">
                        <div v-for="task in my_tasks" :key="task.id" class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm hover:border-blue-200 transition-all cursor-pointer group" @click="$inertia.visit(`/teknisi/tickets/${task.id}`)">
                            <div class="flex justify-between items-start mb-3">
                                <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded">#{{ task.no_tiket }}</span>
                                <span :class="getStatusTheme(task.status)" class="px-2 py-1 rounded-md text-[10px] font-bold uppercase border">
                                    {{ task.status }}
                                </span>
                            </div>
                            <h4 class="font-bold text-gray-900 mb-1 group-hover:text-blue-600 transition-colors">{{ task.title }}</h4>
                            <p class="text-xs text-gray-500 line-clamp-2 mb-4">{{ task.description }}</p>
                            <div class="flex items-center justify-between pt-4 border-t border-gray-50">
                                <div class="flex items-center text-xs text-gray-400">
                                    <Clock class="w-3 h-3 mr-1" />
                                    {{ new Date(task.created_at).toLocaleDateString('id-ID') }}
                                </div>
                                <ChevronRight class="w-4 h-4 text-gray-300 group-hover:text-blue-500 transition-all" />
                            </div>
                        </div>
                        
                        <div v-if="my_tasks.length === 0" class="bg-white/50 border-2 border-dashed border-gray-200 rounded-2xl p-10 text-center">
                            <CheckCircle2 class="w-10 h-10 text-gray-300 mx-auto mb-2" />
                            <p class="text-sm text-gray-400">Tidak ada tugas aktif. Waktunya istirahat atau ambil antrean baru!</p>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Antrean Tim (Available) -->
                <div class="space-y-4">
                    <div class="flex items-center space-x-2">
                        <Layers class="w-5 h-5 text-amber-600" />
                        <h3 class="font-bold text-gray-800 text-lg">Antrean Tiket Tim</h3>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead class="bg-gray-50/50 text-gray-400 text-[10px] uppercase tracking-widest font-bold">
                                    <tr>
                                        <th class="px-6 py-4">Laporan</th>
                                        <th class="px-6 py-4 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    <tr v-for="pool in available_pool" :key="pool.id" class="hover:bg-amber-50/30 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-bold text-gray-800">{{ pool.title }}</div>
                                            <div class="text-[11px] text-gray-400">{{ pool.subcategory?.name }} • {{ pool.user?.name }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <Link :href="`/teknisi/tickets/${pool.id}`" class="inline-flex items-center px-3 py-1.5 bg-white border border-blue-200 text-blue-600 text-[11px] font-bold rounded-lg hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                                                Ambil Tugas
                                            </Link>
                                        </td>
                                    </tr>
                                    <tr v-if="available_pool.length === 0">
                                        <td colspan="2" class="px-6 py-10 text-center text-gray-400 italic text-sm">
                                            <AlertCircle class="w-6 h-6 mx-auto mb-2 opacity-20" />
                                            Antrean kosong.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="p-4 bg-gray-50 text-center border-t border-gray-100">
                            <Link href="/teknisi/tickets" class="text-xs font-bold text-gray-500 hover:text-blue-600">Lihat Semua Antrean</Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>