<script setup>
import { Clock, Eye, Download, AlertCircle } from 'lucide-vue-next'

defineProps({ histories: Array });

const viewImage = (path) => window.open(`/storage/${path}`, '_blank');

const downloadImage = (path, status) => {
    const link = document.createElement('a');
    link.href = `/storage/${path}`;
    link.download = `Bukti-${status}`;
    link.click();
};

// Helper format tanggal lokal Indonesia
const formatDate = (dateString) => {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    }) + ' • ' + date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
}
</script>

<template>
    <div class="mt-8 bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
        
        <div class="flex items-center gap-2 mb-6 pb-4 border-b border-slate-100">
            <Clock class="w-5 h-5 text-blue-600" />
            <h3 class="font-black text-sm text-slate-800 uppercase tracking-wider">Progres Pengerjaan & Riwayat</h3>
        </div>
        
        <div class="space-y-6 border-l border-slate-200/80 ml-3 pl-6 relative">
            <div v-for="log in histories" :key="log.id" class="relative group">
                
                <div class="absolute -left-7.5 top-1 w-2.5 h-2.5 bg-emerald-500 rounded-full ring-4 ring-emerald-50 shadow-sm transition-transform group-hover:scale-110"></div>
                
                <div class="flex-1 space-y-1">
                    <span class="block font-mono font-bold text-[11px] text-slate-400 tabular-nums bg-slate-50 border border-slate-100 px-2 py-0.5 rounded-md w-max">
                        {{ formatDate(log.created_at) }}
                    </span>
                    
                    <p class="text-xs font-bold text-slate-800 tracking-tight">
                        {{ log.status_label || log.status }}
                    </p>
                    
                    <div v-if="log.note" class="mt-2 flex items-start gap-2 bg-amber-50/60 p-3 rounded-xl border border-amber-100/70 text-xs max-w-lg shadow-inner">
                        <AlertCircle class="w-3.5 h-3.5 text-amber-600 mt-0.5 shrink-0" />
                        <p class="text-slate-700">
                            <span class="font-black uppercase text-[9px] tracking-wider block text-amber-800 mb-0.5">
                                {{ log.status === 'Pending' ? 'Alasan Penundaan:' : 'Catatan:' }}
                            </span> 
                            <span class="italic font-medium">{{ log.note }}</span>
                        </p>
                    </div>

                    <div v-if="log.image" class="mt-3 flex flex-wrap gap-2">
                        <button 
                            type="button"
                            @click="viewImage(log.image)"
                            class="bg-white border border-slate-200 text-slate-600 text-[10px] px-3 py-1.5 rounded-xl font-black uppercase tracking-wider hover:bg-slate-50 hover:text-blue-600 transition-all flex items-center gap-1.5 shadow-sm"
                        >
                            <Eye class="w-3.5 h-3.5 text-slate-400" /> Lihat Bukti Perbaikan
                        </button>
                        <button 
                            type="button"
                            @click="downloadImage(log.image, log.status)"
                            class="bg-slate-800 text-white text-[10px] px-3 py-1.5 rounded-xl font-black uppercase tracking-wider hover:bg-slate-900 transition-all flex items-center gap-1.5 shadow-sm"
                        >
                            <Download class="w-3.5 h-3.5" /> Unduh Bukti
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>