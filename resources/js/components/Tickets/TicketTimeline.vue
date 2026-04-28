<script setup>
defineProps({ histories: Array });
</script>

<template>
    <div class="mt-8">
        <h3 class="font-bold text-2xl mb-6 text-slate-900">Progres Pengerjaan</h3>
        
        <div class="space-y-8">
            <div v-for="log in histories" :key="log.id" class="flex gap-6 items-start">
                <div class="mt-1.5 w-4 h-4 bg-green-400 rounded-full shrink-0 shadow-[0_0_8px_rgba(74,222,128,0.7)]"></div>
                
                <div class="flex-1">
                    <p class="font-bold text-slate-800 text-[14px]">{{ log.created_at }}</p>
                    <p class="text-slate-600 text-[14px]">{{ log.status_label || log.status }}</p>
                    
                    <div v-if="log.note" class="mt-2 flex items-start gap-2 bg-yellow-50 p-2.5 rounded border border-yellow-200 text-[12px] max-w-lg">
                        <span class="text-yellow-600 font-bold">ⓘ</span>
                        <p class="text-slate-700 italic">
                            <span class="font-bold">{{ log.status === 'Pending' ? 'Alasan di pending:' : 'Perbaikan:' }}</span> 
                            {{ log.note }}
                        </p>
                    </div>

                    <div v-if="log.image" class="mt-4 w-44 border-2 border-dashed border-slate-400 p-1 rounded bg-white shadow-sm">
                        <img :src="`/storage/${log.image}`" class="w-full h-auto rounded">
                        <p class="text-[9px] text-center mt-1 text-slate-500 font-bold italic uppercase">Gambar Foto Dari Tim Teknis</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>