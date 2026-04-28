<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'
import { Link, Head } from '@inertiajs/vue3'

const props = defineProps<{ tickets: any[] }>()

const getStatusClass = (status: string) => {
    const map: any = {
        'Baru': 'bg-blue-100 text-blue-700',
        'Sedang Dikerjakan': 'bg-amber-100 text-amber-700',
        'Menunggu Konfirmasi': 'bg-purple-100 text-purple-700',
        'Selesai': 'bg-emerald-100 text-emerald-700',
    }
    return map[status] || 'bg-gray-100 text-gray-600'
}
</script>

<template>
    <Head title="Tiket Saya" />
    <AppLayout>
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Riwayat Aduan</h1>
                <Link href="/client/tickets/create" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700">
                    + Buat Aduan
                </Link>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 border-b border-gray-200 text-gray-600 uppercase text-xs font-bold">
                        <tr>
                            <th class="p-4">No. Tiket</th>
                            <th class="p-4">Judul</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="ticket in tickets" :key="ticket.id" class="hover:bg-gray-50">
                            <td class="p-4 font-mono text-xs text-blue-600 font-bold">{{ ticket.no_tiket }}</td>
                            <td class="p-4">
                                <p class="font-semibold text-gray-900">{{ ticket.title }}</p>
                                <p class="text-xs text-gray-400">{{ ticket.subcategory?.name }}</p>
                            </td>
                            <td class="p-4">
                                <span :class="getStatusClass(ticket.status)" class="px-3 py-1 rounded-full text-[10px] font-bold">
                                    {{ ticket.status }}
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                <Link :href="'/client/tickets/' + ticket.id" class="text-blue-600 font-bold text-sm hover:underline">
                                    Detail
                                </Link>
                            </td>
                        </tr>
                        <tr v-if="tickets.length === 0">
                            <td colspan="4" class="p-10 text-center text-gray-400 italic">Belum ada data tiket.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>