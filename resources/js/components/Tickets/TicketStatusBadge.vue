<script setup>
defineProps({ status: String });
</script>

<template>
  <span :class="{
      'bg-blue-600': status === 'Baru',
      'bg-lime-500 text-slate-900': status === 'Proses',
      'bg-amber-500 text-white': status === 'Pending',
      'bg-orange-500 text-white': status === 'Menunggu Konfirmasi',
      'bg-emerald-600 text-white': status === 'Selesai'
  }" class="text-white px-6 py-1 rounded-full font-bold shadow-sm text-[11px] transition-colors uppercase tracking-wider">
      {{ status }}
  </span>
</template>