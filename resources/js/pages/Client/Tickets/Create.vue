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
        preserveScroll: true,
    })
}
</script>

<template>
    <Head title="Buat Laporan" />
    <AppLayout>
        <div class="min-h-screen py-12 px-4 flex justify-center">
            <div class="w-full max-w-2xl">
                
                <div class="text-center mb-10">
                    <h1 class="text-2xl font-bold text-slate-900">Buat Laporan</h1>
                    <p class="text-slate-500 text-sm mt-2">Silakan isi formulir di bawah ini secara lengkap.</p>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-8 shadow-sm">
                    <form @submit.prevent="submit" class="space-y-6">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pb-6 border-b border-slate-100">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Nama Pelapor</label>
                                <p class="text-sm font-medium text-slate-700">{{ auth_user?.name }}</p>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Instansi / OPD</label>
                                <p class="text-sm font-medium text-slate-700">{{ auth_user?.opd?.name || '-' }}</p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Kategori Kendala</label>
                            <select v-model="form.subcategory_id" required 
                                class="w-full border border-slate-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all">
                                <option value="" disabled>Pilih Kategori...</option>
                                <option v-for="sub in subcategories" :key="sub.id" :value="sub.id">
                                    {{ sub.name }}
                                </option>
                            </select>
                            <div v-if="form.errors.subcategory_id" class="mt-1 text-xs text-red-600 flex items-center gap-1">
                                <AlertCircle class="w-3.5 h-3.5" />
                                <span>{{ form.errors.subcategory_id }}</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Judul Laporan</label>
                            <input 
                                type="text" 
                                v-model="form.title" 
                                placeholder="Apa kendala yang Anda alami?" 
                                required 
                                class="w-full border border-slate-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all" 
                            />
                            <div v-if="form.errors.title" class="mt-1 text-xs text-red-600 flex items-center gap-1">
                                <AlertCircle class="w-3.5 h-3.5" />
                                <span>{{ form.errors.title }}</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi Masalah</label>
                            <textarea 
                                v-model="form.description" 
                                rows="5" 
                                placeholder="Jelaskan secara detail..." 
                                required 
                                class="w-full border border-slate-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all resize-none"
                            ></textarea>
                            <div v-if="form.errors.description" class="mt-1 text-xs text-red-600 flex items-center gap-1">
                                <AlertCircle class="w-3.5 h-3.5" />
                                <span>{{ form.errors.description }}</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Lampiran Bukti (Opsional)</label>
                            <input 
                                type="file" 
                                @input="form.attachment = ($event.target as HTMLInputElement).files?.[0] || null" 
                                accept=".jpg,.jpeg,.png,.pdf"
                                class="w-full text-xs text-slate-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-md file:border-0
                                    file:text-xs file:font-bold
                                    file:bg-slate-100 file:text-slate-600
                                    hover:file:bg-slate-200 cursor-pointer transition-all mb-2" 
                            />
                            
                            <div class="bg-slate-50 p-3 rounded-lg border border-slate-100 text-[11px] text-slate-500 space-y-0.5">
                                <p>• Format berkas yang diizinkan: <span class="font-bold text-slate-700">PNG, JPG, JPEG, atau PDF</span>.</p>
                                <p>• Ukuran maksimum berkas: <span class="font-bold text-slate-700">20 MB</span>.</p>
                            </div>

                            <div v-if="form.errors.attachment" class="mt-1 text-xs text-red-600 flex items-center gap-1">
                                <AlertCircle class="w-3.5 h-3.5" />
                                <span>{{ form.errors.attachment }}</span>
                            </div>
                        </div>

                        <div class="pt-4 text-center">
                            <button 
                                type="submit" 
                                :disabled="form.processing" 
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition-all disabled:opacity-50 shadow-sm"
                            >
                                {{ form.processing ? 'Sedang Mengirim...' : 'Kirim Laporan' }}
                            </button>
                        </div>
                    </form>
                </div>
                
                <p class="text-center text-[10px] text-slate-400 mt-6 uppercase tracking-[0.2em]">Layanan Helpdesk</p>
            </div>
        </div>
    </AppLayout>
</template>