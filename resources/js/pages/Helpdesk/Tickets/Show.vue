<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'; // <-- Tetap pakai layout asli kamu
import { Head, Link, useForm } from '@inertiajs/vue3';
import TicketInfoCard from '@/components/Tickets/TicketInfoCard.vue';
import TicketTimeline from '@/components/Tickets/TicketTimeline.vue';
import TicketStatusBadge from '@/components/Tickets/TicketStatusBadge.vue'; // <-- 1. Import badge terpusat
import { UploadCloud, FileUp, X } from 'lucide-vue-next';

// 1. Definisikan tipe data props dengan TypeScript yang jelas
const props = defineProps<{
    ticket: any;
    histories: any[];
}>();

// 2. Beri tahu useForm kalau attachment bisa berupa File atau null
const attachmentForm = useForm<{
    attachment: File | null;
}>({
    attachment: null,
});

// 3. Pindahkan logika ambil file ke fungsi tersendiri agar aman dari error '$event.target null'
const handleFileChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target && target.files && target.files.length > 0) {
        attachmentForm.attachment = target.files[0];
    }
};

const submitAttachment = () => {
    // Memastikan props.ticket ada nilainya sebelum eksekusi url
    if (!props.ticket?.id) return;

    attachmentForm.post(`/helpdesk/tickets/${props.ticket.id}/upload-attachment`, {
        preserveScroll: true,
        onSuccess: () => {
            attachmentForm.reset();
        },
    });
};
</script>

<template>
    <Head title="Detail Tiket" />

    <AppLayout>
        <div class="max-w-3xl mx-auto bg-white p-10 border-2 border-sky-400 rounded-lg shadow-lg relative my-8 min-h-50">
            
            <div class="flex justify-between items-center border-b-2 border-slate-800 pb-3 mb-8">
                <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Detail Tiket</h1>
                
                <TicketStatusBadge :status="ticket?.status" />
            </div>

            <TicketInfoCard :ticket="ticket">
                <template #attachment-action>
                    <div class="flex flex-col gap-2 w-52">
                        <input 
                            type="file" 
                            @change="handleFileChange" 
                            id="file-up" 
                            class="hidden" 
                        />
                        
                        <label for="file-up" class="inline-flex items-center justify-center gap-1.5 bg-gray-400 text-white text-[11px] py-1.5 px-4 rounded text-center cursor-pointer font-bold uppercase shadow-sm hover:bg-gray-500 transition-all">
                            <UploadCloud class="w-3.5 h-3.5" />
                            <span class="truncate max-w-35">
                                {{ attachmentForm.attachment ? attachmentForm.attachment.name : 'Choose File' }}
                            </span>
                        </label>

                        <button 
                            v-if="attachmentForm.attachment" 
                            @click="submitAttachment" 
                            :disabled="attachmentForm.processing"
                            class="inline-flex items-center justify-center gap-1.5 bg-blue-500 text-white text-[11px] py-1.5 px-4 rounded font-bold uppercase shadow-sm hover:bg-blue-600 transition-all"
                        >
                            <FileUp class="w-3.5 h-3.5" />
                            <span>{{ attachmentForm.processing ? 'Mengunggah...' : 'Unggah Sekarang' }}</span>
                        </button>
                    </div>
                </template>
            </TicketInfoCard>

            <div class="mt-8"></div>

            <TicketTimeline :histories="histories" />

            <p class="text-[10px] text-slate-400 mt-14 italic max-w-lg leading-relaxed">
                *Tiket ini diinput melalui jalur internal manual (Helpdesk). Progress pembaruan status dikelola sepenuhnya oleh tim teknis lapangan terkait.
            </p>

            <div class="absolute bottom-10 right-10">
                <Link href="/helpdesk/tickets" class="inline-flex items-center gap-1.5 bg-gray-400 text-slate-800 font-bold px-10 py-2.5 rounded shadow-md hover:bg-gray-500 hover:text-white transition-all text-sm uppercase">
                    <X class="w-4 h-4" />
                    Tutup
                </Link>
            </div>
        </div>
    </AppLayout>
</template>