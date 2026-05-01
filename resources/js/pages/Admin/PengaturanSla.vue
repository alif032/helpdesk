<script setup>
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';

const props = defineProps({
    // RIWAYAT PENGATURAN SLA
    slas: Array
});

// KONVERSI MENIT KE JAM UNTUK INPUT
const getInitialValue = (priority) => {
    // Mencari data terbaru berdasarkan prioritas
    const data = props.slas.find(s => s.priority === priority);
    if (!data) return '';
    // Mengembalikan jam (menit / 60)
    return data.resolution_time / 60;
};

const form = useForm({
    urgent_priority: getInitialValue('Urgent'), // Tambahan baru
    high_priority: getInitialValue('High'),
    medium_priority: getInitialValue('Medium'),
    low_priority: getInitialValue('Low'),
    // Mengambil nilai angka saja dari description riwayat terakhir
    auto_close: props.slas.length > 0 ? props.slas[0].auto_close_days : '',
});

const cancelForm = () => {
    form.reset();
};

const submit = () => {
    form.post('/admin/sla', {
        preserveScroll: true,
        onSuccess: () => alert('Berhasil memperbaharui pengaturan SLA!'),
        onError: (err) => console.error(err),
    });
};
</script>

<template>
    <Head title="Pengaturan SLA" />
    <AppLayout>
        <div class="p-6 bg-slate-50 min-h-screen">
            <div class="max-w-5xl flex flex-col items-start gap-8">
                
                <!-- FORM PENGATURAN -->
                <div class="w-full max-w-lg bg-white rounded-lg shadow-sm border border-slate-300 overflow-hidden">
                    <div class="bg-blue-600 p-3 text-center">
                        <h2 class="text-white font-bold text-base">Pengaturan SLA</h2>
                        <p class="text-blue-100 text-[10px]">Atur batas waktu auto-close tiket berdasarkan level prioritas.</p>
                    </div>
                    
                    <form @submit.prevent="submit" class="p-5">
                        <div class="space-y-3">
                            <h3 class="font-bold text-slate-700 mb-2 text-xs italic">Priority SLA</h3>
                            
                            <!-- INPUT URGENT (TAMBAHAN BARU) -->
                            <div class="flex items-center gap-3">
                                <div class="flex items-center gap-2 w-32">
                                    <span class="text-purple-600 text-xs">◆</span>
                                    <label class="text-[11px] text-slate-600 font-semibold">Priority Urgent</label>
                                </div>
                                <div class="flex flex-1 flex-col">
                                    <div class="flex items-center border border-slate-400 rounded">
                                        <input v-model="form.urgent_priority" type="number" class="w-full border-none text-right px-2 py-1 text-xs focus:ring-0">
                                        <span class="bg-slate-100 px-2 py-1 text-[10px] border-l border-slate-400 font-bold text-slate-500">Jam</span>
                                    </div>
                                    <span v-if="form.errors.urgent_priority" class="text-[9px] text-red-500 mt-1">{{ form.errors.urgent_priority }}</span>
                                </div>
                            </div>

                            <!-- INPUT HIGH -->
                            <div class="flex items-center gap-3">
                                <div class="flex items-center gap-2 w-32">
                                    <span class="text-red-500 text-xs">◆</span>
                                    <label class="text-[11px] text-slate-600 font-semibold">Priority High</label>
                                </div>
                                <div class="flex flex-1 flex-col">
                                    <div class="flex items-center border border-slate-400 rounded">
                                        <input v-model="form.high_priority" type="number" class="w-full border-none text-right px-2 py-1 text-xs focus:ring-0">
                                        <span class="bg-slate-100 px-2 py-1 text-[10px] border-l border-slate-400 font-bold text-slate-500">Jam</span>
                                    </div>
                                </div>
                            </div>

                            <!-- INPUT MEDIUM  -->
                            <div class="flex items-center gap-3">
                                <div class="flex items-center gap-2 w-32">
                                    <span class="text-red-500 text-xs">◆</span>
                                    <label class="text-[11px] text-slate-600 font-semibold">Priority Medium</label>
                                </div>
                                <div class="flex flex-1 flex-col">
                                    <div class="flex items-center border border-slate-400 rounded">
                                        <input v-model="form.medium_priority" type="number" class="w-full border-none text-right px-2 py-1 text-xs focus:ring-0">
                                        <span class="bg-slate-100 px-2 py-1 text-[10px] border-l border-slate-400 font-bold text-slate-500">Jam</span>
                                    </div>
                                </div>
                            </div>

                            <!-- INPUT MEDIUM  -->
                             <div class="flex items-center gap-3">
                                <div class="flex items-center gap-2 w-32">
                                    <span class="text-red-500 text-xs">◆</span>
                                    <label class="text-[11px] text-slate-600 font-semibold">Priority Low</label>
                                </div>
                                <div class="flex flex-1 flex-col">
                                    <div class="flex items-center border border-slate-400 rounded">
                                        <input v-model="form.low_priority" type="number" class="w-full border-none text-right px-2 py-1 text-xs focus:ring-0">
                                        <span class="bg-slate-100 px-2 py-1 text-[10px] border-l border-slate-400 font-bold text-slate-500">Jam</span>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-3 border-dashed border-slate-300">

                            <!-- INPUT AUTO CLOSE -->
                            <div class="flex items-start gap-3">
                                <label class="text-[10px] text-slate-600 w-32 leading-tight">Auto-close tiket jika client tidak respon dalam :</label>
                                <div class="flex flex-1 flex-col">
                                    <div class="flex items-center border border-slate-400 rounded">
                                        <input v-model="form.auto_close" type="number" class="w-full border-none text-right px-2 py-1 text-xs focus:ring-0">
                                        <span class="bg-slate-100 px-2 py-1 text-[10px] border-l border-slate-400 font-bold text-slate-500">Jam</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end gap-2">
                            <button type="submit" :disabled="form.processing" class="bg-green-500 text-white px-5 py-1 rounded text-[10px] font-bold hover:bg-green-600 disabled:bg-slate-300">
                                {{ form.processing ? 'Sedang Menyimpan...' : 'Simpan Perubahan' }}
                            </button>
                            <button type="button" @click="cancelForm" class="bg-slate-500 text-white px-5 py-1 rounded text-[10px] font-bold">Batal</button>
                        </div>
                    </form>
                </div>

                <!-- TABEL RIWAYAT (CLEAN & GROUPED) -->
                <div class="w-full max-w-4xl">
                    <h3 class="text-base font-bold text-slate-700 mb-3">Riwayat Pengaturan SLA</h3>
                    <div class="overflow-hidden border border-black rounded-sm shadow-sm">
                        <table class="w-full border-collapse bg-white">
                            <thead class="bg-blue-600 text-white">
                                <tr class="divide-x divide-black border-b border-black">
                                    <th class="px-3 py-2 text-xs font-bold w-12">No</th>
                                    <th class="px-3 py-2 text-xs font-bold">Urgent</th>
                                    <th class="px-3 py-2 text-xs font-bold">High</th>
                                    <th class="px-3 py-2 text-xs font-bold">Medium</th>
                                    <th class="px-3 py-2 text-xs font-bold">Low</th>
                                    <th class="px-3 py-2 text-xs font-bold">Auto-close</th> 
                                    <th class="px-3 py-2 text-xs font-bold">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black text-center text-slate-800 text-[11px]">
                                <!-- Kita hanya butuh menampilkan 1 baris terakhir yang berisi semua nilai -->
                                <tr v-if="slas.length > 0">
                                    <td>1</td>
                                    <td class="text-purple-600 font-bold">{{ slas.find(s => s.priority === 'Urgent')?.resolution_time / 60 || '-' }} Jam</td>
                                    <td class="text-red-600 font-bold">{{ slas.find(s => s.priority === 'High')?.resolution_time / 60 || '-' }} Jam</td>
                                    <td class="text-yellow-600 font-bold">{{ slas.find(s => s.priority === 'Medium')?.resolution_time / 60 || '-' }} Jam</td>
                                    <td class="text-green-600 font-bold">{{ slas.find(s => s.priority === 'Low')?.resolution_time / 60 || '-' }} Jam</td>
                                    <td>{{ slas[0].auto_close_days }} Jam</td>
                                    <td>{{ new Date(slas[0].updated_at).toLocaleDateString('id-ID') }}</td>
                                </tr>
                                <tr v-else>
                                    <td colspan="7" class="py-4 text-slate-400 italic">Belum ada data pengaturan.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>