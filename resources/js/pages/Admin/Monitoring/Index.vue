<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref, watch, computed } from 'vue';
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';
import MonitoringFilter from './Partials/MonitoringFilter.vue';
import MonitoringTable from './Partials/MonitoringTable.vue';
import MonitoringDetailModal from './Partials/MonitoringDetailModal.vue';

// Mendefinisikan struktur data 'Ticket' dan meminimalkan error salah ketik
export interface Ticket {
    id: number; 
    no_tiket: string; 
    source?: string; 
    priority?: string; 
    status?: string;
    description?: string; 
    created_at?: string;
    attachment?: string | null; 
    user?: { name: string; opd?: { id: number; name: string; }; };
    category?: { name: string }; 
    subcategory?: { name: string; team?: { name: string } };
    histories?: any[];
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
</script>

<template>
    <Head title="Monitoring Tiket" />
    <AppLayout>
        <div class="p-6">
            <MonitoringFilter 
                v-model:search="search" v-model:status="status" v-model:priority="priority" v-model:opd="opd"
                :statuses="statuses" 
                :slas="['low', 'medium', 'high', 'urgent']" 
                :opds="opds" 
                @filter="applyFilter" 
            />

            <MonitoringTable :tickets="ticketsList" :search="search" @open-detail="openDetail" />

            <MonitoringDetailModal :is-open="isModalOpen" :ticket="selectedTicket" @close="isModalOpen = false" />
        </div>
    </AppLayout>
</template>