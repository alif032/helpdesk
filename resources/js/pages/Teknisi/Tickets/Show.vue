<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head, Link, useForm, usePage } from '@inertiajs/vue3'
import TicketStatusBadge from '@/components/Tickets/TicketStatusBadge.vue'
import TicketInfoCard from '@/components/Tickets/TicketInfoCard.vue'
import TicketTimeline from '@/components/Tickets/TicketTimeline.vue'
import { computed, ref } from 'vue'
import { Wrench, CheckCircle2, AlertCircle, Clock, ArrowLeft, ArrowRightLeft, MessageSquare } from 'lucide-vue-next'

// 1. Definisi Properti Terpasang (Termasuk 'technicians' dari Controller)
const props = defineProps<{
    ticket: any;
    histories: any[];
    technicians: any[]; // <-- Menerima lemparan data rekan tim
}>()

const page = usePage()
const authUser = computed(() => page.props.auth.user)

// State Toggle untuk menampilkan form oper tugas
const showHandoverForm = ref(false)

// 2. Form Operasi Klaim Pekerjaan
const claimForm = useForm({})
const handleClaim = () => {
    if (confirm('Klaim tiket ini untuk Anda kerjakan?')) {
        claimForm.post(`/teknisi/tickets/${props.ticket.id}/claim`, {
            preserveScroll: true,
        })
    }
}

// 3. Form Kirim Laporan Penyelesaian
const completeForm = useForm<{
    repair_note: string;
    image: File | null;
}>({
    repair_note: '',
    image: null,
})

const handleFileChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target && target.files && target.files.length > 0) {
        completeForm.image = target.files[0];
    }
}

const submitComplete = () => {
    if (!completeForm.repair_note) {
        alert('Mohon isi catatan perbaikan.');
        return;
    }
    
    completeForm.post(`/teknisi/tickets/${props.ticket.id}/complete`, {
        forceFormData: true,
        preserveScroll: true,
    })
}

// 4. Form Oper Tugas / Handover (BARU)
const handoverForm = useForm({
    new_technician_id: '',
    reason: ''
})

const submitHandover = () => {
    if (!handoverForm.new_technician_id) {
        alert('Silakan pilih teknisi tujuan terlebih dahulu.')
        return
    }
    if (!handoverForm.reason) {
        alert('Mohon tuliskan alasan pengalihan tugas.')
        return
    }

    if (confirm('Apakah Anda yakin ingin mengoper tugas penanganan tiket ini?')) {
        handoverForm.post(`/teknisi/tickets/${props.ticket.id}/handover`, {
            preserveScroll: true,
            onSuccess: () => {
                showHandoverForm.value = false
                handoverForm.reset()
            }
        })
    }
}
</script>

