<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { watch, computed, ref, onMounted, onUnmounted } from 'vue';
import { router } from '@inertiajs/vue3';

// Definisikan Interface
export interface Ticket {
    id: number;
    no_tiket: string;
    deadline: string | null; 
    status: string;
    priority: string;
    created_at: string;
    source?: string;
    user?: { opd?: { name: string } };
    subcategory?: { name: string, team?: { name: string } };
    description?: string;
    histories?: any[];
    attachment?: string;
}

const props = defineProps<{
    isOpen: boolean;
    ticket: Ticket | null;
}>();


const emit = defineEmits(['close']);

// FUNGSI TAMBAHAN: Dibutuhkan untuk memformat angka jadi 00:00:00
const format = (ms: number) => {
    const totalSeconds = Math.floor(ms / 1000);
    const h = Math.floor(totalSeconds / 3600);
    const m = Math.floor((totalSeconds % 3600) / 60);
    const s = totalSeconds % 60;
    return `${String(h).padStart(2, '0')} : ${String(m).padStart(2, '0')} : ${String(s).padStart(2, '0')}`;
};

const getStatusClass = (status: string | undefined) => {
    const s = status?.toLowerCase() || '';
    if (s === 'baru') return 'bg-blue-600';
    if (s === 'proses' || s === 'diproses') return 'bg-green-500';
    if (s === 'selesai') return 'bg-amber-400';
    return 'bg-gray-400';
};

const formatTime = (dateString: string | undefined) => {
    if (!dateString) return '00 : 00';
    const date = new Date(dateString);
    return date.toLocaleTimeString('id-ID', {
        hour: '2-digit', 
        minute: '2-digit',
        hour12: false 
    }).replace('.', ' : ');
};

const delegateForm = useForm({
    user_id: null,
    priority: 'Medium',
});

watch(() => props.ticket, (newTicket) => {
    if (newTicket) {
        delegateForm.priority = newTicket.priority || 'Medium';
    }
}, { immediate: true });

const submitDelegate = () => {
    if (props.ticket) {
        delegateForm.patch(`/admin/tickets/delegate/${props.ticket.id}`, {
            preserveState: true,
            preserveScroll: true,
           onSuccess: () => {
            emit('close'); 
             router.reload({ only: ['tickets'] });
            }
        });
    }
};

const now = ref(new Date().getTime());
let interval = setInterval(() => {
    now.value = new Date().getTime();
}, 1000);

onUnmounted(() => clearInterval(interval));

const timeRemaining = computed(() => {
   console.log("Nilai Deadline dari props:", props.ticket?.deadline);
    
    if (!props.ticket?.deadline) return '00 : 00 : 00';
    const deadline = new Date(props.ticket.deadline).getTime();
    const distance = deadline - now.value;
    
    return distance <= 0 ? 'OVERDUE' : format(distance);
});

</script>

