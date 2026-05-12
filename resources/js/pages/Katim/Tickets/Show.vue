<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import TicketStatusBadge from '@/components/Tickets/TicketStatusBadge.vue';
import TicketInfoCard from '@/components/Tickets/TicketInfoCard.vue';
import TicketTimeline from '@/components/Tickets/TicketTimeline.vue';
import { ref } from 'vue';

const props = defineProps({
    ticket: Object,
    histories: Array,
    teams: Array
});

// Tab Aktif untuk memisahkan Form Validasi dan Form Lainnya (Opsional agar UI bersih)
const activeTab = ref('process'); 

// 1. Form Validasi/Proses ke Teknisi
const processForm = useForm({
    priority: 'medium',
    note: '',
});

// 2. Form Pending
const pendingForm = useForm({
    reason: '',
});

// 3. Form Forward ke Tim Lain
const forwardForm = useForm({
    new_team_id: '',
    reason: '',
});

const submitProcess = () => {
    processForm.post(`/katim/tickets/${props.ticket.id}/process`, {
        onSuccess: () => processForm.reset(),
    });
};

const submitPending = () => {
    if (!pendingForm.reason) return alert('Harap isi alasan penundaan.');
    pendingForm.post(`/katim/tickets/${props.ticket.id}/pending`, {
        onSuccess: () => pendingForm.reset(),
    });
};

const submitForward = () => {
    if (!forwardForm.new_team_id) return alert('Pilih tim tujuan.');
    forwardForm.post(`/katim/tickets/${props.ticket.id}/forward`, {
        onSuccess: () => forwardForm.reset(),
    });
};
</script>

