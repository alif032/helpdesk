<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'
import { Head, useForm, Link, router } from '@inertiajs/vue3'
import { ref, watch } from 'vue'
import TicketStatusBadge from '@/components/Tickets/TicketStatusBadge.vue' 
import { 
    Plus, X, Clock, AlertCircle, FileText, Building2, 
    Layers, Radio, Eye, Search, Filter, CheckCircle2, AlertTriangle 
} from 'lucide-vue-next'

const props = defineProps<{
    activeTickets: any[];
    subcategories: any[];
    opds: any[];
    sources: any[];
    filters?: {
        search?: string;
        subcategory_id?: string;
    };
}>()

const showForm = ref(false)

// State Alert Sukses & Error Ukuran File
const successMessage = ref<string | null>(null)
const fileError = ref<string | null>(null)

// Reaktif Filter State
const search = ref(props.filters?.search || '')
const selectedSubcategory = ref(props.filters?.subcategory_id || '')

// Watcher untuk Filter & Pencarian Otomatis
watch([search, selectedSubcategory], ([newSearch, newSub]) => {
    router.get(
        '/helpdesk/tickets/create',
        { 
            search: newSearch, 
            subcategory_id: newSub 
        },
        { 
            preserveState: true, 
            preserveScroll: true, 
            replace: true 
        }
    )
})

const form = useForm({
    source_information_id: '',
    subcategory_id: '',
    opd_id: '', 
    title: '',
    description: '',
    attachment: null as File | null,
})

// Handler Penanganan Berkas Lampiran
const handleFileUpload = (event: Event) => {
    const target = event.target as HTMLInputElement
    const file = target.files?.[0] || null

    fileError.value = null

    if (file) {
        // Validasi Ukuran File (Max 20MB = 20 * 1024 * 1024 bytes)
        const maxSizeInBytes = 20 * 1024 * 1024
        if (file.size > maxSizeInBytes) {
            fileError.value = 'Ukuran berkas melebihi batas maksimum 20 MB.'
            form.attachment = null
            target.value = '' // Reset nilai input file
            return
        }

        // Validasi Format File
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf']
        if (!allowedTypes.includes(file.type)) {
            fileError.value = 'Format berkas tidak diizinkan. Gunakan JPG, PNG, atau PDF.'
            form.attachment = null
            target.value = ''
            return
        }

        form.attachment = file
    } else {
        form.attachment = null
    }
}

const submit = () => {
    if (fileError.value) return;

    form.post('/helpdesk/tickets', { 
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            form.reset()
            showForm.value = false
            // Tampilkan Notifikasi Alert Sukses
            successMessage.value = 'Tiket aduan manual berhasil dibuat dan ditambahkan ke daftar aktif!'
            
            // Otomatis hilangkan notifikasi setelah 6 detik
            setTimeout(() => {
                successMessage.value = null
            }, 6000)
        },
    })
}

// Helper penanggalan rapi & seragam
const formatDate = (dateString: string) => {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    }) + ' • ' + date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
}
</script>

