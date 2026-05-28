<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import TicketStatusBadge from '@/components/Tickets/TicketStatusBadge.vue';
import TicketInfoCard from '@/components/Tickets/TicketInfoCard.vue';
import TicketTimeline from '@/components/Tickets/TicketTimeline.vue';
import { ref, onMounted } from 'vue';

const props = defineProps({
    ticket: Object,
    histories: Array,
    teams: Array,
    technicians: Array,
    can: Object // <-- Menangkap data permission dari Controller
});

// Mengatur default tab aktif secara dinamis berdasarkan permission yang dimiliki
const activeTab = ref('');

onMounted(() => {
    if (props.can?.process) {
        activeTab.value = 'process';
    } else if (props.can?.delegate) {
        activeTab.value = 'delegate';
    } else if (props.can?.pending) {
        activeTab.value = 'pending';
    } else if (props.can?.forward) {
        activeTab.value = 'forward';
    }
});

// 1. Form Validasi/Proses ke Pool Teknisi (Umum)
const processForm = useForm({
    priority: 'medium',
    note: '',
});

// 2. Form Delegasi Langsung (Lock Teknisi Internal)
const delegateForm = useForm({
    technician_id: '',
    priority: 'medium',
    note: '',
});

// 3. Form Pending
const pendingForm = useForm({
    reason: '',
});

// 4. Form Forward ke Tim Lain
const forwardForm = useForm({
    new_team_id: '',
    reason: '',
});

const submitProcess = () => {
    processForm.post(`/katim/tickets/${props.ticket.id}/process`, {
        onSuccess: () => processForm.reset(),
    });
};

