<script setup>
defineProps({ histories: Array });

const viewImage = (path) => window.open(`/storage/${path}`, '_blank');

const downloadImage = (path, status) => {
    const link = document.createElement('a');
    link.href = `/storage/${path}`;
    link.download = `Bukti-${status}`;
    link.click();
};
</script>

<template>
    <div class="mt-8">
        <h3 class="font-bold text-2xl mb-6 text-slate-900">Progres Pengerjaan</h3>
        
        <div class="space-y-8 border-l-2 border-slate-100 ml-2 pl-6">
            <div v-for="log in histories" :key="log.id" class="relative">
                <!-- Dot Indicator -->
                <div class="absolute -left-[33px] mt-1.5 w-4 h-4 bg-emerald-400 rounded-full border-4 border-white shadow-sm"></div>
                
                <div class="flex-1">
                    <p class="font-bold text-slate-800 text-[14px]">{{ log.created_at }}</p>
                    <p class="text-slate-600 text-[13px] font-medium">{{ log.status_label || log.status }}</p>
                    
                    <div v-if="log.note" class="mt-2 flex items-start gap-2 bg-amber-50 p-3 rounded-lg border border-amber-100 text-[12px] max-w-lg">
                        <span class="text-amber-600">ⓘ</span>
                        <p class="text-slate-700 italic">
                            <span class="font-bold">{{ log.status === 'Pending' ? 'Alasan:' : 'Catatan:' }}</span> 
                            {{ log.note }}
                        </p>
                    </div>

                    <!-- Tombol Lihat Bukti Teknisi (Hanya jika ada image di log) -->
                    <div v-if="log.image" class="mt-4 flex gap-2">
                        <button 
                            @click="viewImage(log.image)"
                            class="bg-white border border-blue-200 text-blue-600 text-[10px] px-3 py-1.5 rounded font-bold uppercase hover:bg-blue-50 transition-all flex items-center gap-2"
                        >
                            👁️ Lihat Bukti Perbaikan
                        </button>
                        <button 
                            @click="downloadImage(log.image, log.status)"
                            class="bg-slate-100 border border-slate-300 text-[10px] px-3 py-1.5 rounded font-bold uppercase hover:bg-slate-200 transition-all"
                        >
                            📥 Unduh Bukti
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>