<script setup>
import { usePage } from '@inertiajs/vue3';

const props = defineProps({
    ticket: Object
});

const auth = usePage().props.auth;

const viewImage = (path) => window.open(`/storage/${path}`, '_blank');

const downloadImage = (path, name) => {
    const link = document.createElement('a');
    link.href = `/storage/${path}`;
    link.download = name || 'lampiran-pelapor';
    link.click();
};
</script>

<template>
    <div class="bg-slate-200/70 rounded-lg p-8 border border-slate-300">
        <div class="space-y-2.5 text-sm text-slate-800">
            <div class="grid grid-cols-[140px_1fr] gap-x-2">
                <span class="font-bold">No Tiket:</span> <span>{{ ticket.no_tiket }}</span>
            </div>
            <div class="grid grid-cols-[140px_1fr] gap-x-2">
                <span class="font-bold">Opd:</span> <span>{{ ticket.opd?.name || '-' }}</span>
            </div>
            <div class="grid grid-cols-[140px_1fr] gap-x-2 text-slate-900">
                <span class="font-bold">Judul Laporan:</span> <span>{{ ticket.title }}</span>
            </div>
            <div class="grid grid-cols-[140px_1fr] gap-x-2">
                <span class="font-bold">Deskripsi Laporan:</span> <span>{{ ticket.description }}</span>
            </div>
            <div class="grid grid-cols-[140px_1fr] gap-x-2">
                <span class="font-bold">Tanggal Lapor:</span> <span>{{ ticket.created_at }}</span>
            </div>

            <div class="grid grid-cols-[140px_1fr] gap-x-2 mt-4 items-start">
                <span class="font-bold pt-1">Lampiran Laporan:</span>
                <div class="w-full">
                    <!-- Tombol Lihat/Unduh Lampiran Pelapor -->
                    <div v-if="ticket.attachment" class="flex flex-wrap gap-2">
                        <button 
                            @click="viewImage(ticket.attachment)"
                            class="bg-white border border-slate-400 text-slate-700 text-[10px] py-1.5 px-4 rounded font-bold uppercase shadow-sm hover:bg-slate-50 transition-all flex items-center gap-2"
                        >
                            👁️ Lihat Foto Pelapor
                        </button>
                        <button 
                            @click="downloadImage(ticket.attachment, `Laporan-${ticket.no_tiket}`)"
                            class="bg-slate-700 text-white text-[10px] py-1.5 px-4 rounded font-bold uppercase shadow-sm hover:bg-slate-800 transition-all flex items-center gap-2"
                        >
                            📥 Unduh
                        </button>
                    </div>

                    <div v-else-if="auth.user.role === 'Client'" class="flex flex-col gap-2 w-52">
                        <input type="file" id="file-input" class="hidden" @change="$emit('fileSelected', $event)">
                        <label for="file-input" class="bg-gray-400 text-white text-[11px] py-1.5 px-4 rounded text-center cursor-pointer font-bold uppercase shadow-sm">
                            Choose File
                        </label>
                        <button @click="$emit('upload')" class="bg-blue-500 text-white text-[11px] py-1.5 px-4 rounded font-bold uppercase shadow-sm hover:bg-blue-600 transition-all">
                            Tambah Lampiran
                        </button>
                    </div>

                    <div v-else class="bg-slate-300 text-slate-500 text-[9px] p-4 rounded text-center font-bold uppercase italic border border-slate-400 w-52 text-wrap">
                        Lampiran Gambar Foto Pelapor Kosong
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>