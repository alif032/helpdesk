<script setup lang="ts">
import { ref } from 'vue';
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'; // Mengambil template layout utama (sidebar + navbar)
import { Head, Link } from '@inertiajs/vue3'; // Head untuk judul browser, Link untuk navigasi tanpa reload
import type { BreadcrumbItem } from '@/types'; // Import tipe data untuk navigasi breadcrumb
import VueApexCharts from 'vue3-apexcharts'; // Library untuk menampilkan grafik interaktif

// Konfigurasi navigasi breadcrumb di bagian atas halaman
const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Admin', href: '/admin/dashboard' },
];

// --- DATA CONTRACT (TypeScript Interface) ---
// Menentukan struktur data yang dikirim dari Controller agar tidak ada error "garis merah"
interface DashboardProps {
    stats: {
        total: number;   // Total semua tiket
        baru: number;    // Tiket status baru
        selesai: number; // Tiket status selesai
        pending: number; // Tiket status dipending
    };
    urgentTickets: {
        data: any[];     // Array isi data tiket hasil paginate
        links: any[];    // Array navigasi pagination (1, 2, 3, Next, Prev)
    };
}

// Menghubungkan data yang dikirim dari Laravel (Controller) ke Vue
const props = defineProps<DashboardProps>();

// --- GRAPH CONFIGURATION (ApexCharts) ---
// Pengaturan tampilan grafik batang
const chartOptions = ref({
    chart: {
        id: 'ticket-chart',
        toolbar: { show: false }, // Menyembunyikan menu download di pojok kanan grafik
        fontFamily: 'Inter, sans-serif', // Menyamakan font dengan aplikasi
    },
    colors: ['#3b82f6'], // Warna biru utama untuk batang grafik
    plotOptions: {
        bar: {
            borderRadius: 4, // Membuat ujung batang grafik agak bulat (tidak kotak kaku)
            columnWidth: '50%', // Mengatur ketebalan batang grafik
        }
    },
    dataLabels: { enabled: false }, // Menyembunyikan angka langsung di atas batang
    xaxis: {
        categories: ['Sep', 'Oct', 'Nov', 'Dec', 'Jan', 'Feb', 'Mar'], // Label bulan pada sumbu X
        axisBorder: { show: false }, // Menyembunyikan garis pinggir bawah
    },
    yaxis: {
        min: 0,
        max: 500, // Rentang angka maksimal pada sumbu Y
        tickAmount: 5, // Jumlah pembagian garis horizontal
    },
    grid: {
        borderColor: '#f1f1f1', // Warna garis halus di latar belakang grafik
    }
});

// Data angka yang ditampilkan di dalam grafik
const chartSeries = ref([
    {
        name: 'Tickets',
        data: [180, 250, 120, 300, 420, 180, 110] // Angka tinggi rendahnya grafik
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
                                    <p class="text-[10px] text-gray-400 mt-1 uppercase font-semibold italic">Update 1 Jam yang lalu</p>
                                </div>
                            </div>
                            <span class="bg-red-600 text-white px-4 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest shadow-sm shadow-red-200">
                                Tinggi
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
                                    ? 'bg-blue-600 text-white border-blue-600 shadow-md' // Style jika halaman aktif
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