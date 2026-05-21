<script setup lang="ts">
defineProps<{ roles: any[] }>();
defineEmits(['edit', 'delete']);
</script>

<template>
    <div class="px-4 pb-4">
        <div class="border-t border-gray-200 overflow-x-auto">
            <table class="w-full table-fixed border-collapse">
                
                <!-- TABEL THEAD : Menentukan judul kolom  -->
                <thead>
                    <tr class="border-b border-gray-300 bg-gray-50 text-center">
                        <th class="p-3 text-xs font-bold text-black w-[18%]">Nama Role</th>
                        <th class="p-3 text-xs font-bold text-black w-[35%] text-left">Deskripsi</th>
                        <th class="p-3 text-xs font-bold text-black w-[12%]">Status</th>
                        <th class="p-3 text-xs font-bold text-black w-[20%]">Terakhir Update</th>
                        <th class="p-3 text-xs font-bold text-black w-[15%]">Aksi</th>
                    </tr>
                </thead>

                <!-- PERULANGAN DATA -->
                <tbody>
                    <tr v-for="role in roles" :key="role.id" class="border-b border-gray-200 hover:bg-gray-50 transition-colors text-center align-middle">
                        <td class="p-3 text-xs font-bold text-gray-800">{{ role.name }}</td>
                        <td class="p-3 text-xs text-gray-600 text-left whitespace-pre-line">{{ role.description || '-' }}</td>
                        <td class="p-3 text-xs font-semibold text-green-600">AKTIF</td>
                        <td class="p-3 text-[11px] text-gray-500 font-medium">
                            {{ new Date(role.updated_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) }}
                        </td>

                        <!-- TOMBOL AKSI EDIT -->
                        <td class="p-3">
                            <div class="flex justify-center gap-3">
                                <button @click="$emit('edit', role)" class="text-gray-700 hover:text-blue-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z"/></svg>
                                </button>
                                <button @click="$emit('delete', 'role', role)" class="text-gray-700 hover:text-red-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/><path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1-1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>