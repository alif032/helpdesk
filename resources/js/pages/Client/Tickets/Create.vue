<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'
import { Head, useForm } from '@inertiajs/vue3'

const props = defineProps<{
    auth_user: any; 
    subcategories: any[];
}>()

const form = useForm({
    subcategory_id: '',
    title: '',
    description: '',
    attachment: null as File | null,
})

const submit = () => {
    form.post('/client/tickets', { 
        forceFormData: true,
    })
}
</script>

<template>
    <Head title="Buat Laporan" />
    <AppLayout>
        <div class="p-8 max-w-4xl">
            <h1 class="text-2xl font-bold mb-6">Buat Laporan</h1>
            
            <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                <form @submit.prevent="submit" class="space-y-5">
                    <div>
                        <label class="block font-medium mb-1 text-gray-700">Nama Pelapor / Instansi</label>
                        <input 
                            type="text" 
                            :value="auth_user?.opd?.name || 'Data OPD Tidak Terdeteksi'" 
                            readonly 
                            class="w-full bg-gray-100 border border-gray-300 rounded-md p-2.5 text-gray-500 cursor-not-allowed" 
                        />
                    </div>

                    <div>
                        <label class="block font-medium mb-1 text-gray-700">Sub Kategori</label>
                        <select v-model="form.subcategory_id" required class="w-full border border-gray-300 rounded-md p-2.5 outline-none focus:border-blue-500">
                            <option value="" disabled>Pilih Kategori Kendala</option>
                            <option v-for="sub in subcategories" :key="sub.id" :value="sub.id">
                                {{ sub.name }}
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-medium mb-1 text-gray-700">Judul Aduan</label>
                        <input 
                            type="text" 
                            v-model="form.title" 
                            placeholder="Contoh: Aplikasi Absensi Tidak Bisa Login" 
                            required 
                            class="w-full border border-gray-300 rounded-md p-2.5 outline-none focus:border-blue-500" 
                        />
                    </div>

                    <div>
                        <label class="block font-medium mb-1 text-gray-700">Deskripsi Masalah</label>
                        <textarea 
                            v-model="form.description" 
                            rows="5" 
                            placeholder="Jelaskan secara detail kendala yang dialami..." 
                            required 
                            class="w-full border border-gray-300 rounded-md p-2.5 outline-none focus:border-blue-500"
                        ></textarea>
                    </div>

                    <div>
                        <label class="block font-medium mb-1 text-gray-700">Lampiran Bukti (Opsional)</label>
                        <input 
                            type="file" 
                            @input="form.attachment = ($event.target as HTMLInputElement).files?.[0] || null" 
                            class="w-full border border-gray-300 rounded-md p-2 text-sm file:mr-4 file:py-2 file:px-4 file:border-0 file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200" 
                        />
                    </div>

                    <div class="pt-2">
                        <button 
                            type="submit" 
                            :disabled="form.processing" 
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-8 rounded-md transition-all disabled:opacity-50"
                        >
                            {{ form.processing ? 'Sedang Mengirim...' : 'Kirim Laporan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>