<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'; 
import { Head, Link, router } from '@inertiajs/vue3'; 
import type { BreadcrumbItem } from '@/types'; 
import VueApexCharts from 'vue3-apexcharts'; 
import type { ApexOptions } from 'apexcharts';

const breadcrumbs: BreadcrumbItem[] = [
    { title: '', href: '/admin/dashboard' },
];

interface DashboardProps {
    stats: { total: number; baru: number; selesai: number; pending: number; };
    chartData?: { categories: string[]; data: number[]; };
    urgentTickets: { data: any[]; links: any[]; };
}

const props = defineProps<DashboardProps>();

// --- LOGIKA SORTING (Tiket Selesai turun ke bawah) ---
const sortedTickets = computed(() => {
    return [...props.urgentTickets.data].sort((a, b) => {
        const aSelesai = a.status === 'Selesai';
        const bSelesai = b.status === 'Selesai';
        if (aSelesai && !bSelesai) return 1;
        if (!aSelesai && bSelesai) return -1;
        return 0;
    });
});

const urlParams = new URLSearchParams(window.location.search);
const selectedYear = ref(urlParams.get('year') || new Date().getFullYear().toString());
const yearOptions = ref(['2026', '2027', '2028', '2029', '2030']);

watch(selectedYear, (newYear) => {
    router.get('/admin/dashboard', { year: newYear }, { preserveState: true, preserveScroll: true, only: ['chartData'] });
});

const chartOptions = computed<any>(() => ({
    chart: { id: 'ticket-chart', toolbar: { show: false }, fontFamily: 'Inter, sans-serif' },
    colors: ['#3b82f6'],
    plotOptions: { bar: { borderRadius: 4, columnWidth: '50%' } },
    dataLabels: { enabled: false },
    xaxis: { categories: props.chartData?.categories || ['Sep', 'Oct', 'Nov', 'Dec', 'Jan', 'Feb', 'Mar'], axisBorder: { show: false } },
    yaxis: { min: 0, max: 100, tickAmount: 5, labels: { formatter: (val: number) => Math.round(val) } },
    grid: { borderColor: '#f1f1f1' }
}));

const chartSeries = computed(() => [{ name: 'Tickets', data: props.chartData?.data || [18, 25, 12, 30, 42, 18, 11] }]);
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
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex flex-col h-fit">
                    <div class="flex justify-between items-center mb-6">
                        <h4 class="font-bold text-gray-800 uppercase tracking-widest text-sm">Grafik Bulanan Tickets</h4>
                        <select v-model="selectedYear" class="bg-gray-50 border border-gray-200 text-gray-700 py-1.5 px-3 pr-8 rounded-xl text-xs font-semibold focus:outline-none appearance-none cursor-pointer">
                            <option v-for="year in yearOptions" :key="year" :value="year">Tahun {{ year }}</option>
                        </select>
                    </div>
                    <div class="h-64">
                        <VueApexCharts type="bar" height="100%" :options="chartOptions" :series="chartSeries" />
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <div class="flex items-center gap-2 font-bold text-gray-800 mb-6 border-b pb-4">
                        <span class="text-xl">📑</span>
                        <h4 class="text-lg">Tiket yang Membutuhkan Perhatian</h4>
                    </div>

                    <div class="space-y-3">
                        <div v-for="ticket in sortedTickets" :key="ticket.id" 
                            class="py-3 px-4 flex justify-between items-center rounded-xl border border-gray-100 transition duration-200"
                            :class="ticket.status === 'Selesai' ? 'bg-gray-50 opacity-60' : 'bg-white hover:bg-gray-50'">
                            
                            <div class="flex gap-4 items-center">
                                <span class="text-[10px] font-mono text-gray-400 font-bold w-12">{{ ticket?.no_tiket }}</span>
                                <div>
                                    <p class="font-bold text-slate-800 text-sm">{{ ticket.title }}</p>
                                    <p class="text-[10px] mt-0.5 uppercase font-semibold">
                                        <span v-if="ticket.status === 'Selesai'" class="text-emerald-600 font-bold">
                                            SELESAI
                                        </span>

                                        <span v-else-if="!ticket.sla_deadline || isNaN(new Date(ticket.sla_deadline).getTime())" class="text-amber-500 font-bold">
                                            PROSES
                                        </span>

                                        <span v-else :class="new Date(ticket.sla_deadline) < new Date() ? 'text-red-600 font-bold animate-pulse' : 'text-amber-500'">
                                            {{ new Date(ticket.sla_deadline) < new Date() ? 'OVERDUE: ' : 'PROSES: ' }}
                                            {{ new Date(ticket.sla_deadline).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) }}
                                        </span>
                                    </p>
                                </div>
                            </div>

                            <span class="text-[9px] px-2 py-0.5 rounded-md font-black uppercase tracking-wider shadow-sm"
                                :class="(ticket.priority === 'urgent' || ticket.priority === 'high') ? 'bg-red-500 text-white' : 'bg-amber-100 text-amber-600'">
                                {{ ticket.priority }}
                            </span>
                        </div>

                        <div v-if="urgentTickets.data.length === 0" class="text-center py-10 text-gray-400 italic">
                            Belum ada tiket mendesak.
                        </div>
                    </div>

                    <div v-if="urgentTickets.links && urgentTickets.links.length > 3" 
                        class="mt-6 border-t border-gray-100 pt-4 flex justify-end items-center gap-1">
                        
                        <template v-for="(link, index) in urgentTickets.links" :key="index">
                            <Link v-if="link.url" 
                                :href="link.url" 
                                class="px-4 py-2 text-sm font-medium border rounded-lg transition-all duration-200"
                                :class="link.active 
                                    ? 'bg-blue-600 text-white border-blue-600 shadow-md' 
                                    : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50'"
                                v-html="link.label.replace('&laquo;', 'Previous').replace('&raquo;', 'Next')" />
                            
                            <span v-else 
                                class="px-4 py-2 text-sm text-gray-400" 
                                v-html="link.label"></span>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
:deep(.active) { font-weight: bold; }
</style>