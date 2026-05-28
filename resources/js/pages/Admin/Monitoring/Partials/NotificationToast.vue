<script setup lang="ts">
defineProps<{
    notifications: { id: number, message: string, detail: string }[]
}>();
</script>

<template>
  <div class="fixed top-20 right-5 z-[100] w-80 space-y-3">
    <!-- FUNGSI UNTUK NOTIFICATION CARD -->
    <div v-for="notif in notifications" :key="notif.id" 
         class="bg-white border-l-4 border-red-500 shadow-2xl rounded-lg p-4 animate-in slide-in-from-right-10 duration-300">
      <p class="text-[10px] font-black text-red-600 uppercase tracking-widest">⚠️ Peringatan SLA</p>
      <p class="text-sm font-bold text-slate-800">{{ notif.message }}</p>
      <p class="text-xs text-slate-500 mt-1 font-medium">{{ notif.detail }}</p>
    </div>
  </div>
</template>