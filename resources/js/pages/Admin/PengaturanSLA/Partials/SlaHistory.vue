<script setup>
defineProps(['data']);

//Mengubah string tanggal menjadi format Indonesia
const formatDate = (dateStr) => {
    return new Date(dateStr).toLocaleDateString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric' }).replace(/\//g, '-');
};
</script>

<template>
    <!-- Fungsi mengatur lebar maksimal tabel histori (max-w-4xl) dan menampilkan judul section -->
    <div class="w-full max-w-4xl">
        <h3 class="text-base font-bold text-slate-700 mb-3">Riwayat Pengaturan SLA</h3>
        <div class="overflow-hidden border border-black rounded-sm shadow-sm">
            <table class="w-full border-collapse bg-white">
                <!-- HEADER TABEL: Membuat baris judul kolom berwarna -->
                <thead class="bg-blue-600 text-white">
                    <tr class="divide-x divide-black border-b border-black text-xs font-bold">
                        <th class="px-3 py-2 w-12">No</th>
                        <th v-for="h in ['Urgent', 'High', 'Medium', 'Low', 'Auto-close', 'Tanggal']" :key="h" class="px-3 py-2">{{ h }}</th>
                    </tr>
                </thead>

                <!-- BADAN TABEL (BODY): Mengatur teks agar rata tengah -->
                <tbody class="divide-y divide-black text-center text-slate-800 text-[11px]">
                    <!-- BARIS DATA LOOPING -->
                    <tr v-for="(group, index) in data.slice(0, 5)" :key="index" class="hover:bg-slate-50">
                        <td>{{ index + 1 }}</td>
                        <td class="font-bold text-purple-600">{{ group.urgent }}</td>
                        <td class="font-bold text-red-600">{{ group.high }}</td>
                        <td class="font-bold text-yellow-600">{{ group.medium }}</td>
                        <td class="font-bold text-green-600">{{ group.low }}</td>
                        <td>{{ group.auto_close }} Jam</td>
                        <td>{{ formatDate(group.created_at) }}</td>
                    </tr>
                    <tr v-if="data.length === 0">
                        <td colspan="7" class="py-4 text-slate-400 italic">Belum ada data pengaturan.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>