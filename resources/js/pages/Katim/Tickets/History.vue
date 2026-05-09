<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import type { BreadcrumbItem } from '@/types'
import { 
    History, 
    Search, 
    ChevronRight, 
    User, 
    CheckCircle2,
    FileText,
    Inbox
} from 'lucide-vue-next'
import { ref, computed } from 'vue'

interface Ticket {
    id: number;
    no_tiket: string;
    title: string;
    status: string;
    created_at: string;
    updated_at: string;
    user: { name: string };
    technician: { name: string } | null;
    subcategory: { name: string };
}

const props = defineProps<{
    history_tickets: Ticket[];
}>()

const searchQuery = ref('')

const breadcrumbItems: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/katim/dashboard' },
    { title: 'Riwayat Tiket Tim', href: '/katim/tickets/history' },
]

// Perbaikan Logika Pencarian
const filteredTickets = computed(() => {
    if (!props.history_tickets) return [];
    
    const query = searchQuery.value.toLowerCase();
    return props.history_tickets.filter(ticket => {
        return (
            ticket.no_tiket.toLowerCase().includes(query) ||
            ticket.title.toLowerCase().includes(query) ||
            (ticket.technician?.name.toLowerCase().includes(query))
        );
    });
})

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    })
}
</script>

<template>
    <Head title="Riwayat Tiket Tim" />
    
    <AppLayout :breadcrumbs="breadcrumbItems">
        <div class="p-6 space-y-6 bg-gray-50/50 min-h-screen">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-2 font-sans">
                        <History class="w-6 h-6 text-blue-600" />
                        Riwayat Tiket Tim
                    </h1>
                    <p class="text-gray-500 text-sm mt-1">Daftar aduan yang telah diselesaikan oleh tim Anda.</p>
                </div>

                <div class="relative w-full md:w-80">
                    <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                    <input 
                        v-model="searchQuery"
                        type="text" 
                        placeholder="Cari No. Tiket, Judul, atau Teknisi..." 
                        class="w-full pl-10 pr-4 py-2 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 transition-all outline-none"
                    />
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50/50 text-gray-400 text-[11px] uppercase tracking-widest font-bold">
                            <tr>
                                <th class="px-6 py-4">No. Tiket</th>
                                <th class="px-6 py-4">Laporan & Kategori</th>
                                <th class="px-6 py-4">Teknisi</th>
                                <th class="px-6 py-4">Selesai Pada</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <tr v-for="ticket in filteredTickets" :key="ticket.id" class="hover:bg-blue-50/20 transition-colors group">
                                <td class="px-6 py-4 font-bold text-blue-600 text-sm">
                                    #{{ ticket.no_tiket }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-semibold text-gray-800 line-clamp-1">{{ ticket.title }}</div>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="text-[10px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded font-bold uppercase">
                                            {{ ticket.subcategory?.name || 'Umum' }}
                                        </span>
                                        <span class="text-[10px] text-gray-400 flex items-center font-medium">
                                            <User class="w-3 h-3 mr-1" /> {{ ticket.user?.name }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div v-if="ticket.technician" class="flex items-center text-sm text-gray-700 font-medium">
                                        <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-[10px] mr-2 font-bold uppercase">
                                            {{ ticket.technician.name.charAt(0) }}
                                        </div>
                                        {{ ticket.technician.name }}
                                    </div>
                                    <span v-else class="text-xs text-gray-400 italic">N/A</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center text-xs text-emerald-600 font-bold bg-emerald-50 px-3 py-1 rounded-lg w-fit border border-emerald-100">
                                        <CheckCircle2 class="w-3 h-3 mr-1.5" />
                                        {{ formatDate(ticket.updated_at) }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <Link :href="`/katim/tickets/${ticket.id}`" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-400 hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                                        <ChevronRight class="w-4 h-4" />
                                    </Link>
                                </td>
                            </tr>

                            <tr v-if="filteredTickets.length === 0">
                                <td colspan="5" class="px-6 py-20 text-center">
                                    <div class="flex flex-col items-center justify-center space-y-2">
                                        <Inbox class="w-10 h-10 text-gray-200" />
                                        <p class="text-gray-400 text-sm font-medium italic">Tidak ada riwayat tiket ditemukan.</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>