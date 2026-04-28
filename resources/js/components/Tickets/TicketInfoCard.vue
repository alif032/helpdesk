<script setup>
import { usePage } from '@inertiajs/vue3';

const props = defineProps({
    ticket: Object
});

const auth = usePage().props.auth;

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
            <div class="grid grid-cols-[140px_1fr] gap-x-2">
                <span class="font-bold">Kategori:</span> <span>{{ ticket.team?.name || '-' }}</span>
            </div>
            <div class="grid grid-cols-[140px_1fr] gap-x-2">
                <span class="font-bold">Sub Kategori:</span> <span>{{ ticket.subcategory?.name || '-' }}</span>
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
                <div class="w-52">
                    <div v-if="ticket.attachment" class="border-2 border-dashed border-slate-400 p-1 rounded bg-white overflow-hidden">
                        <img :src="`/storage/${ticket.attachment}`" class="w-full h-auto rounded" alt="Lampiran Pelapor">
                    </div>

                    <div v-else-if="auth.user.role === 'Client'" class="flex flex-col gap-2">
                        <input type="file" id="file-input" class="hidden" @change="$emit('fileSelected', $event)">
                        <label for="file-input" class="bg-gray-400 text-white text-[11px] py-1.5 px-4 rounded text-center cursor-pointer font-bold uppercase shadow-sm">
                            Choose File
                        </label>
                        <button @click="$emit('upload')" class="bg-blue-500 text-white text-[11px] py-1.5 px-4 rounded font-bold uppercase shadow-sm hover:bg-blue-600 transition-all">
                            Tambah Lampiran
                        </button>
                    </div>

                    <div v-else class="bg-slate-300 text-slate-500 text-[9px] p-4 rounded text-center font-bold uppercase italic border border-slate-400">
                        Lampiran Gambar Foto Pelapor Kosong
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>