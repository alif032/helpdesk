<script setup>
defineProps(['form']);
defineEmits(['submit', 'cancel']);

//Array statis berisi konfigurasi skema input form proses looping pembuatan form input 
const priorities = [
    { label: 'Priority Urgent', model: 'urgent_priority', color: 'text-purple-600', key: 'urg' },
    { label: 'Priority High', model: 'high_priority', color: 'text-red-500', key: 'high' },
    { label: 'Priority Medium', model: 'medium_priority', color: 'text-yellow-500', key: 'med' },
    { label: 'Priority Low', model: 'low_priority', color: 'text-green-500', key: 'low' },
];
</script>

<template>
    <div class="w-full max-w-lg bg-white rounded-lg shadow-sm border border-slate-300 overflow-hidden">
        <div class="bg-blue-600 p-3 text-center">
            <h2 class="text-white font-bold text-base">Pengaturan SLA</h2>
            <p class="text-blue-100 text-[10px]">Atur batas waktu auto-close tiket berdasarkan level prioritas.</p>
        </div>
        
        <!-- Tag form HTML. Modifikator '.prevent' digunakan untuk menghentikan reload halaman bawaan browser saat submit, lalu memancarkan emit 'submit' -->
        <form @submit.prevent="$emit('submit')" class="p-5">
            <div class="space-y-3">
                <h3 class="font-bold text-slate-700 mb-2 text-xs italic">Priority SLA</h3>
                
                <!-- Melakukan perulangan (v-for) untuk otomatis menggambar 4 baris input berdasarkan isi data array -->
                <div v-for="p in priorities" :key="p.key" class="flex items-center gap-3">
                    <div class="flex items-center gap-2 w-32">
                        <span :class="p.color" class="text-xs">◆</span>
                        <label class="text-[11px] text-slate-600 font-semibold">{{ p.label }}</label>
                    </div>
                    <div class="flex flex-1 flex-col">
                        <div class="flex items-center border border-slate-400 rounded">
                            <input v-model="form[p.model]" type="number" class="w-full border-none text-right px-2 py-1 text-xs focus:ring-0">
                            <span class="bg-slate-100 px-2 py-1 text-[10px] border-l border-slate-400 font-bold text-slate-500">Jam</span>
                        </div>
                    </div>
                </div>

                <!-- input tambahan khusus untuk mengatur sistem durasi Auto-Close Tiket -->
                <hr class="my-3 border-dashed border-slate-300">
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

            <!-- Bagian untuk Tombol Button Simpan dan batal  -->
            <div class="mt-6 flex justify-end gap-2">
                <button type="submit" :disabled="form.processing" class="bg-green-500 text-white px-5 py-1 rounded text-[10px] font-bold hover:bg-green-600 disabled:bg-slate-300">
                    {{ form.processing ? 'Sedang Menyimpan...' : 'Simpan Perubahan' }}
                </button>
                <button type="button" @click="$emit('cancel')" class="bg-slate-500 text-white px-5 py-1 rounded text-[10px] font-bold">Batal</button>
            </div>
        </form>
    </div>
</template>