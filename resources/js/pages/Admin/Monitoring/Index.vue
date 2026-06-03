<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref, watch, computed, onMounted, onUnmounted } from 'vue';
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';
import MonitoringFilter from './Partials/MonitoringFilter.vue';
import MonitoringTable from './Partials/MonitoringTable.vue';
import MonitoringDetailModal from './Partials/MonitoringDetailModal.vue';
import MonitoringSlaModal from './Partials/MonitoringSlaModal.vue';
import NotificationToast from './Partials/NotificationToast.vue';


// Mendefinisikan struktur data 'Ticket' dan meminimalkan error salah ketik
export interface Ticket {
    id: number; 
    no_tiket: string; 
    source?: string; 
    priority?: string; 
    status?: string;
    description?: string; 
    created_at?: string;
    updated_at?: string;
    attachment?: string | null; 
    user?: { name: string; opd?: { id: number; name: string; }; };
    category?: { name: string }; 
    subcategory?: { name: string; team?: { name: string } };
    histories?: any[];
    sla_deadline?: string | null;
}

// MENERIMA KIRIMAN DATA PROPS DARI CONTROLLER 
const props = defineProps<{
    tickets: any; filters?: any; opds?: any[]; slas?: any[]; statuses?: string[];
}>();

// MEMBUAT V-MODEL DAN MEMBACA RIWAYAT SEBELUMNYA
const search = ref(props.filters?.search || '');
const status = ref(props.filters?.status || '');
const priority = ref(props.filters?.priority || '');
const opd = ref(props.filters?.opd_id || '');

const ticketsList = computed(() => Array.isArray(props.tickets) ? props.tickets : props.tickets?.data || []);

// FUNGSI UNTUK FILTER DAN DROPDOWN
const applyFilter = () => {
    // @ts-ignore
    const url = typeof route !== 'undefined' ? route('admin.monitoring-ticket') : '/admin/monitoring-ticket';
    router.get(url, {
        search: search.value, status: status.value, priority: priority.value, opd_id: opd.value,
    }, { preserveState: true, replace: true, preserveScroll: true });
};

// Variabel internal untuk menyimpan ID
let searchTimeout: any = null;

watch(search, (newValue) => {
    // Menghapus Filter yang sebelumnya PEnding
    if (searchTimeout) {
        clearTimeout(searchTimeout);
    }

    // Menjalankan filter ulang 
    searchTimeout = setTimeout(() => {
        applyFilter();
    }, 500);
});

//kondisi buka-tutup jendela popup modal detail tiket
const isModalOpen = ref(false);
const selectedTicket = ref<Ticket | null>(null);

// Open Detail Tiket 
const openDetail = (ticket: Ticket) => {
    selectedTicket.value = ticket;
    isModalOpen.value = true;
};

// TAMBAHAN: State kontrol untuk Modal Pop-up SLA
const isSlaModalOpen = ref(false);
const selectedSlaTicket = ref<Ticket | null>(null);

// TAMBAHAN: Fungsi untuk membuka modal SLA
const openSlaModal = (ticket: Ticket) => {
    selectedSlaTicket.value = ticket;
    isSlaModalOpen.value = true;
};

// --- TAMBAHAN LOGIKA RADAR ---
const notifications = ref<{ id: number; message: string; detail: string }[]>([]);
const scanTickets = () => {
    const now = new Date().getTime();
    const tempNotif: { id: number, message: string, detail: string }[] = [];

    ticketsList.value.forEach((ticket: any) => {
        // 1. Logika SLA (< 1 jam) - TETAPKAN INI UNTUK NOTIFIKASI DI LAYAR
        if (ticket.status !== 'Selesai' && ticket.sla_deadline) {
            const deadline = new Date(ticket.sla_deadline).getTime();
            const diff = deadline - now;
            
            if (diff > 0 && diff < 3600000) {
                const minutesLeft = Math.floor(diff / 60000);
                tempNotif.push({ 
                    id: ticket.id, 
                    message: `Tiket ${ticket.no_tiket} Kritis!`, 
                    detail: `Sisa waktu pengerjaan: ${minutesLeft} menit lagi.` 
                });
            }
        }
        // // 2. Auto-Close Trigger (1x24 Jam)
        // if (ticket.status === 'menunggu_konfirmasi' && ticket.updated_at) {
        //     const lastUpdate = new Date(ticket.updated_at).getTime();
        //     if (now - lastUpdate > 86400000) {
        //         router.post(`/admin/monitoring-ticket/autoclose/${ticket.id}`, {}, { preserveScroll: true });
        //     }
        // }
    });
    notifications.value = tempNotif;
};

onMounted(() => {
    scanTickets();
    const interval = setInterval(scanTickets, 60000); // Scan tiap 1 menit
    onUnmounted(() => clearInterval(interval));
});
</script>

<template>
    <Head title="Monitoring Tiket" />
    
    <AppLayout>
        
        <!-- NOTIFICATION SECTION -->
        <NotificationToast :notifications="notifications as any" />
        
        <div class="p-6">
            
            <!-- FILTERING SECTION -->
            <MonitoringFilter 
                v-model:search="search" v-model:status="status" v-model:priority="priority" v-model:opd="opd"
                :statuses="statuses" 
                :slas="['low', 'medium', 'high', 'urgent']" 
                :opds="opds" 
                @filter="applyFilter" 
            />

            <!-- TABLE SECTION -->
            <MonitoringTable 
                :tickets="ticketsList" 
                :search="search" 
                @open-detail="openDetail" 
                @open-sla="openSlaModal" 
            />

           <!-- DETAIL MODAL SECTION -->
            <MonitoringDetailModal 
                :is-open="isModalOpen" 
                :ticket="selectedTicket" 
                @close="isModalOpen = false" 
            />

            <!-- SLA MODAL SECTION -->
            <MonitoringSlaModal 
                :is-open="isSlaModalOpen" 
                :ticket="selectedSlaTicket" 
                @close="isSlaModalOpen = false" 
            />
            
        </div>
    </AppLayout>
</template>