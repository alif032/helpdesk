<script setup lang="ts">
import { ref, onUnmounted, watch } from 'vue'; 
import { Ticket } from '../Index.vue'; 

const props = defineProps<{ isOpen: boolean; ticket: Ticket | null; }>();
const emit = defineEmits(['close']);

const timerText = ref('00:00:00');
const statusSlaText = ref('PRIORITAS: NORMAL');
const badgeColorClass = ref('bg-emerald-500 text-white');

let countdownInterval: any = null;

const formatIndonesianDate = (dateString: string | undefined | null) => {
    if (!dateString) return '-'; 
    return new Date(dateString).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
};       

const formatFullDeadline = (dateString: string | undefined) => {
    if (!dateString) return '-'; 
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }) + 
           ', ' + date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }).replace('.', ':') + ' WIB'; 
};

const startTimer = () => {
    if (countdownInterval) clearInterval(countdownInterval); 
    const updateCountdown = () => {
        const status = props.ticket?.status?.toLowerCase();
        const now = new Date().getTime();

        // --- TAMBAHAN: CEK APAKAH SUDAH ADA TEKNISI ---
        // Jika belum ada teknisi, tampilkan status menunggu dan hentikan fungsi
        if (!(props.ticket as any)?.technician_id) {
            timerText.value = '00:00:00';
            statusSlaText.value = 'MENUNGGU TEKNISI';
            badgeColorClass.value = 'bg-slate-400 text-white';
            return; // Fungsi berhenti di sini, timer tidak akan jalan
        }

        // 1. KONDISI KONFIRMASI (Auto-Close)
        if (status?.includes('waiting') || status?.includes('konfirmasi')) {
            const updatedAt = new Date((props.ticket as any)?.updated_at || now).getTime();
            // Ambil dari data tiket atau default 24
            const hoursLimit = (props.ticket as any)?.sla_config?.auto_close_days ?? 24;
            const deadline = updatedAt + (hoursLimit * 60 * 60 * 1000); 
            const distance = deadline - now;

            if (distance <= 0) {
                timerText.value = '00:00:00';
                statusSlaText.value = 'MENUNGGU AUTO-CLOSE';
            } else {
                const h = Math.floor(distance / 3600000);
                const m = Math.floor((distance % 3600000) / 60000);
                const s = Math.floor((distance % 60000) / 1000);
                timerText.value = `${h.toString().padStart(2,'0')}:${m.toString().padStart(2,'0')}:${s.toString().padStart(2,'0')}`;
                statusSlaText.value = 'MENUNGGU KONFIRMASI CLIENT';
            }
            badgeColorClass.value = 'bg-amber-500 text-white';
            return; 
        }

        // 2. KONDISI SELESAI
        if (status === 'selesai' || status === 'closed') {
            timerText.value = 'DONE';
            statusSlaText.value = 'TIKET SELESAI';
            badgeColorClass.value = 'bg-emerald-500 text-white';
            return;
        }

        // 3. KONDISI SLA PENGERJAAN
        const targetWaktuMentah = (props.ticket as any)?.sla_deadline || (props.ticket as any)?.deadline;
        if (!targetWaktuMentah) return;

        const distance = new Date(targetWaktuMentah).getTime() - now;
        const h = Math.floor(Math.abs(distance) / 3600000);
        const m = Math.floor((Math.abs(distance) % 3600000) / 60000);
        const s = Math.floor((Math.abs(distance) % 60000) / 1000);

        timerText.value = (distance < 0 ? '-' : '') + `${h.toString().padStart(2,'0')}:${m.toString().padStart(2,'0')}:${s.toString().padStart(2,'0')}`;
        statusSlaText.value = distance < 0 ? 'STATUS SLA: OVERDUE' : 'PRIORITAS: ' + (props.ticket?.priority?.toUpperCase() || 'MEDIUM');
        badgeColorClass.value = distance < 0 ? 'bg-red-600 text-white animate-pulse' : 'bg-emerald-500 text-white';
    };
    updateCountdown(); 
    countdownInterval = setInterval(updateCountdown, 1000); 
};

watch(() => props.isOpen, (newVal) => { if (newVal) startTimer(); else clearInterval(countdownInterval); });
onUnmounted(() => clearInterval(countdownInterval));
</script>

<template>
    <div v-if="isOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="$emit('close')"></div>
        <div class="relative bg-white rounded-2xl w-full max-w-md p-6 space-y-4">
            <!-- STATUS BADGE -->
            <div :class="badgeColorClass" class="w-full py-2 px-4 rounded-xl text-xs font-black">{{ statusSlaText }}</div>

            <!-- MENAMPILKAN FUNGSI TANGGAL MASUK DARI TICKET -->
            <div class="space-y-1">
                <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Tanggal Masuk</label>
                <div class="w-full px-4 py-2.5 bg-slate-50 border border-slate-100 rounded-xl text-xs text-slate-700 font-bold">
                {{ formatIndonesianDate(ticket?.created_at || '') }}                 
            </div>

            <!-- WAKTU DEADLINE PENGERJAAN TICKET SESUAI DENGAN SLA PRIORITAS -->
            <div class="bg-amber-400 rounded-2xl p-6 text-center text-slate-900 shadow-md relative overflow-hidden">
                <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-white/10 rounded-full"></div> 
                <div :class="statusSlaText.includes('OVERDUE') ? 'bg-red-500' : 'bg-amber-400'" 
                    class="rounded-2xl p-6 text-center text-slate-900 transition-colors duration-500">
                    <h1 class="text-4xl font-mono font-black">{{ timerText }}</h1>
                </div>
                
                <p class="text-[10px] font-bold uppercase tracking-widest opacity-75 mt-1">
                    Jam : Menit : Detik
                </p>
                
                <div class="mt-4 inline-block bg-white/20 backdrop-blur-sm px-4 py-1 rounded-full text-[11px] font-black uppercase tracking-wider">
                    Sisa Waktu Kerja
                </div>
            </div>

            <!-- UNTUK INFORMASI DEADLINE TICKET TERSEBUT YANG ANNTINYA AKAN BERUBAH MENJADI SELESAI -->
            <p class="text-center text-[11px] font-medium text-slate-400">
                Deadline Pasti: <span class="text-slate-700 font-bold">{{ (ticket as any)?.technician_id ? formatFullDeadline((ticket as any)?.sla_deadline || (ticket as any)?.deadline) : '-' }}</span>
            </p>

            <!-- BERFUNGSI SEBAGAI TOMBOL ACTION  -->
            <button @click="$emit('close')" class="w-full mt-2 py-3 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition-all active:scale-[0.99]">
                Saya Mengerti
            </button>
        </div>
     </div>
    </div>
</template>