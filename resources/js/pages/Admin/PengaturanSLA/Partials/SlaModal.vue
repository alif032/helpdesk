<script setup>

//Konfigurasi tampilan Modal
defineProps(['show', 'title', 'message', 'icon', 'iconClass']);

//Fungsi menutup modal
defineEmits(['close']);
</script>

<template>
    <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
        <div class="bg-white rounded-lg p-6 w-80 text-center shadow-xl">

            <!-- Menampilkan susunan konten utama berupa teks judul tebal, serta paragraf deskripsi -->
            <div :class="iconClass" class="text-4xl mb-3">{{ icon }}</div>
            <h3 class="text-slate-800 font-bold mb-2">{{ title }}</h3>
            <p class="text-slate-600 text-xs mb-6">{{ message }}</p>

            <!-- Fungsi Tombol Aksi -->
            <div class="flex justify-center gap-3">
                <slot name="footer">
                    <button @click="$emit('close')" class="bg-blue-600 text-white px-8 py-1.5 rounded text-xs font-bold w-full">Oke</button>
                </slot>
            </div>
        </div>
    </div>
</template>