<script setup lang="ts">
import { ref, computed } from 'vue';
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'; 
import { Head, Link } from '@inertiajs/vue3'; 
import type { BreadcrumbItem } from '@/types'; 
import VueApexCharts from 'vue3-apexcharts'; 

const breadcrumbs: BreadcrumbItem[] = [
    { title: '', href: '/admin/dashboard' },
];

// --- DATA CONTRACT (TypeScript Interface) ---
interface DashboardProps {
    stats: {
        total: number;
        baru: number;
        selesai: number;
        pending: number;
    };
    // Tambahkan chartData agar bisa mengambil data dari Laravel/Controller
    chartData?: {
        categories: string[];
        data: number[];
    };
    urgentTickets: {
        data: any[];
        links: any[];
    };
}

const props = defineProps<DashboardProps>();

// --- GRAPH CONFIGURATION ---
// Menggunakan computed agar data grafik menyesuaikan dengan props yang dikirim dari Controller
const chartOptions = computed(() => ({
    chart: {
        id: 'ticket-chart',
        toolbar: { show: false },
        fontFamily: 'Inter, sans-serif',
    },
    colors: ['#3b82f6'],
    plotOptions: {
        bar: {
            borderRadius: 4,
            columnWidth: '50%',
        }
    },
    dataLabels: { enabled: false },
    xaxis: {
        categories: props.chartData?.categories || ['Sep', 'Oct', 'Nov', 'Dec', 'Jan', 'Feb', 'Mar'],
        axisBorder: { show: false },
    },
    yaxis: {
        min: 0,
        // Y-axis max menyesuaikan data tertinggi + 50
        max: props.chartData?.data ? Math.max(...props.chartData.data) + 50 : 500,
        tickAmount: 5,
    },
    grid: {
        borderColor: '#f1f1f1',
    }
}));

const chartSeries = computed(() => [
    {
        name: 'Tickets',
        data: props.chartData?.data || [180, 250, 120, 300, 420, 180, 110]
    }
]);
</script>

<template>
    <Head title="Admin Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 bg-gray-50 min-h-screen">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
                
                <div class="bg-blue-600 p-6 rounded-2xl text-white shadow-lg transition hover:scale-105 duration-300">
                    <p class="text-sm font-medium opacity-90">Total Ticket</p>
                    <h3 class="text-5xl font-black mt-2">{{ stats.total }}</h3>
                </div>

                <div class="bg-blue-500 p-6 rounded-2xl text-white shadow-lg transition hover:scale-105 duration-300">
                    <p class="text-sm font-medium opacity-90">Tiket Baru</p>
                    <h3 class="text-5xl font-black mt-2">{{ stats.baru }}</h3>
                </div>

                <div class="bg-blue-500 p-6 rounded-2xl text-white shadow-lg transition hover:scale-105 duration-300">
                    <p class="text-sm font-medium opacity-90">Tiket Selesai</p>
                    <h3 class="text-5xl font-black mt-2">{{ stats.selesai }}</h3>
                </div>

                <div class="bg-blue-500 p-6 rounded-2xl text-white shadow-lg transition hover:scale-105 duration-300">
                    <p class="text-sm font-medium opacity-90">Tiket Dipending</p>
                    <h3 class="text-5xl font-black mt-2">{{ stats.pending }}</h3>
                </div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <h4 class="font-bold text-gray-800 mb-6 uppercase tracking-widest text-sm">Grafik Tickets</h4>
                    <div class="h-72">
                        <VueApexCharts 
                            type="bar" 
                            height="100%" 
                            :options="chartOptions" 
                            :series="chartSeries" 
                        />
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <div class="flex items-center gap-2 font-bold text-gray-800 mb-6 border-b pb-4">
                        <span class="text-xl">📑</span>
                        <h4 class="text-lg">Tiket yang Membutuhkan Perhatian</h4>
                    </div>

                    <div class="divide-y divide-gray-50">
                        <div v-for="ticket in urgentTickets.data" :key="ticket.id" 
                            class="py-4 flex justify-between items-center hover:bg-blue-50/50 px-3 rounded-xl transition duration-200">
                            <div class="flex gap-4 items-center">
                                <span class="text-xs font-mono text-gray-400 font-bold">#{{ ticket.id }}</span>
                                <div>
                                    <p class="font-bold text-slate-800 text-sm">{{ ticket.title }}</p>
                                    <p class="text-[10px] text-gray-400 mt-1 uppercase font-semibold italic">
                                        Update: {{ ticket.updated_at ? new Date(ticket.updated_at).toLocaleDateString('id-ID') : 'Baru Diperbarui' }}
                                    </p>
                                </div>
                            </div>
                            
                            <span class="text-white px-4 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest shadow-sm"
                                :class="{
                                    'bg-red-600 shadow-red-200': ticket.priority === 'Tinggi' || ticket.priority === 'High',
                                    'bg-yellow-500 shadow-yellow-200': ticket.priority === 'Sedang' || ticket.priority === 'Medium',
                                    'bg-blue-500 shadow-blue-200': ticket.priority === 'Rendah' || ticket.priority === 'Low'
                                }">
                                {{ ticket.priority || 'Tinggi' }}
                            </span>
                        </div>

                        <div v-if="urgentTickets.data.length === 0" class="text-center py-10 text-gray-400 italic">
                            Belum ada tiket mendesak.
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end items-center gap-2">
                        <template v-for="(link, index) in urgentTickets.links" :key="index">
                            <Link 
                                v-if="link.url" 
                                :href="link.url" 
                                v-html="link.label"
                                class="px-3 py-1.5 text-xs font-bold rounded-lg border transition-all duration-200"
                                :class="link.active 
                                    ? 'bg-blue-600 text-white border-blue-600 shadow-md' 
                                    : 'bg-white text-gray-500 border-gray-200 hover:border-blue-400 hover:text-blue-600'" 
                            />
                            <span v-else v-html="link.label" class="px-3 py-1.5 text-xs text-gray-300 border border-transparent"></span>
                        </template>
                    </div>
                </div>

            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
/* Memberikan penebalan teks otomatis pada nomor halaman yang aktif di pagination */
:deep(.active) {
    font-weight: bold;
}
</style>