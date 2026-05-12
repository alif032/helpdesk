<script setup lang="ts">
defineProps<{ show: boolean, isEditing: boolean, form: any, permissions: any[] }>();
defineEmits(['close', 'submit', 'open-permission', 'delete-perm']);
</script>

<template>
    <Teleport to="body">
        <div v-if="show" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">
            <div class="bg-white w-full max-w-lg rounded-sm shadow-xl overflow-hidden border border-gray-300">
                <div class="bg-[#3B82F6] px-4 py-3 flex justify-between items-center">
                    <h2 class="text-white font-bold text-sm uppercase tracking-wider">{{ isEditing ? 'Edit Role & Permission' : 'Tambah Role & Permission' }}</h2>
                    <button @click="$emit('close')" class="text-white text-xl">&times;</button>
                </div>
                <form @submit.prevent="$emit('submit')" class="p-5 space-y-4 max-h-[70vh] overflow-y-auto">
                    <div class="grid grid-cols-3 items-center">
                        <label class="text-xs font-bold text-gray-700">Nama Role</label>
                        <input v-model="form.name" type="text" class="col-span-2 border border-gray-300 p-1.5 text-xs outline-none">
                    </div>
                    <div class="grid grid-cols-3 items-center">
                        <label class="text-xs font-bold text-gray-700">Deskripsi</label>
                        <input v-model="form.description" type="text" class="col-span-2 border border-gray-300 p-1.5 text-xs outline-none">
                    </div>
                    <div>
                        <button v-if="!isEditing" type="button" @click="$emit('open-permission')" class="text-green-500 font-bold text-[11px] mb-2 hover:underline">(+ Tambah Permission)</button>
                        <div class="border border-gray-200 p-3 h-48 overflow-y-auto bg-gray-50">
                            <div class="flex flex-col gap-2"> 
                                <div v-for="perm in permissions" :key="perm.id" class="flex items-center justify-between group border-b border-gray-100 pb-1">  
                                    <label class="flex items-center gap-2 cursor-pointer grow">
                                        <input type="checkbox" :value="perm.name" v-model="form.permissions" class="w-3.5 h-3.5 text-blue-600 rounded">
                                        <span class="text-[11px] text-gray-600">{{ perm.name }}</span>
                                    </label>
                                    <button type="button" @click="$emit('delete-perm', 'permission', perm)" class="text-red-500 hover:text-red-700 p-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 16 16"><path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/><path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1-1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="submit" :disabled="form.processing" class="bg-[#3B82F6] text-white px-6 py-1.5 text-xs font-bold rounded-sm">{{ isEditing ? 'UPDATE' : 'SIMPAN' }}</button>
                        <button type="button" @click="$emit('close')" class="bg-[#EF4444] text-white px-6 py-1.5 text-xs font-bold rounded-sm">BATAL</button>
                    </div>
                </form>
            </div>
        </div>
    </Teleport>
</template>