<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import TicketStatusBadge from '@/Components/Tickets/TicketStatusBadge.vue';
import TicketInfoCard from '@/Components/Tickets/TicketInfoCard.vue';
import TicketTimeline from '@/Components/Tickets/TicketTimeline.vue';

const props = defineProps({
    ticket: Object,
    histories: Array,
    auth: Object
});

// Form Klaim
const claimForm = useForm({});
const handleClaim = () => {
    if(confirm('Klaim tiket ini untuk Anda kerjakan?')) {
        claimForm.post(`/teknisi/tickets/${props.ticket.id}/claim`);
    }
};

// Form Selesai
const completeForm = useForm({
    repair_note: '',
    image: null,
});

const submitComplete = () => {
    completeForm.post(`/teknisi/tickets/${props.ticket.id}/complete`, {
        forceFormData: true,
    });
};
</script>

<template>
    <Head title="Pengerjaan Tiket" />

    <AppLayout>
        <div class="max-w-3xl mx-auto bg-white p-10 border-2 border-emerald-500 rounded-lg shadow-lg relative my-8 min-h-[800px]">
            
            <div class="flex justify-between items-center border-b-2 border-slate-800 pb-3 mb-8">
                <h1 class="text-3xl font-bold text-slate-900 tracking-tight tracking-tighter uppercase">Kerja Teknisi</h1>
                <TicketStatusBadge :status="ticket.status" />
            </div>

            <TicketInfoCard :ticket="ticket" />

            <div class="mt-8 border-t-2 border-dashed border-slate-200 pt-6">
                
                <div v-if="!ticket.technician_id">
                    <button @click="handleClaim" class="bg-amber-500 text-white px-8 py-3 rounded-md font-black shadow-md hover:bg-amber-600 transition-all uppercase text-sm w-full italic">
                        AMBIL TIKET INI (CLAIM)
                    </button>
                </div>

                <div v-else-if="ticket.status === 'Proses' && ticket.technician_id === $page.props.auth.user.id" class="bg-emerald-50 p-6 rounded-xl border border-emerald-200">
                    <h3 class="font-bold text-emerald-800 mb-3 uppercase text-xs">Laporan Hasil Perbaikan</h3>
                    <div class="space-y-4">
                        <textarea v-model="completeForm.repair_note" class="w-full border-emerald-300 rounded text-sm" rows="3" placeholder="Apa yang Anda perbaiki?"></textarea>
                        
                        <div class="flex items-center gap-4">
                            <input type="file" @input="completeForm.image = $event.target.files[0]" class="text-xs" />
                        </div>

                        <button @click="submitComplete" class="bg-emerald-600 text-white px-8 py-2.5 rounded-md font-bold shadow-md hover:bg-emerald-700 transition-all uppercase text-sm w-full">
                            Simpan & Tandai Selesai
                        </button>
                    </div>
                </div>
            </div>

            <TicketTimeline :histories="histories" />

            <div class="absolute bottom-10 right-10">
                <Link href="/teknisi/tickets" class="bg-gray-400 text-white font-bold px-10 py-2.5 rounded shadow-md hover:bg-gray-500 transition-all text-sm uppercase">
                    Tutup
                </Link>
            </div>
        </div>
    </AppLayout>
</template>