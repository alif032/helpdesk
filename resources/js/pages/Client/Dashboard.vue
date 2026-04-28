<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'
import { Head } from '@inertiajs/vue3'
import type { BreadcrumbItem } from '@/types'
import { 
    LayoutDashboard, 
    Clock, 
    CheckCircle2, 
    AlertCircle,
    PlusCircle,
    Timer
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
    tickets: any[];
    breadcrumbs: BreadcrumbItem[];
}>()

const breadcrumbItems: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/client/dashboard' },
]
</script>

<template>
    <Head title="Client Dashboard" />
    
    <AppLayout :breadcrumbs="breadcrumbItems">
        <div class="p-6 space-y-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 font-sans">Ringkasan Laporan</h1>
                <p class="text-gray-500">Pantau progres aduan Anda secara real-time di sini.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-blue-50 rounded-lg text-blue-600">
                        <LayoutDashboard class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Aduan</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats?.total || 0 }}</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-indigo-50 rounded-lg text-indigo-600">
                        <PlusCircle class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Tiket Baru</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats?.baru || 0 }}</p>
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

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-amber-50 rounded-lg text-amber-600">
                        <Clock class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Sedang Diproses</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats?.proses || 0 }}</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-rose-50 rounded-lg text-rose-600">
                        <Timer class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Pending (Tertunda)</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats?.pending || 0 }}</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-purple-50 rounded-lg text-purple-600">
                        <AlertCircle class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Perlu Konfirmasi</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats?.konfirmasi || 0 }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-slate-900 rounded-3xl p-10 text-white relative overflow-hidden shadow-2xl">
                <div class="relative z-10 max-w-2xl">
                    <h2 class="text-2xl font-bold mb-3 text-blue-400">Pusat Informasi</h2>
                    <p class="text-slate-400 leading-relaxed">
                        Data statistik di atas merangkum seluruh aktivitas laporan Anda. 
                        Untuk rincian data tiket, silakan cek pada menu <b>Riwayat Tiket</b>, 
                        dan untuk membuat laporan baru gunakan menu <b>Input Aduan</b>.
                    </p>
                </div>
                <div class="absolute -top-24 -right-24 w-80 h-80 bg-blue-600/10 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-indigo-500/10 rounded-full blur-2xl"></div>
            </div>
        </div>
    </AppLayout>
</template>