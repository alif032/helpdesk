<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Send, Paperclip, AlertCircle } from 'lucide-vue-next';

const props = defineProps<{
    subcategories: any[];
    opds: any[];
}>();

const form = useForm({
    source: 'WhatsApp',
    title: '',
    description: '',
    subcategory_id: '',
    opd_id: '',
    attachment: null as File | null,
});

const submit = () => {
    form.post('/helpdesk/tickets', {
        forceFormData: true,
        onSuccess: () => form.reset(),
    });
};

const breadcrumbs = [
    { title: 'Dashboard', href: '/helpdesk/dashboard' },
    { title: 'Input Laporan', href: '/helpdesk/tickets/create' },
];
</script>

<template>
    <Head title="Input Laporan" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 max-w-4xl mx-auto space-y-6">
            <div class="bg-indigo-900 rounded-2xl p-6 text-white flex items-center justify-between shadow-xl shadow-indigo-100">
                <div>
                    <h2 class="text-xl font-bold">Input Aduan Manual</h2>
                    <p class="text-indigo-200 text-xs">Gunakan form ini untuk memasukkan aduan yang diterima melalui jalur offline/pesan.</p>
                </div>
                <AlertCircle :size="40" class="opacity-20" />
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm">
                <form @submit.prevent="submit" class="p-8 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-xs font-black uppercase text-slate-500">Sumber Informasi</label>
                            <select v-model="form.source" class="w-full border-slate-200 rounded-xl text-sm font-medium focus:ring-indigo-500">
                                <option>WhatsApp</option>
                                <option>Surat</option>
                                <option>Telepon</option>
                                <option>Lisan</option>
                                <option>Email</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-black uppercase text-slate-500">Asal OPD Pelapor</label>
                            <select v-model="form.opd_id" class="w-full border-slate-200 rounded-xl text-sm font-medium focus:ring-indigo-500" required>
                                <option value="" disabled>Pilih OPD</option>
                                <option v-for="opd in opds" :key="opd.id" :value="opd.id">{{ opd.name }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-black uppercase text-slate-500">Judul Masalah / Kendala</label>
                        <input v-model="form.title" type="text" class="w-full border-slate-200 rounded-xl text-sm focus:ring-indigo-500" placeholder="Misal: Internet di Ruang Bidang A Terputus" required>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-black uppercase text-slate-500">Kategori Layanan</label>
                        <select v-model="form.subcategory_id" class="w-full border-slate-200 rounded-xl text-sm font-medium focus:ring-indigo-500" required>
                            <option value="" disabled>Pilih Layanan Spesifik</option>
                            <option v-for="sub in subcategories" :key="sub.id" :value="sub.id">
                                {{ sub.name }} ({{ sub.team?.name }})
                            </option>
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-black uppercase text-slate-500">Deskripsi Detail</label>
                        <textarea v-model="form.description" rows="5" class="w-full border-slate-200 rounded-xl text-sm italic focus:ring-indigo-500" placeholder="Jelaskan kronologi kendala secara lengkap..."></textarea>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-black uppercase text-slate-500">Lampiran (Foto/Dokumen)</label>
                        <div class="flex items-center justify-center w-full">
                            <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-slate-200 border-dashed rounded-xl cursor-pointer bg-slate-50 hover:bg-slate-100 transition-all">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <Paperclip class="w-8 h-8 text-slate-400 mb-2" />
                                    <p class="text-xs text-slate-500"><span class="font-bold">Klik untuk upload</span> atau drag and drop</p>
                                </div>
                                <input type="file" class="hidden" @input="form.attachment = ($event.target as HTMLInputElement).files?.[0] || null" />
                            </label>
                        </div>
                        <p v-if="form.attachment" class="text-[10px] font-bold text-indigo-600">Terpilih: {{ form.attachment.name }}</p>
                    </div>

                    <div class="flex justify-end pt-4">
                        <button type="submit" :disabled="form.processing" class="bg-indigo-600 text-white px-10 py-3 rounded-xl font-bold flex items-center gap-2 hover:bg-indigo-700 shadow-lg shadow-indigo-100 transition-all">
                            <Send :size="18" /> Kirim Laporan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>