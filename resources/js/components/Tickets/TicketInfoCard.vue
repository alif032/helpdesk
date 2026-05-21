<script setup lang="ts">
import { FileText, Building2, Layers, Info, Calendar, Image, Download, Eye } from 'lucide-vue-next'

const props = defineProps<{
    ticket: any;
}>();

const viewImage = (path: string) => window.open(`/storage/${path}`, '_blank');

const downloadImage = (path: string, name: string) => {
    const link = document.createElement('a');
    link.href = `/storage/${path}`;
    link.download = name || 'lampiran-pelapor';
    link.click();
};

// Helper format tanggal lokal Indonesia
const formatDate = (dateString: string) => {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'long',
        year: 'numeric'
    }) + ' • ' + date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
}
</script>

<template>
    <div class="w-full rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        
        <div class="bg-slate-50/70 border-b border-slate-100 p-4 px-6 flex items-center gap-2">
            <FileText class="w-4 h-4 text-blue-600" />
            <span class="text-xs font-black text-slate-700 uppercase tracking-widest">Detail Berkas Aduan</span>
        </div>

        <div class="p-6 px-8 space-y-4 text-xs text-slate-600">
            <div class="grid grid-cols-1 sm:grid-cols-[160px_1fr] gap-1 items-center py-1 border-b border-slate-50">
                <span class="font-bold text-slate-400 uppercase tracking-wider text-[10px]">No. Tiket</span>
                <span class="font-mono font-bold text-blue-600 bg-blue-50/60 border border-blue-100 px-2.5 py-0.5 rounded-md w-max">{{ ticket.no_tiket }}</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-[160px_1fr] gap-1 items-center py-1 border-b border-slate-50">
                <span class="font-bold text-slate-400 uppercase tracking-wider text-[10px]">Instansi / OPD</span>
                <span class="font-semibold text-slate-700 flex items-center gap-1.5"><Building2 class="w-3.5 h-3.5 text-slate-400" /> {{ ticket.opd?.name || '-' }}</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-[160px_1fr] gap-1 items-center py-1 border-b border-slate-50">
                <span class="font-bold text-slate-400 uppercase tracking-wider text-[10px]">Kategori / Sub</span>
                <span class="font-semibold text-slate-700 flex items-center gap-1.5"><Layers class="w-3.5 h-3.5 text-slate-400" /> {{ ticket.subcategory?.name || '-' }}</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-[160px_1fr] gap-1 items-center py-1 border-b border-slate-50">
                <span class="font-bold text-slate-400 uppercase tracking-wider text-[10px]">Sumber Aduan</span>
                <span class="font-semibold text-slate-700 flex items-center gap-1.5">
                    <Info class="w-3.5 h-3.5 text-slate-400" />
                    <span>{{ ticket.source_information?.name || 'Mekanisme Otomatis' }} <span class="text-[10px] text-slate-400">({{ ticket.source }})</span></span>
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-[160px_1fr] gap-1 items-center py-1 border-b border-slate-50">
                <span class="font-bold text-slate-400 uppercase tracking-wider text-[10px]">Tanggal Lapor</span>
                <span class="font-medium text-slate-700 flex items-center gap-1.5 tabular-nums"><Calendar class="w-3.5 h-3.5 text-slate-400" /> {{ formatDate(ticket.created_at) }}</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-[160px_1fr] gap-1 items-start py-1 border-b border-slate-50">
                <span class="font-bold text-slate-400 uppercase tracking-wider text-[10px] pt-0.5">Judul Laporan</span>
                <span class="font-bold text-slate-900 text-sm tracking-tight">{{ ticket.title }}</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-[160px_1fr] gap-1 items-start py-1">
                <span class="font-bold text-slate-400 uppercase tracking-wider text-[10px] pt-0.5">Deskripsi Masalah</span>
                <span class="font-medium text-slate-600 leading-relaxed whitespace-pre-line bg-slate-50 p-3 rounded-xl border border-slate-200/60 block">{{ ticket.description }}</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-[160px_1fr] gap-1 items-start pt-3 border-t border-slate-100">
                <span class="font-bold text-slate-400 uppercase tracking-wider text-[10px] pt-1">Lampiran Bukti</span>
                <div class="w-full">
                    <div v-if="ticket.attachment" class="flex flex-wrap gap-2">
                        <button
                            type="button"
                            @click="viewImage(ticket.attachment)"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2 text-[10px] font-black text-slate-600 uppercase tracking-wider shadow-sm transition-all hover:bg-slate-50 hover:text-blue-600"
                        >
                            <Eye class="w-3.5 h-3.5" /> Lihat Foto
                        </button>
                        <button
                            type="button"
                            @click="downloadImage(ticket.attachment, `Laporan-${ticket.no_tiket}`)"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-slate-800 px-4 py-2 text-[10px] font-black text-white uppercase tracking-wider shadow-sm transition-all hover:bg-slate-900"
                        >
                            <Download class="w-3.5 h-3.5" /> Unduh
                        </button>
                    </div>

                    <div v-else class="w-full">
                        <slot name="attachment-action" />
                        <div
                            v-if="!$slots['attachment-action']"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200/80 bg-slate-50 p-3 px-4 text-[10px] font-bold text-slate-400 uppercase tracking-wider"
                        >
                            <Image class="w-3.5 h-3.5 text-slate-300" /> Lampiran Gambar Kosong
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>