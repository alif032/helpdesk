<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import TicketDetailInfo from './Partials/TicketDetailInfo.vue'; // Asumsi kamu pecah ke partials

const props = defineProps({
    ticket: Object,
    histories: Array
});
</script>

<template>
    <AppLayout title="Detail Tiket">
        <div class="p-8 max-w-5xl mx-auto space-y-6">
            <div class="flex items-center gap-4">
                 <Link :href="route('helpdesk.tickets.index')" class="p-2 bg-white rounded-full border shadow-sm hover:bg-slate-50">
                    <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                 </Link>
                 <h1 class="text-xl font-bold text-slate-800">Detail Tiket #{{ ticket.no_tiket }}</h1>
            </div>

            <TicketDetailInfo :ticket="ticket" />

            <div class="bg-white rounded-xl border p-6">
                <h3 class="font-bold text-slate-800 mb-4 uppercase text-xs tracking-widest">Progress Laporan</h3>
                <div class="space-y-4">
                    <div v-for="log in histories" :key="log.id" class="flex gap-4">
                        <div class="w-1 bg-slate-200 rounded-full relative">
                            <div class="absolute top-0 -left-1.5 w-4 h-4 rounded-full bg-indigo-500 border-4 border-white shadow-sm"></div>
                        </div>
                        <div class="pb-4">
                            <p class="text-sm font-bold text-slate-800">{{ log.status }}</p>
                            <p class="text-xs text-slate-500">{{ log.description }}</p>
                            <p class="text-[10px] text-slate-400 mt-1">{{ log.created_at }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>