<template>
    <Head title="Detail Validasi Tiket" />

    <AppLayout>
        <div class="max-w-4xl mx-auto py-8 px-4">
            <!-- Header Section -->
            <div class="bg-white rounded-t-2xl border-x border-t border-slate-200 p-6 flex justify-between items-center shadow-sm">
                <div>
                    <h1 class="text-2xl font-black text-slate-900 uppercase tracking-tight">Detail Validasi Katim</h1>
                    <p class="text-xs text-slate-500 font-medium">Kelola penugasan dan status tiket tim Anda</p>
                </div>
                <TicketStatusBadge :status="ticket.status" />
            </div>

            <!-- Main Content -->
            <div class="bg-white border border-slate-200 shadow-sm overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-3 divide-y lg:divide-y-0 lg:divide-x divide-slate-100">
                    
                    <!-- Left: Info Tiket & Timeline -->
                    <div class="lg:col-span-2 p-6 space-y-8">
                        <TicketInfoCard :ticket="ticket" />
                        
                        <div class="pt-6 border-t border-slate-100">
                            <h3 class="text-sm font-bold text-slate-800 mb-6 uppercase tracking-wider">Riwayat Progress</h3>
                            <TicketTimeline :histories="histories" />
                        </div>
                    </div>

                    <!-- Right: Action Panel -->
                    <div class="bg-slate-50/50 p-6">
                        <!-- Kontrol muncul hanya jika tiket butuh tindakan (Baru/Pending) -->
                        <div v-if="['Baru', 'Pending'].includes(ticket.status)" class="space-y-6">
                            
                            <!-- Menu Tab Aksi -->
                            <div class="flex bg-slate-200 p-1 rounded-lg">
                                <button 
                                    @click="activeTab = 'process'"
                                    :class="activeTab === 'process' ? 'bg-white shadow text-blue-600' : 'text-slate-600'"
                                    class="flex-1 py-1.5 text-[10px] font-bold uppercase rounded-md transition-all"
                                >
                                    Validasi
                                </button>
                                <button 
                                    @click="activeTab = 'pending'"
                                    :class="activeTab === 'pending' ? 'bg-white shadow text-amber-600' : 'text-slate-600'"
                                    class="flex-1 py-1.5 text-[10px] font-bold uppercase rounded-md transition-all"
                                >
                                    Tunda
                                </button>
                                <button 
                                    @click="activeTab = 'forward'"
                                    :class="activeTab === 'forward' ? 'bg-white shadow text-red-600' : 'text-slate-600'"
                                    class="flex-1 py-1.5 text-[10px] font-bold uppercase rounded-md transition-all"
                                >
                                    Oper
                                </button>
                            </div>

                            <!-- Form 1: Proses ke Teknisi -->
                            <div v-if="activeTab === 'process'" class="space-y-4 animate-in fade-in duration-300">
                                <label class="block text-[10px] font-black text-slate-500 uppercase">Prioritas Tiket</label>
                                <select v-model="processForm.priority" class="w-full border-slate-300 rounded-lg text-sm font-bold focus:ring-blue-500">
                                    <option value="low">LOW (Rendah)</option>
                                    <option value="medium">MEDIUM (Sedang)</option>
                                    <option value="high">HIGH (Tinggi)</option>
                                </select>

                                <label class="block text-[10px] font-black text-slate-500 uppercase">Catatan Instruksi</label>
                                <textarea v-model="processForm.note" rows="4" class="w-full border-slate-300 rounded-lg text-sm" placeholder="Contoh: Tolong cek kabel LAN di lantai 2..."></textarea>
                                
                                <button @click="submitProcess" :disabled="processForm.processing" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg shadow-lg shadow-blue-200 transition-all uppercase text-xs">
                                    Teruskan Ke Teknisi
                                </button>
                            </div>

                            <!-- Form 2: Pending -->
                            <div v-if="activeTab === 'pending'" class="space-y-4 animate-in fade-in duration-300">
                                <div class="p-3 bg-amber-50 border border-amber-100 rounded-lg">
                                    <p class="text-[10px] text-amber-700 leading-relaxed font-medium">Gunakan ini jika tiket memerlukan konfirmasi lebih lanjut atau menunggu suku cadang.</p>
                                </div>
                                <label class="block text-[10px] font-black text-slate-500 uppercase">Alasan Penundaan</label>
                                <textarea v-model="pendingForm.reason" rows="4" class="w-full border-slate-300 rounded-lg text-sm" placeholder="Sebutkan kendala pengerjaan..."></textarea>
                                
                                <button @click="submitPending" :disabled="pendingForm.processing" class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 rounded-lg shadow-lg shadow-amber-200 transition-all uppercase text-xs">
                                    Simpan Status Pending
                                </button>
                            </div>

                            <!-- Form 3: Forward Team -->
                            <div v-if="activeTab === 'forward'" class="space-y-4 animate-in fade-in duration-300">
                                <label class="block text-[10px] font-black text-slate-500 uppercase">Pindah Ke Tim</label>
                                <select v-model="forwardForm.new_team_id" class="w-full border-slate-300 rounded-lg text-sm font-bold">
                                    <option value="" disabled>Pilih Tim Tujuan</option>
                                    <option v-for="team in teams" :key="team.id" :value="team.id">
                                        {{ team.name }}
                                    </option>
                                </select>

                                <label class="block text-[10px] font-black text-slate-500 uppercase">Alasan Pengalihan</label>
                                <textarea v-model="forwardForm.reason" rows="3" class="w-full border-slate-300 rounded-lg text-sm" placeholder="Misal: Salah kategori, harusnya ditangani tim IT."></textarea>
                                
                                <button @click="submitForward" :disabled="forwardForm.processing" class="w-full bg-slate-800 hover:bg-black text-white font-bold py-3 rounded-lg transition-all uppercase text-xs">
                                    Alihkan Tiket
                                </button>
                            </div>

                        </div>

                        <!-- Jika Status Selesai / Dalam Pengerjaan -->
                        <div v-else class="flex flex-col items-center justify-center h-full text-center space-y-3 opacity-60 py-10">
                            <div class="p-4 bg-slate-200 rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-widest">Aksi Dikunci</p>
                            <p class="text-[10px] text-slate-400">Tiket sedang dalam pengerjaan atau sudah selesai.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Action -->
            <div class="mt-4 flex justify-end">
                <Link href="/katim/tickets" class="text-xs font-bold text-slate-400 hover:text-slate-600 transition-colors uppercase tracking-widest flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali Ke Daftar
                </Link>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
/* Transisi halus saat pindah tab */
.fade-in {
    animation: fadeIn 0.3s ease-in-out;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(5px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>