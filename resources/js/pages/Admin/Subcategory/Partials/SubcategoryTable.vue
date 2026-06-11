<script setup>
defineProps({
    subcategories: Array
});

// Mendefinisikan event yang bisa dikirim ke halaman utama (Parent)
const emit = defineEmits(['edit', 'delete']);
</script>

<template>
    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-gray-200 rounded-lg">
            <thead>
                <tr class="bg-gray-100 text-gray-700 uppercase text-sm leading-normal">
                    <th class="border border-gray-200 p-3 text-left w-16">No</th>
                    <th class="border border-gray-200 p-3 text-left">Nama Subkategori</th>
                    <th class="border border-gray-200 p-3 text-left">Penanggung Jawab (Tim)</th>
                    <th class="border border-gray-200 p-3 text-center w-32">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                <tr v-for="(sub, index) in subcategories" :key="sub.id" class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="p-3 border border-gray-200 font-medium">{{ index + 1 }}</td>
                    <td class="p-3 border border-gray-200">{{ sub.name }}</td>
                    <td class="p-3 border border-gray-200">
                        <span class="px-2.5 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">
                            {{ sub.team?.name || 'Tidak Ada Tim' }}
                        </span>
                    </td>
                    <td class="p-3 border border-gray-200 text-center">
                        <div class="flex item-center justify-center gap-3">
                            <button @click="$emit('edit', sub)" class="text-yellow-600 hover:text-yellow-700 font-medium hover:underline">
                                Edit
                            </button>
                            <button @click="$emit('delete', sub.id)" class="text-red-600 hover:text-red-700 font-medium hover:underline">
                                Hapus
                            </button>
                        </div>
                    </td>
                </tr>
                <tr v-if="subcategories.length === 0">
                    <td colspan="4" class="p-4 text-center text-gray-500">Belum ada data subkategori.</td>
                </tr>
            </tbody>
        </table>
    </div>
</template>