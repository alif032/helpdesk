<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import TicketStatusBadge from '@/components/Tickets/TicketStatusBadge.vue';
import TicketInfoCard from '@/components/Tickets/TicketInfoCard.vue';
import TicketTimeline from '@/components/Tickets/TicketTimeline.vue';

const props = defineProps({
    ticket: Object,
    histories: Array,
    teams: Array // Data tim untuk fitur forward
});

// Form untuk validasi/proses tiket ke teknisi
const processForm = useForm({
    priority: 'medium',
    note: '',
});

const submitProcess = () => {
    // Memanggil method 'process' di controller Katim
    processForm.post(`/katim/tickets/${props.ticket.id}/process`, {
        onSuccess: () => processForm.reset(),
    });
};
</script>

<template>
    <Head title="Validasi Tiket" />

    <AppLayout>
        <div class="max-w-3xl mx-auto bg-white p-10 border-2 border-blue-500 rounded-lg shadow-lg relative my-8 min-h-[800px]">
            
            <div class="flex justify-between items-center border-b-2 border-slate-800 pb-3 mb-8">
                <h1 class="text-3xl font-bold text-slate-900 tracking-tight tracking-tighter uppercase">Validasi Katim</h1>
                <TicketStatusBadge :status="ticket.status" />
            </div>

            <TicketInfoCard :ticket="ticket" />

            <div v-if="ticket.status === 'Baru'" class="mt-8 p-6 bg-slate-50 border border-slate-200 rounded-xl">
                <h3 class="font-bold text-slate-800 mb-4 uppercase text-xs">Penugasan & Prioritas</h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <select v-model="processForm.priority" class="border-slate-300 rounded text-sm font-bold">
                            <option value="low">RENDAH (LOW)</option>
                            <option value="medium">SEDANG (MEDIUM)</option>
                            <option value="high">TINGGI (HIGH)</option>
                        </select>
                    </div>
                    <textarea v-model="processForm.note" class="w-full border-slate-300 rounded text-sm italic" placeholder="Instruksi tambahan untuk teknisi..."></textarea>
                    
                    <button @click="submitProcess" class="bg-blue-600 text-white px-8 py-2.5 rounded-md font-bold shadow-md hover:bg-blue-700 transition-all uppercase text-sm w-full">
                        Teruskan Ke Tim Teknis
                    </button>
                </div>
            </div>

            <TicketTimeline :histories="histories" />

            <div class="absolute bottom-10 right-10 flex gap-2">
                <Link href="/katim/tickets" class="bg-gray-400 text-white font-bold px-10 py-2.5 rounded shadow-md hover:bg-gray-500 transition-all text-sm uppercase">
                    Kembali
                </Link>
            </div>
        </div>
    </AppLayout>
</template>