<template>
    <Head title="Pengerjaan Tiket" />

    <AppLayout>
        <div class="max-w-4xl mx-auto py-8 px-4 animate-in fade-in duration-200">
            <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
                
                <div class="bg-slate-900 p-6 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 text-white">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-slate-800 rounded-xl border border-slate-700 text-blue-400">
                            <Wrench class="w-5 h-5" />
                        </div>
                        <div>
                            <h1 class="text-sm font-black uppercase tracking-widest text-slate-200">Panel Kerja Teknisi</h1>
                            <p class="text-slate-400 font-mono text-[11px] font-bold mt-0.5">ID REQ: {{ ticket.no_tiket }}</p>
                        </div>
                    </div>
                    <TicketStatusBadge :status="ticket.status" />
                </div>

                <div class="p-8 space-y-8">
                    
                    <TicketInfoCard :ticket="ticket" />

                    <div class="mt-8 pt-8 border-t border-slate-100">
                        
                        <div v-if="!ticket.technician_id" class="bg-amber-50/60 border border-amber-200/70 p-6 rounded-2xl text-center shadow-inner">
                            <div class="w-10 h-10 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-3">
                                <AlertCircle class="w-5 h-5" />
                            </div>
                            <p class="text-amber-800 font-bold text-xs uppercase tracking-wide mb-4">Berkas aduan ini belum memiliki penanggung jawab lapangan.</p>
                            <button 
                                @click="handleClaim" 
                                :disabled="claimForm.processing"
                                class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white px-10 py-3 rounded-xl text-xs font-black uppercase tracking-wider shadow-md shadow-amber-500/10 transition-all active:scale-98 disabled:opacity-50"
                            >
                                <span>{{ claimForm.processing ? 'Memproses Berkas...' : 'Ambil Alih Pekerjaan (Claim)' }}</span>
                            </button>
                        </div>

                        <div v-else-if="ticket.status !== 'Selesai' && ticket.technician_id == authUser.id" class="space-y-6">
                            
                            <div class="flex justify-between items-center bg-slate-50 border border-slate-200/60 p-4 rounded-xl">
                                <div class="flex items-center gap-2.5">
                                    <div class="p-1.5 bg-blue-50 text-blue-600 rounded-lg">
                                        <ArrowRightLeft class="w-4 h-4" />
                                    </div>
                                    <div>
                                        <h4 class="text-xs font-bold text-slate-700">Butuh bantuan oper penanganan?</h4>
                                        <p class="text-[11px] text-slate-400">Alihkan tiket penanganan ini ke rekan teknisi satu tim Anda.</p>
                                    </div>
                                </div>
                                <button 
                                    @click="showHandoverForm = !showHandoverForm"
                                    class="text-xs font-bold px-4 py-2 rounded-lg border transition-all"
                                    :class="showHandoverForm ? 'bg-slate-200 text-slate-700 border-slate-300' : 'bg-white text-blue-600 border-blue-200 hover:bg-blue-50/50'"
                                >
                                    {{ showHandoverForm ? 'Batal' : 'Oper Tiket' }}
                                </button>
                            </div>

                            <div v-if="showHandoverForm" class="bg-blue-50/40 border border-blue-200/50 p-6 rounded-2xl shadow-inner animate-in slide-in-from-top-2 duration-200">
                                <div class="flex items-center gap-2 border-b border-blue-100 pb-3 mb-4">
                                    <ArrowRightLeft class="w-4 h-4 text-blue-600" />
                                    <h3 class="font-black text-blue-950 text-xs uppercase tracking-wider">Delegasikan Ke Rekan Tim</h3>
                                </div>

                                <div v-if="technicians.length === 0" class="text-center py-2">
                                    <p class="text-xs font-medium text-slate-500 italic">Tidak ada teknisi lain yang tersedia di dalam tim Anda saat ini.</p>
                                </div>

                                <form v-else @submit.prevent="submitHandover" class="space-y-4">
                                    <div>
                                        <label class="text-[10px] font-black text-slate-400 uppercase mb-2 block tracking-widest">Pilih Teknisi Penerima Tugas</label>
                                        <select 
                                            v-model="handoverForm.new_technician_id"
                                            class="w-full border border-slate-200 rounded-xl text-xs font-medium p-3 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all bg-white shadow-sm"
                                        >
                                            <option value="" disabled>-- Pilih Anggota Tim Lapangan --</option>
                                            <option v-for="tech in technicians" :key="tech.id" :value="tech.id">
                                                {{ tech.name }}
                                            </option>
                                        </select>
                                        <p v-if="handoverForm.errors.new_technician_id" class="text-rose-500 text-[10px] font-bold mt-1">{{ handoverForm.errors.new_technician_id }}</p>
                                    </div>

                                    <div>
                                        <label class="text-[10px] font-black text-slate-400 uppercase mb-2 block tracking-widest">Alasan Pengalihan & Catatan Progres</label>
                                        <textarea 
                                            v-model="handoverForm.reason"
                                            rows="3"
                                            placeholder="Tuliskan kendala di lapangan atau progres sementara agar dibaca oleh teknisi penerima..."
                                            class="w-full border border-slate-200 rounded-xl text-xs font-medium p-3 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all resize-none bg-white shadow-sm"
                                        ></textarea>
                                        <p v-if="handoverForm.errors.reason" class="text-rose-500 text-[10px] font-bold mt-1">{{ handoverForm.errors.reason }}</p>
                                    </div>

                                    <button 
                                        type="submit"
                                        :disabled="handoverForm.processing"
                                        class="w-full inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white py-3 px-6 rounded-xl text-xs font-black uppercase tracking-widest transition-all shadow-md shadow-blue-600/10 disabled:opacity-50"
                                    >
                                        <span>{{ handoverForm.processing ? 'Mentransfer Tugas...' : 'Konfirmasi Alihkan Tugas' }}</span>
                                    </button>
                                </form>
                            </div>

                            <div v-if="!showHandoverForm" class="bg-emerald-50/40 border border-emerald-200/70 p-6 rounded-2xl shadow-inner">
                                <div class="flex items-center gap-2 border-b border-emerald-100 pb-3 mb-4">
                                    <span class="relative flex h-2 w-2">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                                    </span>
                                    <h3 class="font-black text-emerald-900 text-xs uppercase tracking-wider">Formulir Laporan Hasil Perbaikan</h3>
                                </div>
                                
                                <div class="space-y-4">
                                    <div>
                                        <label class="text-[10px] font-black text-slate-400 uppercase mb-2 block tracking-widest">Catatan Penanganan Masalah</label>
                                        <textarea 
                                            v-model="completeForm.repair_note" 
                                            rows="4" 
                                            placeholder="Tuliskan secara ringkas langkah resolusi teknis yang Anda terapkan di lapangan..."
                                            class="w-full border border-slate-200 rounded-xl text-xs font-medium p-3 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all resize-none bg-white shadow-sm"
                                        ></textarea>
                                        <p v-if="completeForm.errors.repair_note" class="text-rose-500 text-[10px] font-bold mt-1">{{ completeForm.errors.repair_note }}</p>
                                    </div>
                                    
                                    <div>
                                        <label class="text-[10px] font-black text-slate-400 uppercase mb-2 block tracking-widest">Dokumentasi Bukti Lapangan (Opsional)</label>
                                        <div class="relative w-full border border-dashed border-slate-200 bg-white rounded-xl p-3 hover:bg-emerald-50/10 transition-colors flex items-center">
                                            <input 
                                                type="file" 
                                                @change="handleFileChange" 
                                                class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border file:border-emerald-200 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition-all cursor-pointer" 
                                            />
                                        </div>
                                    </div>

                                    <button 
                                        @click="submitComplete" 
                                        :disabled="completeForm.processing"
                                        class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white py-3.5 px-6 rounded-xl text-xs font-black uppercase tracking-widest transition-all shadow-md shadow-emerald-600/10 hover:shadow-emerald-600/20 disabled:opacity-50"
                                    >
                                        <CheckCircle2 class="w-4 h-4" />
                                        <span>{{ completeForm.processing ? 'Menyimpan Hasil...' : 'Kirim & Tandai Selesai' }}</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div v-else-if="ticket.status === 'Selesai'" class="bg-blue-50/60 border border-blue-200/60 p-6 rounded-2xl text-center shadow-inner">
                            <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-3">
                                <CheckCircle2 class="w-5 h-5" />
                            </div>
                            <p class="text-blue-800 font-black text-xs uppercase tracking-widest">Pekerjaan Rampung</p>
                            <p class="text-slate-400 text-xs mt-1 font-medium">Laporan penanganan sedang menunggu proses penandatanganan/konfirmasi oleh pihak pelapor (Client).</p>
                        </div>
                    </div>

                    <div class="mt-8">
                        <div class="flex items-center gap-2 mb-4 border-b border-slate-100 pb-2">
                            <Clock class="w-4 h-4 text-slate-400" />
                            <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Riwayat Jejak Log Progress</h3>
                        </div>
                        <TicketTimeline :histories="histories" />
                    </div>
                </div>

                <div class="bg-slate-50/80 px-6 py-4 border-t border-slate-100 flex justify-end">
                    <Link 
                        href="/teknisi/tickets" 
                        class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-slate-800 bg-white border border-slate-200/60 px-5 py-2.5 rounded-xl transition-all shadow-sm"
                    >
                        <ArrowLeft class="w-3.5 h-3.5" />
                        Kembali ke Antrean
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>