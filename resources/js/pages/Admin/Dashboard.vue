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

// --- STATE FILTER TAHUN ---
const urlParams = new URLSearchParams(window.location.search);
const selectedYear = ref(urlParams.get('year') || new Date().getFullYear().toString());
const yearOptions = ref(['2026', '2027', '2028', '2029', '2030']);

// Fungsi ini akan otomatis jalan setiap kali kamu memilih tahun yang berbeda di dropdown
watch(selectedYear, (newYear) => {
    router.get(
        '/admin/dashboard', 
        { year: newYear }, // Mengirimkan parameter ?year=2027 ke Laravel Controller
        { 
            preserveState: true,  // Menjaga agar dropdown tidak tertutup/reset saat reload
            preserveScroll: true, // Menjaga posisi scroll halaman tetap di tempat
            only: ['chartData']   // Hanya meminta data grafik saja yang diperbarui (lebih cepat)
        }
    );
});

// GRAPH CONFIGURATION
// Menggunakan computed agar data grafik menyesuaikan dengan props yang dikirim dari Controller
const chartOptions = computed<any>(() => ({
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
        // 1. Mulai dari 0
        min: 0,
        // 2. Kunci batas atas di 100 agar angka desimal kecil tidak merusak skala pembagian
        max: 100,
        // 3. Bagi menjadi 5 bagian horizontal (100 / 5 = 20). Menghasilkan angka pas: 0, 20, 40, 60, 80, 100
        tickAmount: 5,
        labels: {
            formatter: function (val: number) {
                // 4. Pastikan angka dibulatkan sempurna tanpa ada pecahan .0 atau .4 di belakangnya
                return Math.round(val);
            }
        }
    },
    grid: {
        borderColor: '#f1f1f1',
    }
}));

const chartSeries = computed(() => [
    {
        name: 'Tickets',
        // Memberikan default data di bawah 100 agar visual grafik langsung pas dan muncul batangnya
        data: props.chartData?.data || [18, 25, 12, 30, 42, 18, 11]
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
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
            
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex flex-col h-fit">
                    <div>
                        <div class="flex justify-between items-center mb-6">
                            <h4 class="font-bold text-gray-800 uppercase tracking-widest text-sm">Grafik Bulanan Tickets</h4>
                            
                            <div class="relative">
                                <select 
                                    v-model="selectedYear"
                                    class="bg-gray-50 border border-gray-200 text-gray-700 py-1.5 px-3 pr-8 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent appearance-none cursor-pointer"
                                >
                                    <option v-for="year in yearOptions" :key="year" :value="year">
                                        Tahun {{ year }}
                                    </option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="h-64">
                            <VueApexCharts 
                                type="bar" 
                                height="100%" 
                                :options="chartOptions" 
                                :series="chartSeries" 
                            />
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between h-fit">
                    <div>
                        <div class="flex items-center gap-2 font-bold text-gray-800 mb-6 border-b pb-4">
                            <span class="text-xl">📑</span>
                            <h4 class="text-lg">Tiket yang Membutuhkan Perhatian</h4>
                        </div>

                        <div class="divide-y divide-gray-100">
                            <div v-for="ticket in urgentTickets.data.slice(0, 5)" :key="ticket.id" 
                                class="py-4 flex justify-between items-center px-3 hover:bg-gray-50/50 rounded-xl transition duration-200">
                                <div class="flex gap-4 items-center">
                                    <span class="text-xs font-mono text-gray-400 font-bold">{{ ticket?.no_tiket }}</span>
                                    <div>
                                        <p class="font-bold text-slate-800 text-sm">{{ ticket.title }}</p>
                                        <p class="text-[10px] mt-1 uppercase font-semibold italic">
                                            <template v-if="ticket.priority === 'high' || ticket.priority === 'urgent'">
                                                <span v-if="ticket.status === 'Selesai'" class="text-green-600">SELESAI</span>
                                                <span v-else class="text-amber-500">
                                                    DEADLINE: {{ ticket.sla_deadline ? new Date(ticket.sla_deadline).toLocaleString('id-ID', { dateStyle: 'short', timeStyle: 'short' }) : '-' }}
                                                </span>
                                            </template>
                                            
                                            <span v-else class="text-gray-400">
                                                Update: {{ ticket.updated_at ? new Date(ticket.updated_at).toLocaleDateString('id-ID') : 'Baru Diperbarui' }}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                                
                                <span class="text-white px-3 py-1 rounded-md text-[10px] font-black uppercase tracking-wider shadow-sm bg-red-600 shadow-red-100">
                                    HIGH
                                </span>
                            </div>

                            <div v-if="urgentTickets.data.length === 0" class="text-center py-10 text-gray-400 italic">
                                Belum ada tiket mendesak.
                            </div>
                        </div>
                    </div>

                    <div v-if="urgentTickets.links && urgentTickets.links.length > 2" 
                        class="mt-6 border-t border-gray-100 pt-4 flex justify-center md:justify-end items-center text-sm text-gray-500">
                        <div class="flex items-center gap-2.5">
                            
                            <template v-for="(link, index) in [urgentTickets.links[0]]" :key="'prev-' + index">
                                <Link v-if="link.url" :href="link.url" class="text-slate-600 hover:text-blue-600 font-bold text-base">
                                    &laquo;
                                </Link>
                                <span v-else class="text-gray-300 cursor-not-allowed text-base">&laquo;</span>
                            </template>

                            <div class="flex items-center gap-1.5">
                                <template v-for="(link, index) in urgentTickets.links.slice(1, -1)" :key="'page-' + index">
                                    <Link v-if="link.url && !link.active" :href="link.url" class="text-slate-400 hover:text-blue-600 font-medium">
                                        {{ link.label }}
                                    </Link>
                                    <span v-else-if="link.active" class="text-slate-950 font-extrabold">
                                        {{ link.label }}
                                    </span>
                                    <span v-else class="text-slate-400">{{ link.label }}</span>

                                    <span v-if="index < urgentTickets.links.slice(1, -1).length - 1" class="text-gray-300 select-none">|</span>
                                </template>
                            </div>

                            <template v-for="(link, index) in [urgentTickets.links[urgentTickets.links.length - 1]]" :key="'next-' + index">
                                <Link v-if="link.url" :href="link.url" class="text-slate-600 hover:text-blue-600 font-bold text-base">
                                    &raquo;
                                </Link>
                                <span v-else class="text-gray-300 cursor-not-allowed text-base">&raquo;</span>
                            </template>

                        </div>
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