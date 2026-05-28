<script setup lang="ts">
// Tambahkan emit agar komponen bisa memberi tahu induk bahwa dia mau ditutup
defineProps<{ notifications: { id: number, message: string, detail: string }[] }>();
defineEmits(['dismiss']);
</script>

<template>
  <div class="fixed top-20 right-5 z-[100] w-80 space-y-3">
    <div v-for="notif in notifications" :key="notif.id" 
         class="bg-white border-l-4 border-red-500 shadow-2xl rounded-lg p-4 flex justify-between items-start animate-in slide-in-from-right-10 duration-300">
      
      <div>
        <p class="text-[10px] font-black text-red-600 uppercase tracking-widest">⚠️ Peringatan SLA</p>
        <p class="text-sm font-bold text-slate-800">{{ notif.message }}</p>
        <p class="text-xs text-slate-500 mt-1 font-medium">{{ notif.detail }}</p>
      </div>

      <button @click="$emit('dismiss', notif.id)" class="text-slate-400 hover:text-red-500 font-bold ml-2">
        OK
      </button>
      
    </div>
  </div>
</template>