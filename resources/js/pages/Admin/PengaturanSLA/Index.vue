<script setup>
import { ref, computed } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';
import SlaForm from './Partials/SlaForm.vue';
import SlaHistory from './Partials/SlaHistory.vue';
import SlaModal from './Partials/SlaModal.vue';

const props = defineProps({ slas: Array });
const showSuccessModal = ref(false);
const showCancelModal = ref(false);

const getInitialValue = (priority) => {
    const data = props.slas.find(s => s.priority === priority);
    return data ? data.resolution_time / 60 : '';
};

//Inisialisasi object formulir Inertia dengan membawa data awal hasil olahan fungsi getInitialValue
const form = useForm({
    urgent_priority: getInitialValue('Urgent'),
    high_priority: getInitialValue('High'),
    medium_priority: getInitialValue('Medium'),
    low_priority: getInitialValue('Low'),
    auto_close: props.slas.length > 0 ? props.slas[0].auto_close_days : '',
});

//Fungsi pemicu saat tombol simpan ditekan untuk mengirimkan data ke database
const submit = () => {
    form.post('/admin/sla', {
        preserveScroll: true,
        onSuccess: () => { showSuccessModal.value = true },
    });
};

//menyatukan baris data SLA terpisah dari database menjadi kelompok baris tanggal perubahan
const groupedSlas = computed(() => {
    const groups = {};
    props.slas.forEach(item => {
        const date = new Date(item.created_at);
        const groupKey = `${date.getFullYear()}-${date.getMonth()}-${date.getDate()} ${date.getHours()}:${date.getMinutes()}`;
       if (!groups[groupKey]) {
           groups[groupKey] = { urgent: '-', high: '-', medium: '-', low: '-', auto_close: item.auto_close_days, created_at: item.created_at };
        } else {
            // Selalu ambil nilai auto_close terbaru dari record yang sedang diproses di dalam grup yang sama
            groups[groupKey].auto_close = item.auto_close_days;
        }
        //Mengkonversi nilai waktu, menit, dari server menjadi string jam  
        const val = (item.resolution_time / 60) + ' Jam';
        if (item.priority === 'Urgent') groups[groupKey].urgent = val;
        if (item.priority === 'High')   groups[groupKey].high = val;
        if (item.priority === 'Medium') groups[groupKey].medium = val;
        if (item.priority === 'Low')    groups[groupKey].low = val;
    });
    // Mengembalikaan nilai pengelompokan berbentuk objek menjadi fromat array
    return Object.values(groups);
});
</script>

<template>
    <Head title="Pengaturan SLA" />
    <AppLayout>
        <div class="p-6 bg-slate-50 min-h-screen">
            <!-- Container area konten halaman utama dan latar belakang -->
            <div class="max-w-5xl flex flex-col items-start gap-8">
                <SlaForm :form="form" @submit="submit" @cancel="showCancelModal = true" />
                <SlaHistory :data="groupedSlas" />
            </div>
        </div>

        <!-- Jendela Pop-up Modal Sukses yang otomatis -->
        <SlaModal :show="showSuccessModal" title="Berhasil!" message="Pengaturan SLA telah diperbarui." icon="✅" iconClass="text-green-500" @close="showSuccessModal = false" />

        <SlaModal :show="showCancelModal" title="Konfirmasi" message="Yakin ingin membatalkan perubahan?" icon="⚠️" iconClass="text-red-500" @close="showCancelModal = false">
            <template #footer>
                <!-- Tombol konfirmasi ya,batal  dan tidak  -->
                <button @click="form.reset(); showCancelModal = false" class="bg-red-500 text-white px-6 py-1.5 rounded text-xs font-bold">Ya, Batal</button>
                <button @click="showCancelModal = false" class="bg-slate-200 px-6 py-1.5 rounded text-xs font-bold">Tidak</button>
            </template>
        </SlaModal>
    </AppLayout>
</template>