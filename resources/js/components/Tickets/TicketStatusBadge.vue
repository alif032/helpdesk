<script setup>
defineProps({ status: String });
</script>

<template>
  <span :class="{
      'bg-blue-600': status === 'Baru',
      'bg-lime-400 text-slate-900': status === 'Proses',
      'bg-yellow-500': status === 'Pending',
      'bg-orange-500': status === 'Menunggu Konfirmasi',
      'bg-emerald-500 text-white': status === 'Selesai'
  }" class="text-white px-8 py-1.5 rounded-full font-bold shadow-md text-sm transition-colors uppercase">
      {{ status }}
  </span>
</template>