<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import { 
    Wrench, 
    ClipboardList, 
    CheckCircle2, 
    AlertCircle,
    ArrowRight
} from 'lucide-vue-next'

const props = defineProps<{
    stats: any;
    my_tasks: any[];
    available_pool: any[];
}>()
</script>

<template>
    <Head title="Dashboard Teknisi" />
    
    <AppLayout>
        <div class="p-6 space-y-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 font-sans text-emerald-600">Dashboard Teknisi</h1>
                <p class="text-gray-500">Selamat bekerja! Pantau tugas Anda dan antrean tim di sini.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-emerald-100 flex items-center space-x-4">
                    <div class="p-3 bg-emerald-50 rounded-lg text-emerald-600">
                        <Wrench class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Tugas Saya (Aktif)</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats?.proses || 0 }}</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-blue-100 flex items-center space-x-4">
                    <div class="p-3 bg-blue-50 rounded-lg text-blue-600">
                        <AlertCircle class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Antrean Tim</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats?.baru || 0 }}</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-gray-50 rounded-lg text-gray-600">
                        <CheckCircle2 class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Selesai</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats?.selesai || 0 }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-5 border-b border-gray-50 bg-emerald-50/50">
                        <h2 class="font-bold text-emerald-800 flex items-center gap-2 uppercase text-xs tracking-wider">
                             ⚡ Sedang Saya Kerjakan
                        </h2>
                    </div>
                    <div class="divide-y divide-gray-50">
                        <div v-for="task in my_tasks" :key="task.id" class="p-4 flex justify-between items-center hover:bg-gray-50 transition-colors">
                            <div>
                                <p class="text-xs font-mono text-emerald-600 font-bold">#{{ task.no_tiket }}</p>
                                <p class="text-sm font-bold text-gray-800">{{ task.title }}</p>
                            </div>
                            <Link :href="`/teknisi/tickets/${task.id}`" class="bg-emerald-600 text-white px-4 py-1.5 rounded-lg text-[10px] font-black uppercase">
                                PROSES
                            </Link>
                        </div>
                        <div v-if="my_tasks.length === 0" class="p-10 text-center text-gray-400 italic text-sm">
                            Belum ada tugas yang diklaim.
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-5 border-b border-gray-50 bg-slate-50">
                        <h2 class="font-bold text-slate-800 flex items-center gap-2 uppercase text-xs tracking-wider">
                            📦 Antrean Tiket Tim
                        </h2>
                    </div>
                    <div class="divide-y divide-gray-50">
                        <div v-for="pool in available_pool" :key="pool.id" class="p-4 flex justify-between items-center hover:bg-gray-50 transition-colors">
                            <div>
                                <p class="text-xs font-mono text-blue-600 font-bold">#{{ pool.no_tiket }}</p>
                                <p class="text-sm font-bold text-gray-800">{{ pool.title }}</p>
                            </div>
                            <Link :href="`/teknisi/tickets/${pool.id}`" class="bg-slate-800 text-white px-4 py-1.5 rounded-lg text-[10px] font-black uppercase shadow-sm">
                                CLAIM
                            </Link>
                        </div>
                        <div v-if="available_pool.length === 0" class="p-10 text-center text-gray-400 italic text-sm">
                            Antrean tim kosong.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>