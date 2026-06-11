<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import TicketStatusBadge from '@/components/Tickets/TicketStatusBadge.vue';
import TicketInfoCard from '@/components/Tickets/TicketInfoCard.vue';
import TicketTimeline from '@/components/Tickets/TicketTimeline.vue';

const props = defineProps({
    ticket: Object,
    histories: Array
});

// Form untuk upload lampiran susulan
const attachmentForm = useForm({
    attachment: null,
});

const submitAttachment = () => {
    attachmentForm.post(`/client/tickets/${props.ticket.id}/upload-attachment`, {
        preserveScroll: true,
        forceFormData: true, // <-- PERBAIKAN UTAMA: Memaksa kirim data biner (file) ke Laravel
        onSuccess: () => {
            attachmentForm.reset();
            alert('Lampiran berhasil diunggah!');
        },
        onError: (errors) => {
            console.error('Gagal mengunggah lampiran:', errors);
            alert('Gagal mengunggah file. Pastikan format sesuai (JPG/PNG/PDF) dan ukuran maks 2MB.');
        }
    });
};

// Form untuk konfirmasi selesai
const confirmForm = useForm({});
const handleConfirm = () => {
    if(confirm('Apakah Anda yakin laporan ini sudah selesai?')) {
        confirmForm.post(`/client/tickets/${props.ticket.id}/confirm`, {
            preserveScroll: true,
            onSuccess: () => {
                alert('Terima kasih! Tiket dinyatakan Selesai.');
            }
        });
    }
};
</script>

<template>
    <Head title="Detail Tiket" />

    <AppLayout>
        <div class="max-w-3xl mx-auto bg-white p-10 border-2 border-sky-400 rounded-lg shadow-lg relative my-8 min-h-200">
            
            <div class="flex justify-between items-center border-b-2 border-slate-800 pb-3 mb-8">
                <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Detail Tiket</h1>
                <TicketStatusBadge :status="ticket.status" />
            </div>

            <TicketInfoCard :ticket="ticket">
                <template #attachment-action>
                    <div class="flex flex-col gap-2 w-52">
                        <input 
                            type="file" 
                            @change="attachmentForm.attachment = $event.target.files[0]" 
                            id="file-up" 
                            class="hidden" 
                            accept="image/*,application/pdf"
                        />
                        
                        <label for="file-up" class="bg-gray-400 text-white text-[11px] py-1.5 px-4 rounded text-center cursor-pointer font-bold uppercase shadow-sm hover:bg-gray-500 transition-all">
                            {{ attachmentForm.attachment ? attachmentForm.attachment.name : 'Choose File' }}
                        </label>

                        <button 
                            v-if="attachmentForm.attachment" 
                            @click="submitAttachment" 
                            :disabled="attachmentForm.processing"
                            class="bg-blue-500 text-white text-[11px] py-1.5 px-4 rounded font-bold uppercase shadow-sm hover:bg-blue-600 transition-all"
                        >
                            {{ attachmentForm.processing ? 'Mengunggah...' : 'Unggah Sekarang' }}
                        </button>
                    </div>
                </template>
            </TicketInfoCard>

            <div v-if="ticket.status.toLowerCase().includes('konfirmasi') || ticket.status === 'waiting_confirmation'" class="mt-6">
                <button @click="handleConfirm" class="bg-green-500 text-white px-8 py-2 rounded-md font-bold shadow-md hover:bg-green-600 transition-all uppercase text-sm">
                    Konfirmasi Selesai
                </button>
                <p class="text-[10px] text-blue-800 mt-2 italic font-medium">
                    *Laporan telah diperbaiki oleh teknisi. Silahkan klik konfirmasi jika kendala sudah benar-benar aman.
                </p>
            </div>

            <TicketTimeline :histories="histories" />

            <p class="text-[10px] text-slate-400 mt-14 italic max-w-lg leading-relaxed">
                *Jika laporan telah selesai dan tidak dikonfirmasi dalam 2x24 jam, Sistem akan mengonfirmasi otomatis.
            </p>

            <div class="absolute bottom-10 right-10">
                <Link href="/client/tickets" class="bg-gray-400 text-slate-800 font-bold px-10 py-2.5 rounded shadow-md hover:bg-gray-500 transition-all text-sm uppercase">
                    Tutup
                </Link>
            </div>
        </div>
    </AppLayout>
</template>