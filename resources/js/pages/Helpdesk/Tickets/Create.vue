<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { useForm, Head } from '@inertiajs/vue3';

const props = defineProps({
    opds: Array,
    subcategories: Array
});

const form = useForm({
    opd_id: '',
    source: 'WhatsApp',
    title: '',
    subcategory_id: '',
    description: '',
    attachment: null
});

const submit = () => {
    form.post(route('helpdesk.tickets.store'));
};
</script>

<template>
    <Head title="Input Laporan Baru" />
    <AppLayout>
        <div class="max-w-3xl mx-auto p-6">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
                <h2 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-2">
                    <span class="w-2 h-6 bg-indigo-600 rounded-full"></span>
                    Input Laporan Internal Kominfo
                </h2>

                <form @submit.prevent="submit" class="space-y-5">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5 ml-1">Instansi Pelapor (OPD)</label>
                            <select v-model="form.opd_id" class="w-full border-slate-200 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                                <option value="">Pilih OPD...</option>
                                <option v-for="opd in opds" :key="opd.id" :value="opd.id">{{ opd.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5 ml-1">Sumber Laporan</label>
                            <select v-model="form.source" class="w-full border-slate-200 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                                <option value="WhatsApp text-green-600 font-bold">WhatsApp</option>
                                <option value="Surat">Surat Resmi</option>
                                <option value="Telepon">Telepon</option>
                                <option value="Email">Email</option>
                                <option value="Lisan">Lisan / Datang Langsung</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5 ml-1">Judul Kendala</label>
                        <input v-model="form.title" type="text" placeholder="Contoh: Website OPD Tidak Bisa Diakses" class="w-full border-slate-200 rounded-lg text-sm focus:ring-indigo-500" required />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5 ml-1">Kategori Layanan</label>
                        <select v-model="form.subcategory_id" class="w-full border-slate-200 rounded-lg text-sm focus:ring-indigo-500" required>
                            <option value="">Pilih Kategori...</option>
                            <option v-for="sub in subcategories" :key="sub.id" :value="sub.id">
                                {{ sub.category?.name }} - {{ sub.name }}
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5 ml-1">Detail Deskripsi</label>
                        <textarea v-model="form.description" rows="4" class="w-full border-slate-200 rounded-lg text-sm focus:ring-indigo-500" placeholder="Jelaskan detail laporan di sini..." required></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5 ml-1">Lampiran (Opsional)</label>
                        <input type="file" @input="form.attachment = $event.target.files[0]" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200" />
                    </div>

                    <div class="pt-4 flex gap-3">
                        <button type="submit" :disabled="form.processing" class="flex-1 bg-indigo-600 text-white py-2.5 rounded-lg font-bold text-sm hover:bg-indigo-700 transition-all disabled:opacity-50">
                            Simpan Laporan
                        </button>
                        <Link :href="route('helpdesk.tickets.index')" class="px-6 py-2.5 bg-slate-100 text-slate-600 rounded-lg font-bold text-sm hover:bg-slate-200">
                            Batal
                        </Link>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>