const submitDelegate = () => {
    if (!delegateForm.technician_id) return alert('Pilih teknisi terlebih dahulu.');
    delegateForm.post(`/katim/tickets/${props.ticket.id}/delegate`, {
        onSuccess: () => delegateForm.reset(),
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
    forwardForm.post(`/katim/tickets/${props.ticket.id}/forward-other-team`, {
        onSuccess: () => forwardForm.reset(),
    });
};

// Helper untuk mengecek apakah Katim punya salah satu permission aksi apapun yang aktif
const hasAnyActionPermission = () => {
    return props.can?.process || props.can?.delegate || props.can?.pending || props.can?.forward;
};
</script>

<template>
    <Head title="Detail Validasi Tiket" />

    <AppLayout>
        <div class="max-w-4xl mx-auto py-8 px-4">
            <div class="bg-white rounded-t-2xl border-x border-t border-slate-200 p-6 flex justify-between items-center shadow-sm">
                <div>
                    <h1 class="text-2xl font-black text-slate-900 uppercase tracking-tight">Detail Validasi Katim</h1>
                    <p class="text-xs text-slate-500 font-medium">Kelola penugasan dan status tiket tim Anda</p>
                </div>
                <TicketStatusBadge :status="ticket.status" />
            </div>

            <div class="bg-white border border-slate-200 shadow-sm overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-3 divide-y lg:divide-y-0 lg:divide-x divide-slate-100">
                    
                    <div class="lg:col-span-2 p-6 space-y-8">
                        <TicketInfoCard :ticket="ticket" />
                        
                        <div class="pt-6 border-t border-slate-100">
                            <h3 class="text-sm font-bold text-slate-800 mb-6 uppercase tracking-wider">Riwayat Progress</h3>
                            <TicketTimeline :histories="histories" />
                        </div>
                    </div>

                    <div class="bg-slate-50/50 p-6">
                        <div v-if="['Baru', 'Pending'].includes(ticket.status) && hasAnyActionPermission()" class="space-y-6">
                            
                            <div class="flex bg-slate-200 p-1 rounded-lg flex-wrap gap-y-1">
                                <button 
                                    v-if="can?.process"
                                    @click="activeTab = 'process'"
                                    :class="activeTab === 'process' ? 'bg-white shadow text-blue-600' : 'text-slate-600'"
                                    class="flex-1 py-1.5 text-[10px] font-bold uppercase rounded-md transition-all text-center min-w-12.5"
                                >
                                    Validasi
                                </button>
                                <button 
                                    v-if="can?.delegate"
                                    @click="activeTab = 'delegate'"
                                    :class="activeTab === 'delegate' ? 'bg-white shadow text-indigo-600' : 'text-slate-600'"
                                    class="flex-1 py-1.5 text-[10px] font-bold uppercase rounded-md transition-all text-center min-w-12.5"
                                >
                                    Delegasi
                                </button>
                                <button 
                                    v-if="can?.pending"
                                    @click="activeTab = 'pending'"
                                    :class="activeTab === 'pending' ? 'bg-white shadow text-amber-600' : 'text-slate-600'"
                                    class="flex-1 py-1.5 text-[10px] font-bold uppercase rounded-md transition-all text-center min-w-12.5"
                                >
                                    Tunda
                                </button>
                                <button 
                                    v-if="can?.forward"
                                    @click="activeTab = 'forward'"
                                    :class="activeTab === 'forward' ? 'bg-white shadow text-red-600' : 'text-slate-600'"
                                    class="flex-1 py-1.5 text-[10px] font-bold uppercase rounded-md transition-all text-center min-w-12.5"
                                >
                                    Oper
                                </button>
                            </div>

                            <div v-if="activeTab === 'process' && can?.process" class="space-y-4 fade-in">
                                <label class="block text-[10px] font-black text-slate-500 uppercase">Prioritas Tiket</label>
                                <select v-model="processForm.priority" class="w-full border-slate-300 rounded-lg text-sm font-bold focus:ring-blue-500">
                                    <option value="low">LOW (Rendah)</option>
                                    <option value="medium">MEDIUM (Sedang)</option>
                                    <option value="high">HIGH (Tinggi)</option>
                                    <option value="urgent">URGENT (Darurat)</option>
                                </select>

                                <label class="block text-[10px] font-black text-slate-500 uppercase">Catatan Instruksi</label>
                                <textarea v-model="processForm.note" rows="4" class="w-full border-slate-300 rounded-lg text-sm" placeholder="Contoh: Tolong cek kabel LAN di lantai 2..."></textarea>
                                
                                <button @click="submitProcess" :disabled="processForm.processing" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg shadow-lg shadow-blue-200 transition-all uppercase text-xs">
                                    Teruskan Ke Pool
                                </button>
                            </div>

                            <div v-if="activeTab === 'delegate' && can?.delegate" class="space-y-4 fade-in">
                                <label class="block text-[10px] font-black text-slate-500 uppercase">Pilih Teknisi Internal</label>
                                <select v-model="delegateForm.technician_id" class="w-full border-slate-300 rounded-lg text-sm font-bold focus:ring-indigo-500">
                                    <option value="" disabled>Pilih Nama Teknisi</option>
                                    <option v-for="tech in technicians" :key="tech.id" :value="tech.id">
                                        {{ tech.name }}
                                    </option>
                                </select>

                                <label class="block text-[10px] font-black text-slate-500 uppercase">Prioritas Tugas</label>
                                <select v-model="delegateForm.priority" class="w-full border-slate-300 rounded-lg text-sm font-bold focus:ring-indigo-500">
                                    <option value="low">LOW (Rendah)</option>
                                    <option value="medium">MEDIUM (Sedang)</option>
                                    <option value="high">HIGH (Tinggi)</option>
                                    <option value="urgent">URGENT (Darurat)</option>
                                </select>

                                <label class="block text-[10px] font-black text-slate-500 uppercase">Catatan Khusus</label>
                                <textarea v-model="delegateForm.note" rows="3" class="w-full border-slate-300 rounded-lg text-sm" placeholder="Instruksi spesifik untuk teknisi yang dipilih..."></textarea>

                                <button @click="submitDelegate" :disabled="delegateForm.processing" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-lg shadow-lg shadow-indigo-200 transition-all uppercase text-xs">
                                    Tugaskan Langsung
                                </button>
                            </div>

                            <div v-if="activeTab === 'pending' && can?.pending" class="space-y-4 fade-in">
                                <div class="p-3 bg-amber-50 border border-amber-100 rounded-lg">
                                    <p class="text-[10px] text-amber-700 leading-relaxed font-medium">Gunakan ini jika tiket memerlukan konfirmasi lebih lanjut atau menunggu suku cadang.</p>
                                </div>
                                <label class="block text-[10px] font-black text-slate-500 uppercase">Alasan Penundaan</label>
                                <textarea v-model="pendingForm.reason" rows="4" class="w-full border-slate-300 rounded-lg text-sm" placeholder="Sebutkan kendala pengerjaan..."></textarea>
                                
                                <button @click="submitPending" :disabled="pendingForm.processing" class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 rounded-lg shadow-lg shadow-amber-200 transition-all uppercase text-xs">
                                    Simpan Status Pending
                                </button>
                            </div>

                            <div v-if="activeTab === 'forward' && can?.forward" class="space-y-4 fade-in">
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

                        <div v-else class="flex flex-col items-center justify-center h-full text-center space-y-3 opacity-60 py-10">
                            <div class="p-4 bg-slate-200 rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-widest">Aksi Dikunci / Terbatas</p>
                            <p class="text-[10px] text-slate-400 max-w-50 mx-auto">
                                {{ ['Baru', 'Pending'].includes(ticket.status) ? 'Anda tidak memiliki wewenang untuk memodifikasi tiket ini.' : 'Tiket sedang dalam pengerjaan atau sudah selesai.' }}
                            </p>
                        </div>
                    </div>
                    
                </div>
            </div>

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
.fade-in {
    animation: fadeIn 0.3s ease-in-out forwards;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(4px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>