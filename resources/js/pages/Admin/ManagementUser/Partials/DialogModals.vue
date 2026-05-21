<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    showSuccess: Boolean,
    successMessage: String,
    showIncomplete: Boolean,
    showCancelConfirm: Boolean,
    showDeleteConfirm: Boolean,
    userToDelete: Object,
    cancelType: String
});

// Fungsi untuk Mendeklarasikan daftar nama
const emit = defineEmits([
    'close-success', 'close-incomplete', 'close-cancel', 'close-delete', 
    'confirm-cancel-add', 'confirm-cancel-edit'
]);

const deleteConfirmName = ref('');

// Fungsi Memeriksa asal pembatalan formulir
const confirmCancel = () => {
    if (props.cancelType === 'add') {
        emit('confirm-cancel-add');
    } else {
        emit('confirm-cancel-edit');
    }
    emit('close-cancel');
};

// Melakukan aksi penghapusan ke backend
const confirmDelete = () => {
    if (deleteConfirmName.value === props.userToDelete.name) {
        router.delete(`/admin/users/${props.userToDelete.id}`, {
            onSuccess: () => {
                emit('close-delete');
                deleteConfirmName.value = '';
            }
        });
    } else {
        alert('Konfirmasi nama user tidak sesuai!');
    }
};
</script>

<template>
    <Teleport to="body">
        <!-- DIALOG SUKSES (SUCCESS POPUP) -->
        <div v-if="showSuccess" class="fixed inset-0 z-[200] flex items-center justify-center bg-black/50 p-4 backdrop-blur-sm">
            <div class="bg-white p-6 rounded-2xl shadow-2xl max-w-sm w-full text-center border-2 border-green-500">
                <div class="flex justify-center mb-4">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center text-green-600 animate-bounce">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 8" />
                        </svg>
                    </div>
                </div>
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Berhasil</h2>
                <p class="text-gray-600 mb-6 text-sm leading-relaxed">{{ successMessage }}</p>
                <button @click="$emit('close-success')" class="w-full bg-green-500 text-white py-3 px-6 rounded-lg font-bold hover:bg-green-600 transition shadow-md">OK</button>
            </div>
        </div>

        <!-- DIALOG POP UP DATA TIDAK LENGKAP -->
        <div v-if="showIncomplete" class="fixed inset-0 z-[250] flex items-center justify-center bg-black/40 backdrop-blur-sm">
            <div class="bg-white rounded-[30px] border-2 border-yellow-400 w-full max-w-md p-8 text-center shadow-2xl">
                <div class="flex justify-center mb-4"><span class="text-5xl">🔔</span></div>
                <h2 class="text-2xl font-black text-slate-800 mb-2">Lengkapi Data</h2>
                <p class="text-slate-600 mb-8 leading-relaxed">Form belum lengkap, harap isi semua kolom yang diperlukan sebelum menyimpan!</p>
                <button @click="$emit('close-incomplete')" class="bg-yellow-500 hover:bg-yellow-600 text-white px-10 py-2 rounded-xl font-bold transition">Kembali</button>
            </div>
        </div>

        <!-- DIALOG POP-UP KONFIRMASI BATAL -->
        <div v-if="showCancelConfirm" class="fixed inset-0 z-[250] flex items-center justify-center bg-black/40 backdrop-blur-sm">
            <div class="bg-white rounded-[30px] border-2 border-orange-500 w-full max-w-md p-8 text-center shadow-2xl">
                <div class="flex justify-center mb-4">
                    <div class="bg-orange-500 text-white rounded-full w-14 h-14 flex items-center justify-center text-xl font-bold">✕</div>
                </div>
                <h2 class="text-2xl font-black text-slate-800 mb-2">Batalkan Pengisian</h2>
                <p class="text-slate-600 mb-8 text-sm">Data yang sudah diubah tidak akan disimpan. Apakah Anda yakin ingin membatalkannya?</p>
                <div class="flex gap-3 justify-center">
                    <button @click="confirmCancel" class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-2.5 rounded-xl font-bold transition text-sm">Ya, Batalkan</button>
                    <button @click="$emit('close-cancel')" class="bg-slate-300 hover:bg-slate-400 text-slate-800 px-5 py-2.5 rounded-xl font-bold transition text-sm">Tidak, Kembali</button>
                </div>
            </div>
        </div>

        <!-- DIALOG DELETE USER  -->
        <div v-if="showDeleteConfirm" class="fixed inset-0 z-[250] flex items-center justify-center bg-black/40 backdrop-blur-sm">
            <div class="bg-white rounded-[30px] w-full max-w-lg p-8 shadow-2xl border border-slate-200">
                <h2 class="text-2xl font-black text-center text-slate-800 mb-4">Hapus Pengguna</h2>
                <div class="flex justify-center mb-4 text-red-500">
                    <div class="border-2 border-red-500 rounded-lg p-2"><span class="text-2xl">⚠️</span></div>
                </div>
                <p class="text-center text-slate-700 font-medium mb-2">Apakah Anda Yakin Ingin Menghapus user <br><span class="font-black text-slate-900">'{{ userToDelete?.name }}'</span>?</p>
                <p class="text-center text-[10px] text-slate-500 mb-6 italic">Menghapus user akan menghilangkan akses dan datanya. Aksi ini tidak dapat dibatalkan.</p>
                <div class="space-y-4 mb-8">
                    <div>
                        <label class="text-xs font-bold text-slate-600 uppercase">Konfirmasi nama user :</label>
                        <input v-model="deleteConfirmName" type="text" :placeholder="userToDelete?.name" class="w-full border p-2 rounded mt-1 text-sm outline-none focus:ring-2 focus:ring-red-500">
                    </div>
                </div>
                <div class="flex gap-4">
                    <button @click="confirmDelete" :disabled="deleteConfirmName !== userToDelete?.name" class="flex-1 bg-red-600 hover:bg-red-700 disabled:bg-red-300 text-white font-bold py-3 rounded-xl transition">Hapus</button>
                    <button @click="$emit('close-delete')" class="flex-1 bg-gray-200 hover:bg-gray-300 text-slate-700 font-bold py-3 rounded-xl transition">Batal</button>
                </div>
            </div>
        </div>
    </Teleport>
</template>