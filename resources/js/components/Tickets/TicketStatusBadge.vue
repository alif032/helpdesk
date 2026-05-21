<script setup>
defineProps({ status: String });

const getStatusStyles = (status) => {
  const styles = {
    'Baru': 'bg-blue-50 text-blue-700 border-blue-200/60',
    'Proses': 'bg-sky-50 text-sky-700 border-sky-200/60',
    'Sedang Dikerjakan': 'bg-sky-50 text-sky-700 border-sky-200/60',
    'Pending': 'bg-amber-50 text-amber-700 border-amber-200/60',
    'Menunggu Konfirmasi': 'bg-purple-50 text-purple-700 border-purple-200/60',
    'Selesai': 'bg-emerald-50 text-emerald-700 border-emerald-200/60'
  };
  return styles[status] || 'bg-slate-50 text-slate-600 border-slate-200';
};
</script>

<template>
  <span 
    :class="getStatusStyles(status)" 
    class="px-3 py-1 rounded-full font-bold border text-[10px] uppercase tracking-wider transition-colors inline-block w-max"
  >
    {{ status }}
  </span>
</template>