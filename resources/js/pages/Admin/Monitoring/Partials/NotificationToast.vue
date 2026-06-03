<script setup lang="ts">
import { ref } from 'vue';

defineProps<{ 
  notifications: { id: string | number, tickets: any[] }[] 
}>();

const isVisible = ref(true); 
const showDropdown = ref(false);
</script>

<template>
  <div class="fixed top-24 right-6 z-[100]">
    
    <button v-if="!isVisible && notifications.length > 0" 
            @click="isVisible = true"
            class="group relative flex items-center justify-center w-12 h-12 bg-white border border-red-200 rounded-full shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
      <span class="text-xl animate-pulse">⚠️</span>
      <span class="absolute -top-1 -right-1 bg-red-600 text-white text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full border-2 border-white">
        {{ notifications[0]?.tickets.length || 0 }}
      </span>
    </button>

    <div v-else-if="isVisible && notifications.length > 0" 
         class="bg-white shadow-2xl rounded-xl w-80 border border-slate-100 overflow-hidden animate-in slide-in-from-right-5 fade-in duration-300">
      
      <div class="bg-gradient-to-r from-red-50 to-white px-4 py-3 border-b border-red-100 flex justify-between items-center">
        <div class="flex items-center gap-2">
          <span class="text-red-600">⚠️</span>
          <p class="text-[10px] font-black text-red-600 uppercase tracking-widest">Peringatan SLA</p>
        </div>
        <button @click="isVisible = false" class="text-slate-400 hover:text-red-600 transition-colors">
          ✕
        </button>
      </div>

      <div class="p-4">
        <p class="text-sm font-bold text-slate-800">
          {{ notifications[0]?.tickets.length || 0 }} Tiket Overdue Terdeteksi
        </p>
        
        <button @click="showDropdown = !showDropdown" 
                class="mt-2 text-[10px] font-bold text-blue-600 hover:text-blue-700 transition-colors uppercase tracking-wider underline underline-offset-4">
          {{ showDropdown ? 'Sembunyikan Detail' : 'Lihat Detail Tiket' }}
        </button>

        <div v-if="showDropdown" class="mt-4 pt-3 border-t border-slate-100 max-h-60 overflow-y-auto pr-1 custom-scrollbar">
          <div v-for="t in notifications[0]?.tickets" :key="t.id" 
               class="p-3 mb-2 bg-slate-50 hover:bg-slate-100 rounded-lg border border-slate-200 flex justify-between items-center transition-colors">
            <span class="text-xs font-mono font-bold text-slate-700">{{ t.no_tiket }}</span>
            <span class="text-[9px] bg-red-100 text-red-600 px-2 py-0.5 rounded-full font-bold">OVERDUE</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
/* Opsional: Scrollbar yang lebih rapi */
.custom-scrollbar::-webkit-scrollbar { width: 4px; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
</style>