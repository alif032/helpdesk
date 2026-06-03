<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';
import { watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import AppContent from '@/components/AppContent.vue';
import AppShell from '@/components/AppShell.vue';
import AppSidebar from '@/components/AppSidebar.vue';
import AppSidebarHeader from '@/components/AppSidebarHeader.vue';
import NotificationToast from '@/pages/Admin/Monitoring/Partials/NotificationToast.vue';
import type { BreadcrumbItem } from '@/types';

type Props = {
    breadcrumbs?: BreadcrumbItem[];
};

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});

// --- LOGIKA NOTIFIKASI GLOBAL ---
const page = usePage<any>();
const notifications = ref<any[]>([]);

const scanTickets = () => {
    const rawData = page.props.tickets;
    const allTickets = (rawData && rawData.data) ? rawData.data : (Array.isArray(rawData) ? rawData : []);
    const now = new Date().getTime();

    const overdueList = allTickets.filter((t: any) => {
        // 1. Ambil deadline
        const deadlineVal = t.sla_deadline || t.deadline;
        if (!deadlineVal) return false;

        // 2. Filter: Tambahkan 'Menunggu Konfirmasi' ke sini
        // Jika statusnya salah satu dari ini, maka tiket tidak lagi dihitung sebagai overdue
        const statusSelesai = ['SELESAI', 'Selesai', 'Menunggu Konfirmasi'];
        if (statusSelesai.includes(t.status)) return false;

        // 3. Filter: Sudah lewat deadline
        const deadlineTS = new Date(deadlineVal.replace(' ', 'T')).getTime();
        return deadlineTS < now;
    });

    // Update state
    if (overdueList.length > 0) {
        notifications.value = [{
            id: 'overdue-alert',
            message: `⚠️ ADA ${overdueList.length} TIKET OVERDUE`,
            detail: '', // Sudah dijelaskan di message
            tickets: overdueList
        }];
    } else {
        notifications.value = [];
    }
};


watch(() => page.props.tickets, () => {
    console.log("Data tickets terdeteksi berubah, melakukan scan...");
    scanTickets();
}, { deep: true });

// Tetap jalankan scanTickets di onMounted
onMounted(() => {
    scanTickets();
    const interval = setInterval(scanTickets, 60000);
    onUnmounted(() => clearInterval(interval));
});
</script>

<template>
    <AppShell variant="sidebar">
        <AppSidebar />

        <AppContent variant="sidebar" class="overflow-x-hidden">
            <AppSidebarHeader :breadcrumbs="breadcrumbs" />
            
            <div class="relative">
                <NotificationToast 
                    v-if="['admin', 'katim', 'teknisi'].includes(String(page.props.auth?.user?.role).toLowerCase())"
                    :notifications="notifications" 
                    @dismiss="(id: number) => notifications = notifications.filter(n => n.id !== id)" 
                />
                <slot />
            </div>
        </AppContent>
    </AppShell>
</template>