<template>
    <Head title="Manajemen Tiket" />
    
    <AppLayout :breadcrumbs="[]">
        <div class="p-6 space-y-6 bg-slate-50/60 min-h-screen w-full">
            
            <!-- ALERT NOTIFIKASI BERHASIL INPUT DATA -->
            <div 
                v-if="successMessage" 
                class="flex items-center justify-between p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl shadow-sm animate-in fade-in slide-in-from-top-3 duration-300"
            >
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-emerald-100 text-emerald-600 rounded-xl">
                        <CheckCircle2 class="w-5 h-5" />
                    </div>
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider">Registrasi Berhasil</h4>
                        <p class="text-xs font-medium text-emerald-700 mt-0.5">{{ successMessage }}</p>
                    </div>
                </div>
                <button 
                    @click="successMessage = null" 
                    class="p-1.5 text-emerald-500 hover:text-emerald-700 hover:bg-emerald-100 rounded-lg transition-colors"
                >
                    <X class="w-4 h-4" />
                </button>
            </div>

            <!-- Header Section -->
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 bg-white p-6 rounded-2xl border border-slate-200/50 shadow-sm">
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight uppercase">Manajemen Laporan</h1>
                    <p class="text-slate-500 text-xs font-medium mt-0.5">Pusat pencatatan aduan manual (offline) serta pengawasan berkas tiket aktif.</p>
                </div>
                
                <button 
                    @click="showForm = !showForm"
                    class="flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider transition-all shadow-md self-start sm:self-auto"
                    :class="showForm 
                        ? 'bg-slate-100 text-slate-600 hover:bg-slate-200 border border-slate-200' 
                        : 'bg-blue-600 text-white hover:bg-blue-700 shadow-blue-500/10 hover:shadow-blue-500/20'"
                >
                    <component :is="showForm ? X : Plus" class="w-4 h-4" />
                    {{ showForm ? 'Batal / Kembali' : '+ Buat Tiket Baru' }}
                </button>
            </div>

            <!-- TABEL DAFTAR TIKET AKTIF -->
            <div v-if="!showForm" class="bg-white rounded-2xl border border-slate-200/60 shadow-sm overflow-hidden animate-in fade-in duration-200">
                
                <!-- Header Tabel & Baris Pencarian/Filter -->
                <div class="p-4 border-b border-slate-100 bg-slate-50/50 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-center gap-2">
                        <Clock class="w-4 h-4 text-amber-500 animate-pulse" />
                        <span class="text-xs font-black text-slate-700 uppercase tracking-widest">Daftar Tiket Aktif</span>
                        <span class="ml-2 bg-slate-200/60 text-slate-700 font-bold text-[10px] px-2 py-0.5 rounded-full">{{ activeTickets.length }} Berkas</span>
                    </div>

                    <!-- Form Input Pencarian & Filter Kategori -->
                    <div class="flex flex-col sm:flex-row items-center gap-2.5 w-full md:w-auto">
                        <div class="relative w-full sm:w-64">
                            <Search class="w-3.5 h-3.5 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                            <input 
                                v-model="search" 
                                type="text" 
                                placeholder="Cari No. Tiket / Judul..." 
                                class="w-full pl-9 pr-3 py-1.5 bg-white border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all"
                            />
                        </div>

                        <div class="relative w-full sm:w-48">
                            <Filter class="w-3.5 h-3.5 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                            <select 
                                v-model="selectedSubcategory" 
                                class="w-full pl-9 pr-3 py-1.5 bg-white border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all appearance-none cursor-pointer"
                            >
                                <option value="">Semua Kategori</option>
                                <option v-for="sub in subcategories" :key="sub.id" :value="sub.id">{{ sub.name }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50/70 text-[10px] font-bold uppercase text-slate-400 tracking-widest border-b border-slate-100">
                            <tr>
                                <th class="px-6 py-4 w-40">Nomor Tiket</th>
                                <th class="px-6 py-4">Informasi Aduan</th>
                                <th class="px-6 py-4">Instansi Pelapor</th>
                                <th class="px-6 py-4">Waktu Masuk</th>
                                <th class="px-6 py-4 text-center w-36">Status</th>
                                <th class="px-6 py-4 text-right w-24">Aksi</th>
                            </tr>
                        </thead>
                        
                        <tbody class="divide-y divide-slate-100 text-sm">
                            <tr v-for="ticket in activeTickets" :key="ticket.id" class="hover:bg-blue-50/10 transition-colors group">
                                <td class="px-6 py-4">
                                    <span class="font-mono font-bold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-lg border border-blue-100 block w-max text-xs">
                                        {{ ticket.no_tiket }}
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-800 tracking-tight line-clamp-1 group-hover:text-blue-600 transition-colors">{{ ticket.title }}</div>
                                    <div class="flex items-center gap-1 text-[10px] text-slate-400 font-medium mt-0.5">
                                        <Layers class="w-3 h-3 text-slate-300" />
                                        <span>{{ ticket.subcategory?.name || 'Uncategorized' }}</span>
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-1.5 font-semibold text-slate-600 text-xs">
                                        <Building2 class="w-3.5 h-3.5 text-slate-400 shrink-0" />
                                        <span class="line-clamp-1">{{ ticket.opd?.name || '-' }}</span>
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-xs text-slate-500 font-medium tabular-nums">
                                    {{ formatDate(ticket.created_at) }}
                                </td>

                                <td class="px-6 py-4 text-center">
                                    <div class="inline-block scale-95 origin-center">
                                        <TicketStatusBadge :status="ticket.status" />
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <Link 
                                        :href="`/helpdesk/tickets/${ticket.id}`" 
                                        class="text-slate-400 hover:text-blue-600 hover:bg-blue-50 border border-transparent hover:border-blue-100 p-2 rounded-xl inline-flex items-center justify-center transition-all shadow-sm bg-slate-50/50"
                                    >
                                        <Eye class="w-4 h-4" />
                                    </Link>
                                </td>
                            </tr>

                            <tr v-if="activeTickets.length === 0">
                                <td colspan="6" class="p-20 text-center">
                                    <div class="flex flex-col items-center max-w-sm mx-auto">
                                        <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mb-3">
                                            <AlertCircle class="w-6 h-6" />
                                        </div>
                                        <h3 class="text-slate-700 font-bold text-xs uppercase tracking-wider">Antrean Bersih / Tidak Ditemukan</h3>
                                        <p class="text-slate-400 text-xs mt-1">Tidak ada laporan aktif yang sesuai dengan pencarian Anda.</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- FORM REGISTRASI ADUAN MANUAL -->
            <div v-else class="flex justify-center w-full animate-in zoom-in-95 duration-200">
                <div class="w-full max-w-3xl bg-white border border-slate-200 rounded-2xl shadow-xl shadow-slate-200/40 overflow-hidden">
                    
                    <div class="flex items-center gap-3 p-6 bg-slate-50/50 border-b border-slate-100">
                        <div class="p-2.5 bg-blue-50 rounded-xl border border-blue-100">
                            <FileText class="w-5 h-5 text-blue-600" />
                        </div>
                        <div>
                            <h2 class="text-sm font-black text-slate-800 uppercase tracking-wide">Form Registrasi Aduan Manual</h2>
                            <p class="text-[11px] text-slate-400 font-medium">Pastikan seluruh data pelapor luring (offline) telah divalidasi dengan benar.</p>
                        </div>
                    </div>
                    
                    <form @submit.prevent="submit" class="p-8 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 flex items-center gap-1.5">
                                    <Radio class="w-3.5 h-3.5 text-blue-500" /> Media / Sumber Aduan
                                </label>
                                <select v-model="form.source_information_id" required class="w-full border border-slate-200 bg-slate-50/30 rounded-xl p-3 text-xs font-medium focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all cursor-pointer">
                                    <option value="" disabled>Pilih Media Komunikasi...</option>
                                    <option v-for="source in sources" :key="source.id" :value="source.id">{{ source.name }}</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 flex items-center gap-1.5">
                                    <Building2 class="w-3.5 h-3.5 text-blue-500" /> Instansi Asal Pelapor (OPD)
                                </label>
                                <select v-model="form.opd_id" required class="w-full border border-slate-200 bg-slate-50/30 rounded-xl p-3 text-xs font-medium focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all cursor-pointer">
                                    <option value="" disabled>Pilih Organisasi Perangkat Daerah...</option>
                                    <option v-for="opd in opds" :key="opd.id" :value="opd.id">{{ opd.name }}</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 flex items-center gap-1.5">
                                <Layers class="w-3.5 h-3.5 text-blue-500" /> Kategori Kendala / Layanan
                            </label>
                            <select v-model="form.subcategory_id" required class="w-full border border-slate-200 bg-slate-50/30 rounded-xl p-3 text-xs font-medium focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all cursor-pointer">
                                <option value="" disabled>Tentukan klasifikasi masalah...</option>
                                <option v-for="sub in subcategories" :key="sub.id" :value="sub.id">{{ sub.name }}</option>
                            </select>
                        </div>

                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Judul Ringkas Aduan</label>
                            <input type="text" v-model="form.title" placeholder="Misal: Kendala Sinkronisasi Single Sign-On Kominfo" required class="w-full border border-slate-200 bg-slate-50/30 rounded-xl p-3 text-xs font-medium focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all" />
                        </div>

                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Deskripsi Kronologi Masalah</label>
                            <textarea v-model="form.description" rows="5" placeholder="Tuliskan rincian kendala, dampak kerusakan, atau pesan kesalahan yang muncul secara spesifik..." required class="w-full border border-slate-200 bg-slate-50/30 rounded-xl p-3 text-xs font-medium focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all resize-none shadow-inner"></textarea>
                        </div>

                        <!-- INPUT FILE LAMPIRAN DENGAN INFORMASI FORMAT & UKURAN MAKSIMAL -->
                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-200/60 space-y-2">
                            <div class="flex items-center justify-between">
                                <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest">
                                    Lampiran Bukti / Berkas Pendukung <span class="text-slate-400 font-normal">(Opsional)</span>
                                </label>
                                <!-- Informasi Format & Ukuran Maksimal -->
                                <span class="text-[10px] font-semibold text-slate-400">
                                    Format: <span class="text-slate-600 font-bold">JPG, PNG, PDF</span> • Maks: <span class="text-slate-600 font-bold">20 MB</span>
                                </span>
                            </div>
                            
                            <input 
                                type="file" 
                                accept=".jpg,.jpeg,.png,.pdf"
                                @change="handleFileUpload" 
                                class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border file:border-blue-200 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all cursor-pointer" 
                            />

                            <!-- Pesan Error Validasi Ukuran/Format File Client-side -->
                            <div v-if="fileError" class="flex items-center gap-1.5 text-xs text-rose-600 font-semibold pt-1">
                                <AlertTriangle class="w-3.5 h-3.5 shrink-0" />
                                <span>{{ fileError }}</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                            <button 
                                type="submit"
                                :disabled="form.processing || !!fileError" 
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 px-6 rounded-xl text-xs uppercase tracking-wider transition-all disabled:opacity-50 shadow-md shadow-blue-500/10 hover:shadow-blue-500/20"
                            >
                                {{ form.processing ? 'Sedang Memproses Registrasi...' : 'Daftarkan Tiket Aduan' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </AppLayout>
</template>