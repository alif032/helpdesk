<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    users: Object,
    filteredUsers: Array
});

// Tombol Aksi Edit dan hapus 
defineEmits(['edit', 'delete']);
</script>

<template>
    <div class="overflow-x-auto rounded-lg border border-slate-100 shadow-sm">
        <table class="w-full text-left border-collapse min-w-[900px]">
            <thead>
                <!-- Isi Judul yang berada di tabel user -->
                <tr class="bg-[#4B4B4B] text-white text-sm">
                    <th class="px-4 py-3 text-center font-bold w-40">ID Pengguna</th>
                    <th class="px-4 py-3 text-left font-bold w-38">OPD</th>
                    <th class="px-4 py-3 text-left font-bold w-auto">Email</th>
                    <th class="p-3 text-center font-bold w-32">Role</th>
                    <th class="p-3 text-center font-bold w-32">Bidang</th>
                    <th class="p-3 text-center font-bold w-28">Status</th>
                    <th class="p-3 text-center font-bold w-24">Aksi</th>
                </tr>
            </thead>
            <!-- tabel (Body) -->
            <tbody class="divide-y divide-slate-100 text-sm">
                <tr v-for="user in filteredUsers" :key="user.id" class="hover:bg-slate-50 transition-colors">
                    <td class="px-4 py-3 text-center text-slate-500 font-mono text-[11px]">
                        {{ user.formatted_id }}
                    </td>
                    <td class="px-4 py-3 text-slate-700 truncate text-xs">
                        <div class="truncate max-w-[140px]">
                            {{ user.opd ? user.opd.name : '-' }}
                        </div>
                    </td>
                    <td class="p-3 text-slate-700 truncate text-xs">{{ user.email }}</td>
                    <td class="p-3 text-center text-slate-700 text-xs">
                        {{ user.roles && user.roles.length > 0 ? user.roles[0].name : '-' }}
                    </td>
                    <td class="p-3 text-center text-slate-700 text-xs">{{ user.team ? user.team.name : '-' }}</td>
                    <td class="p-3 text-center">
                        <span :class="[
                            'px-2 py-1 rounded-md font-bold text-[10px] border',
                            user.status === 'Aktif' || user.status === 'aktif'
                                ? 'bg-green-50 text-green-600 border-green-100' 
                                : 'bg-red-50 text-red-600 border-red-100']">
                            {{ user.status }}
                        </span>
                    </td>
                    <td class="p-3 text-center">
                        <div class="flex justify-center gap-3">
                            <button @click="$emit('edit', user)" class="text-blue-500 hover:text-blue-700 font-bold">✎</button>
                            <button @click="$emit('delete', user)" class="text-red-500 hover:text-red-700 font-bold">🗑</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- NAVIGASI PAGINATION -->
    <div class="flex justify-end pt-4 border-t border-slate-100">
        <nav class="flex items-center gap-2 flex-wrap">
            <template v-for="(link, k) in users.links" :key="k">
                <Link 
                    v-if="link.url"
                    :href="link.url" 
                    v-html="link.label"
                    class="min-w-[32px] h-8 flex items-center justify-center text-xs font-medium transition-all duration-200 border rounded"
                    :class="{
                        'bg-white text-blue-600 border-blue-500 z-10': link.active,
                        'bg-white text-slate-600 border-transparent hover:border-slate-300': !link.active,
                        'px-2': link.label.includes('Next') || link.label.includes('Previous')
                    }"
                />

                <!-- Menampilkan teks mati (disabled) jika tombol tidak memiliki tujuan link (misal: tombol previous saat berada di halaman pertama). -->
                <span 
                    v-else 
                    v-html="link.label" 
                    class="min-w-[32px] h-8 flex items-center justify-center text-xs text-slate-400 cursor-not-allowed"
                ></span>
            </template>
        </nav>
    </div>
</template>