<script setup lang="ts">
// Mendefinisikan props untuk menangkap data form permission dari parent
defineProps<{ 
    show: boolean, 
    form: any 
}>();

// Mendefinisikan event agar bisa berkomunikasi kembali ke Index.vue
defineEmits(['close', 'submit']);
</script>

<template>
    <Teleport to="body">
        <div v-if="show" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-[1000]">
            <div class="bg-white rounded shadow-2xl w-full max-w-md border border-gray-300">
                <div class="bg-blue-600 p-3 flex justify-between items-center">
                    <h2 class="text-white font-bold text-sm uppercase">Tambah Permission Baru</h2>
                    <button @click="$emit('close')" class="text-white text-2xl">&times;</button>
                </div>

                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-3 items-center">
                        <label class="text-xs font-bold">Nama Permission</label>
                        <input v-model="form.name" type="text" placeholder="Contoh: Edit Ticket" class="col-span-2 border p-2 text-xs outline-none focus:ring-1 focus:ring-blue-500">
                    </div>

                    <div class="grid grid-cols-3 items-center">
                        <label class="text-xs font-bold">Deskripsi</label>
                        <input v-model="form.description" type="text" placeholder="Penjelasan singkat" class="col-span-2 border p-2 text-xs outline-none focus:ring-1 focus:ring-blue-500">
                    </div>

                    <div class="flex justify-end gap-2 pt-4">
                        <button 
                            @click="$emit('submit')" 
                            type="button" 
                            :disabled="form.processing" 
                            class="bg-blue-600 text-white px-6 py-1.5 rounded font-bold text-xs hover:bg-blue-700 disabled:bg-blue-300 transition-colors"
                        >
                            SIMPAN
                        </button>
                        <button 
                            @click="$emit('close')" 
                            type="button" 
                            class="bg-red-600 text-white px-6 py-1.5 rounded font-bold text-xs hover:bg-red-700 transition-colors"
                        >
                            BATAL
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </Teleport>
</template>