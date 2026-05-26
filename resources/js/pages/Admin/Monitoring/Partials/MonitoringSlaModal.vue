<script setup lang="ts">
import { ref, onUnmounted, watch } from 'vue'; 
import { Ticket } from '../Index.vue'; 

const props = defineProps<{
    isOpen: boolean; 
    ticket: Ticket | null;
}>();

const emit = defineEmits(['close']);

const timerText = ref('00:00:00');
const statusSlaText = ref('PRIORITAS: NORMAL');
const badgeColorClass = ref('bg-emerald-500 text-white shadow-emerald-100');

let countdownInterval: any = null;

const formatIndonesianDate = (dateString: string | undefined) => {
    if (!dateString) return '-'; 
    const date = new Date(dateString); 
    return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
};

const formatFullDeadline = (dateString: string | undefined) => {
    if (!dateString) return '-'; 
    const date = new Date(dateString);
    const dateFormatted = date.toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }); 
    const timeFormatted = date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }).replace('.', ':'); 
    return `${dateFormatted}, ${timeFormatted} WIB`; 
};

const startTimer = () => {
    if (countdownInterval) clearInterval(countdownInterval); 

    const statusTiket = props.ticket?.status?.toLowerCase();

    // KONDISI 1: JIKA TIKET SUDAH SELESAI
    if (statusTiket === 'selesai') {
        timerText.value = 'SELESAI'; 
        statusSlaText.value = 'TIKET SELESAI TEPAT WAKTU'; 
        badgeColorClass.value = 'bg-emerald-500 text-white'; 
        return; 
    }

    // KONDISI 2: JIKA TIKET MASIH 'BARU'
    if (statusTiket === 'baru') {
        timerText.value = '-- : -- : --'; 
        statusSlaText.value = 'SLA BELUM BERJALAN (MENUNGGU TEKNISI)'; 
        badgeColorClass.value = 'bg-slate-400 text-white'; 
        return; 
    }

    // KONDISI 3: JIKA TIKET PROSES TAPI BELUM DIAMBIL TEKNISI
    if (!(props.ticket as any)?.technician_id) {
        timerText.value = '-- : -- : --'; 
        statusSlaText.value = 'SLA BELUM BERJALAN (MENUNGGU TEKNISI)'; 
        badgeColorClass.value = 'bg-slate-400 text-white'; 
        return; 
    }

    const targetWaktuMentah = (props.ticket as any)?.sla_deadline || (props.ticket as any)?.deadline;

    if (!targetWaktuMentah) {
        timerText.value = '-- : -- : --'; 
        statusSlaText.value = 'SLA BELUM DIATUR'; 
        badgeColorClass.value = 'bg-slate-400 text-white'; 
        return; 
    }

    const updateCountdown = () => {
        const status = props.ticket?.status?.toLowerCase();

        // PERBAIKAN: HITUNG MUNDUR 24 JAM UNTUK KONFIRMASI
        if (status?.includes('waiting') || status?.includes('konfirmasi')) {
           const updatedAt = new Date((props.ticket as any)?.updated_at || new Date()).getTime();
            const deadline = updatedAt + (24 * 60 * 60 * 1000); 
            const now = new Date().getTime();
            const distance = deadline - now;

            if (distance <= 0) {
                timerText.value = '00:00:00';
            } else {
                const hours = Math.floor(distance / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                timerText.value = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            }

            statusSlaText.value = 'MENUNGGU KONFIRMASI CLIENT';
            badgeColorClass.value = 'bg-amber-500 text-white';
            return; // Interval tetap berjalan
        }

        // JIKA SELESAI -> HENTIKAN TIMER
        if (status === 'selesai') {
            if (countdownInterval) clearInterval(countdownInterval);
            timerText.value = 'DONE';
            statusSlaText.value = 'TIKET SELESAI';
            badgeColorClass.value = 'bg-emerald-500 text-white';
            return;
        }

        const now = new Date().getTime(); 
        const target = new Date(targetWaktuMentah).getTime(); 
        const distance = target - now;

        if (distance < 0) {
            const overTime = Math.abs(distance);
            const hours = Math.floor(overTime / (1000 * 60 * 60)); 
            const minutes = Math.floor((overTime % (1000 * 60 * 60)) / (1000 * 60)); 
            const seconds = Math.floor((overTime % (1000 * 60)) / 1000); 

            timerText.value = `-${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            statusSlaText.value = 'STATUS SLA: OVERDUE'; 
            badgeColorClass.value = 'bg-red-600 text-white animate-pulse'; 
            return;
        }

        const hours = Math.floor(distance / (1000 * 60 * 60)); 
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60)); 
        const seconds = Math.floor((distance % (1000 * 60)) / 1000); 

        timerText.value = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

        const priority = props.ticket?.priority?.toLowerCase() || 'medium';
        if (priority === 'urgent') { statusSlaText.value = 'PRIORITAS TIKET: URGENT'; badgeColorClass.value = 'bg-red-600 text-white'; }
        else if (priority === 'high') { statusSlaText.value = 'PRIORITAS TIKET: HIGH'; badgeColorClass.value = 'bg-red-500 text-white'; }
        else if (priority === 'low') { statusSlaText.value = 'PRIORITAS TIKET: LOW'; badgeColorClass.value = 'bg-orange-400 text-white'; }
        else { statusSlaText.value = 'PRIORITAS TIKET: MEDIUM'; badgeColorClass.value = 'bg-green-500 text-white'; }
    };

    updateCountdown(); 
    countdownInterval = setInterval(updateCountdown, 1000); 
};

watch(() => props.isOpen, (newVal) => {
    if (newVal) startTimer(); 
    else if (countdownInterval) clearInterval(countdownInterval); 
});

onUnmounted(() => {
    if (countdownInterval) clearInterval(countdownInterval); 
});
</script>

<template>
    <div v-if="isOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="$emit('close')"></div>
        
        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden animate-in zoom-in duration-200 p-6 space-y-4">
            
            <div :class="badgeColorClass" class="w-full py-2 px-4 rounded-xl text-xs font-black tracking-wide flex items-center gap-2 shadow-sm transition-colors duration-300">
                <span>⚠️</span> {{ statusSlaText }}
            </div>

            <div class="space-y-1">
                <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Tanggal Masuk</label>
                <div class="w-full px-4 py-2.5 bg-slate-50 border border-slate-100 rounded-xl text-xs text-slate-700 font-bold">
                    {{ formatIndonesianDate(ticket?.created_at) }} </div>
            </div>

            <div class="bg-amber-400 rounded-2xl p-6 text-center text-slate-900 shadow-md relative overflow-hidden">
                <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-white/10 rounded-full"></div> <h1 class="text-4xl font-mono font-black tracking-widest">
                    {{ timerText }}
                </h1>
                
                <p class="text-[10px] font-bold uppercase tracking-widest opacity-75 mt-1">
                    Jam : Menit : Detik
                </p>
                
                <div class="mt-4 inline-block bg-white/20 backdrop-blur-sm px-4 py-1 rounded-full text-[11px] font-black uppercase tracking-wider">
                    Sisa Waktu Kerja
                </div>
            </div>

            <p class="text-center text-[11px] font-medium text-slate-400">
                Deadline Pasti: <span class="text-slate-700 font-bold">{{ (ticket as any)?.technician_id ? formatFullDeadline((ticket as any)?.sla_deadline || (ticket as any)?.deadline) : '-' }}</span>
            </p>

            <button @click="$emit('close')" class="w-full mt-2 py-3 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition-all active:scale-[0.99]">
                Saya Mengerti
            </button>
        </div>
    </div>
</template>