<template>
    <div v-if="isOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="p-5">
             <p class="text-sm font-bold">Sisa Waktu SLA: {{ timeRemaining }}</p>
        </div>
    </div>

    <!-- MENAMPILKAN FUNGSI MODAL IS-OPEN -->
    <div v-if="isOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" @click="$emit('close')"></div>
        
        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden animate-in zoom-in duration-200">
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-white">
                <h2 class="text-lg font-bold text-slate-800 underline decoration-sky-500 decoration-2 underline-offset-4">
                    Detail Tiket - {{ ticket?.no_tiket }}
                </h2>
                <span :class="getStatusClass(ticket?.status)" class="px-4 py-1.5 rounded-lg text-[10px] font-black text-white uppercase shadow-sm">
                    {{ ticket?.status || 'Baru' }}
                </span>
            </div>

            <!-- Bagian Konten Utama Modal (Bisa di-scroll vertikal jika teks melebihi 70% tinggi layar) -->
            <div class="p-6 space-y-6 overflow-y-auto max-h-[70vh]">
                <section>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Informasi Tiket</p>
                    <div class="grid grid-cols-1 gap-y-2 text-xs">
                        <div class="flex"><span class="w-28 text-slate-500 font-medium">No. Tiket</span><span class="text-slate-800 font-bold">: {{ ticket?.no_tiket }}</span></div>
                        <div class="flex"><span class="w-28 text-slate-500 font-medium">Sumber Aduan</span><span class="text-slate-800 font-bold">: {{ ticket?.source || 'WhatsApp' }}</span></div>
                        <div class="flex">
                            <span class="w-28 text-slate-500 font-medium">OPD</span>
                            <span class="text-slate-800 font-bold">
                                : {{ (ticket && ticket.user && ticket.user.opd) ? ticket.user.opd.name : '-' }}
                            </span>
                        </div>
                        <!-- Menampilkan tanggal dibuat yang diformat ke format Indonesia (DD - MM - YYYY) -->
                        <div class="flex">
                            <span class="w-28 text-slate-500 font-medium">Tanggal</span>
                            <span class="text-slate-800 font-bold">
                                : {{ ticket?.created_at ? new Date(ticket.created_at).toLocaleDateString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric' }).replace(/\//g, ' - ') : '-' }}
                            </span>
                        </div>
                    </div>
                </section>

                <!-- Menampilkan klasifikasi kategori dan prioritas -->
                <section>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Kategori</p>
                    <div class="grid grid-cols-1 gap-y-2 text-xs border-t border-slate-100 pt-3">
                        <div class="flex">
                            <span class="w-28 text-slate-500 font-medium">Sub-kategori</span>
                            <span class="text-slate-800 font-bold">: {{ ticket?.subcategory?.name || '-' }}</span>
                        </div>
                        <div class="flex">
                            <span class="w-28 text-slate-500 font-medium">Kategori</span>
                            <span class="text-slate-800 font-bold">: {{ ticket?.subcategory?.team?.name || '-' }}</span>
                        </div>
                        <div class="flex">
                            <span class="w-28 text-slate-500 font-medium">Prioritas</span>
                            <span v-if="ticket?.status?.toLowerCase() === 'baru'" class="text-amber-600 font-bold italic text-[11px]">
                                : Menunggu Validasi Katim
                            </span>
                            <span v-else class="text-slate-800 font-bold uppercase">
                                : {{ ticket?.priority }}
                            </span>
                        </div>
                    </div>
                </section>

                <!-- Menampilkan isi teks uraian deskripsi masalah -->
                <section>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Deskripsi</p>
                    <div class="bg-slate-50 p-4 rounded-xl text-xs text-slate-600 leading-relaxed border border-slate-100 italic">
                        "{{ ticket?.description || 'Tidak ada deskripsi' }}"
                    </div>
                </section>

                <!-- Menampilkan Log Riwayat Perjalanan Status (Timeline Progress) -->
                <section>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Progress Ticket</p>
                    <div class="space-y-0 border-t border-slate-100 pt-4 relative">
                        <div class="absolute left-1 top-4 bottom-0 w-0.5 bg-slate-200"></div>

                        <template v-if="ticket">
                            <div v-for="(log, index) in ticket?.histories" :key="log.id" class="relative pl-8 pb-8 group">
                                <div class="absolute left-0 top-1 w-2.5 h-2.5 bg-white rounded-full border-2 border-amber-400 z-10"></div>
                                
                                <div class="flex flex-col gap-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="text-[11px] font-bold bg-amber-100 text-amber-900 px-2 py-0.5 rounded shadow-sm">
                                            [ {{ log.user ? log.user.name : 'Sistem' }} ]
                                        </span>
                                    </div>

                                    <p class="text-[10px] text-slate-500 italic leading-relaxed mb-1">
                                        {{ log.note }}
                                    </p>

                                    <!-- SUB-KONTEN LAMPIRAN - Muncul jika ada file lampiran di log, atau berkas lampiran utama di index pertama -->
                                    <section v-if="log.attachment || log.image || (index === 0 && ticket.attachment)">
                                        <div class="mt-2 mb-2">
                                            <div class="flex items-center justify-between bg-slate-50 p-2 rounded-lg border border-slate-100">
                                                <div class="flex items-center gap-1.5 flex-1 min-w-0">
                                                    <svg class="w-3.5 h-3.5 text-slate-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.414 6.586a6 6 0 108.486 8.486L20.5 13"></path>
                                                    </svg>
                                                    <span class="text-[11px] font-bold text-slate-800 truncate pr-2">
                                                        {{ log.attachment || log.image || ticket.attachment }}
                                                    </span>
                                                </div>
                                                
                                                <div class="flex gap-3 text-[10px] font-medium italic shrink-0">
                                                    <a :href="'/storage/' + (log.attachment || log.image || ticket.attachment)" target="_blank" class="text-slate-500 hover:text-sky-600">
                                                        [ Preview ]
                                                    </a>
                                                    <a :href="'/storage/' + (log.attachment || log.image || ticket.attachment)" :download="log.attachment || log.image || ticket.attachment" class="text-slate-500 hover:text-emerald-600">
                                                        [ Download ]
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </section>

                                    <!-- Menampilkan info jam terjadinya aktivitas perubahan status (Menggunakan fungsi formatTime) -->
                                    <div class="flex items-center gap-2 mt-1">
                                        <div class="flex items-center justify-center w-4 h-4 rounded-full bg-sky-100">
                                            <svg class="w-2.5 h-2.5 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        
                                        <span class="text-[10px] font-black text-slate-700 tracking-wider">
                                            {{ formatTime(log.created_at) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <!-- Kondisi alternatif jika histories kosong / tidak memiliki log aktivitas sama sekali -->
                            <div v-if="ticket.histories && ticket.histories.length === 0" class="text-center py-6 text-[10px] text-slate-400 italic">
                                Belum ada jejak aktivitas untuk tiket ini.
                            </div>
                        </template>
                    </div>
                </section>
            </div>

            <!-- Bagian Bawah (Footer) Modal - Menampung Tombol Aksi Penutup -->
            <div class="p-5 bg-slate-50 border-t border-slate-100 text-center">
                <button @click="$emit('close')" class="w-full py-3 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-50 transition-all shadow-sm active:scale-[0.98]">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</template>