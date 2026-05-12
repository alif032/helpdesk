<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';

defineProps<{ 
    success: boolean, successMsg: string, 
    incomplete: boolean, 
    cancel: boolean, 
    deleteModal: boolean, itemToDelete: any, confirmName: string 
}>();
const emit = defineEmits(['close-success', 'close-incomplete', 'confirm-cancel', 'close-cancel', 'confirm-delete', 'close-delete', 'update:confirmName']);
</script>

<template>
    <Teleport to="body">
        <div v-if="success" class="fixed inset-0 z-[2000] flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
            <div class="bg-white p-6 rounded-2xl shadow-2xl max-w-sm w-full text-center border-2 border-green-500">
                <div class="flex justify-center mb-4 text-green-600 animate-bounce">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 8" /></svg>
                </div>
                <h2 class="text-2xl font-bold mb-2">Berhasil</h2>
                <p class="text-gray-600 mb-6 text-sm">{{ successMsg }}</p>
                <button @click="$emit('close-success')" class="w-full bg-green-500 text-white py-3 rounded-lg font-bold">OK</button>
            </div>
        </div>
    </Teleport>

    <Teleport to="body">
        <div v-if="incomplete" class="fixed inset-0 z-[2000] flex items-center justify-center bg-black/50 backdrop-blur-sm">
            <div class="bg-white rounded-[30px] border-2 border-yellow-400 w-full max-w-md p-8 text-center shadow-2xl">
                <span class="text-5xl block mb-4">🔔</span>
                <h2 class="text-2xl font-black mb-2">Lengkapi Data</h2>
                <p class="text-slate-600 mb-8 text-sm">Form belum lengkap, harap isi semua kolom!</p>
                <button @click="$emit('close-incomplete')" class="bg-yellow-500 text-white px-10 py-2 rounded-xl font-bold">Kembali</button>
            </div>
        </div>
    </Teleport>

    <Teleport to="body">
        <div v-if="cancel" class="fixed inset-0 z-[2000] flex items-center justify-center bg-black/50 backdrop-blur-sm">
            <div class="bg-white rounded-[30px] border-2 border-orange-500 w-full max-w-md p-8 text-center shadow-2xl">
                <div class="bg-orange-500 text-white rounded-full w-14 h-14 flex items-center justify-center text-xl font-bold mx-auto mb-4">✕</div>
                <h2 class="text-2xl font-black mb-2">Batalkan Pengisian</h2>
                <p class="text-slate-600 mb-8 text-sm">Data tidak akan disimpan. Yakin batal?</p>
                <div class="flex gap-3 justify-center">
                    <button @click="$emit('confirm-cancel')" class="bg-orange-500 text-white px-5 py-2.5 rounded-xl font-bold text-sm">Ya, Batalkan</button>
                    <button @click="$emit('close-cancel')" class="bg-slate-300 text-slate-800 px-5 py-2.5 rounded-xl font-bold text-sm">Kembali</button>
                </div>
            </div>
        </div>
    </Teleport>

    <Teleport to="body">
        <div v-if="deleteModal" class="fixed inset-0 z-[2000] flex items-center justify-center bg-black/50 backdrop-blur-sm">
            <div class="bg-white rounded-[30px] w-full max-w-lg p-8 shadow-2xl border border-slate-200 text-center">
                <h2 class="text-2xl font-black mb-4">Hapus Data</h2>
                <p class="font-medium mb-6">Yakin menghapus {{ itemToDelete?.type === 'role' ? 'role' : 'izin' }} <br> <span class="font-black text-slate-900">'{{ itemToDelete?.name }}'</span>?</p>
                <input :value="confirmName" @input="$emit('update:confirmName', ($event.target as HTMLInputElement).value)" type="text" :placeholder="itemToDelete?.name" class="w-full border p-2 rounded mb-6 text-sm outline-none">
                <div class="flex gap-4">
                    <button @click="$emit('confirm-delete')" :disabled="confirmName !== itemToDelete?.name" class="flex-1 bg-red-600 disabled:bg-red-300 text-white font-bold py-3 rounded-xl">Hapus</button>
                    <button @click="$emit('close-delete')" class="flex-1 bg-gray-200 text-slate-700 font-bold py-3 rounded-xl">Batal</button>
                </div>
            </div>
        </div>
    </Teleport>
</template>