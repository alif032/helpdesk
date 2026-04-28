<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';


// Definisikan tipe data sederhana agar TypeScript tidak protes (menghilangkan garis merah di tickets)
interface Ticket {
    id: number;
    title?: string;
    status?: string;
    [key: string]: any; 
}

defineProps<{
    tickets: Ticket[];
}>();
</script>

<template>
    <Head title="Monitoring Tiket" />

    <AppLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Monitoring Tiket</h2>
        </template>

        <div class="p-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h1 class="text-2xl font-bold mb-4">Halaman Monitoring Tiket</h1>
                <p class="text-gray-600">Data tiket dari database:</p>
                
                <div v-if="tickets && tickets.length > 0" class="mt-4">
                    <pre class="bg-gray-100 p-4 rounded border text-xs overflow-auto max-h-96">{{ tickets }}</pre>
                </div>
                <div v-else class="mt-4 p-4 bg-yellow-50 text-yellow-700 rounded border border-yellow-200">
                    Belum ada data tiket yang dikirim dari server.
                </div>
            </div>
        </div>
    </AppLayout>
</template>