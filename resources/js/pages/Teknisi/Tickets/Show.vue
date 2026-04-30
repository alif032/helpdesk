<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import TicketStatusBadge from '@/components/Tickets/TicketStatusBadge.vue';
import TicketInfoCard from '@/components/Tickets/TicketInfoCard.vue';
import TicketTimeline from '@/components/Tickets/TicketTimeline.vue';
import { computed } from 'vue';

const props = defineProps({
    ticket: Object,
    histories: Array,
});

const page = usePage();
const authUser = computed(() => page.props.auth.user);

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
    if (!completeForm.repair_note) {
        alert('Mohon isi catatan perbaikan.');
        return;
    }
    
    completeForm.post(`/teknisi/tickets/${props.ticket.id}/complete`, {
        forceFormData: true,
        onSuccess: () => {
            // Berhasil, Inertia akan redirect ke index otomatis
        },
    });
};
</script>

<template>
    <Head title="Pengerjaan Tiket" />

    <AppLayout>
        <div class="max-w-4xl mx-auto py-8 px-4">
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden">
                
                <div class="bg-slate-900 p-6 flex justify-between items-center text-white">
                    <div>
                        <h1 class="text-xl font-black uppercase tracking-widest">Panel Kerja Teknisi</h1>
                        <p class="text-slate-400 text-[10px]">No. Tiket: {{ ticket.no_tiket }}</p>
                    </div>
                    <TicketStatusBadge :status="ticket.status" />
                </div>

                <div class="p-8">
                    <TicketInfoCard :ticket="ticket" />

                    <div class="mt-8 pt-8 border-t border-slate-100">
                        
                        <div v-if="!ticket.technician_id" class="bg-amber-50 border border-amber-200 p-6 rounded-xl text-center">
                            <p class="text-amber-800 font-bold mb-4 italic">Tiket ini belum memiliki penanggung jawab.</p>
                            <button @click="handleClaim" :disabled="claimForm.processing"
                                class="bg-amber-500 hover:bg-amber-600 text-white px-12 py-3 rounded-xl font-black shadow-lg transition-all active:scale-95 disabled:opacity-50">
                                {{ claimForm.processing ? 'MEMPROSES...' : 'AMBIL TIKET (CLAIM)' }}
                            </button>
                        </div>

                        <div v-else-if="ticket.status !== 'Selesai' && ticket.technician_id == authUser.id" 
                            class="bg-emerald-50 border border-emerald-200 p-6 rounded-xl">
                            <h3 class="font-black text-emerald-900 mb-4 text-sm uppercase flex items-center gap-2">
                                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-ping"></span>
                                Form Penyelesaian Pekerjaan
                            </h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="text-[10px] font-bold text-slate-500 uppercase mb-1 block">Catatan Perbaikan</label>
                                    <textarea v-model="completeForm.repair_note" 
                                        class="w-full border-emerald-200 rounded-lg text-sm focus:ring-emerald-500 focus:border-emerald-500" 
                                        rows="4" 
                                        placeholder="Jelaskan apa yang sudah Anda lakukan untuk memperbaiki kendala ini..."></textarea>
                                    <p v-if="completeForm.errors.repair_note" class="text-rose-500 text-[10px] mt-1">{{ completeForm.errors.repair_note }}</p>
                                </div>
                                
                                <div>
                                    <label class="text-[10px] font-bold text-slate-500 uppercase mb-1 block">Foto Bukti Perbaikan (Opsional)</label>
                                    <input type="file" @input="completeForm.image = $event.target.files[0]" 
                                        class="text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100" />
                                </div>

                                <button @click="submitComplete" :disabled="completeForm.processing"
                                    class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-4 rounded-xl font-black shadow-md shadow-emerald-100 transition-all uppercase tracking-widest disabled:opacity-50">
                                    {{ completeForm.processing ? 'Sedang Menyimpan...' : 'SIMPAN & TANDAI SELESAI' }}
                                </button>
                            </div>
                        </div>

                        <div v-else-if="ticket.status === 'Selesai'" class="bg-blue-50 border border-blue-200 p-6 rounded-xl text-center">
                            <p class="text-blue-800 font-bold uppercase text-sm tracking-widest">✅ Tiket Telah Diselesaikan</p>
                            <p class="text-blue-600 text-xs mt-1 italic">Menunggu konfirmasi akhir dari pelapor (Client).</p>
                        </div>
                    </div>

                    <div class="mt-12">
                        <h3 class="text-xs font-black text-slate-400 uppercase mb-6 tracking-widest border-b pb-2">Riwayat Progress</h3>
                        <TicketTimeline :histories="histories" />
                    </div>
                </div>

                <div class="bg-slate-50 p-4 flex justify-end">
                    <Link href="/teknisi/tickets" class="text-xs font-bold text-slate-500 hover:text-slate-700 px-6 py-2 uppercase">
                        Kembali ke Antrean
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>