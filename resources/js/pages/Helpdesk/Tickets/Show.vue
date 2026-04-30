<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ChevronLeft, Calendar, User, Tag, MapPin } from 'lucide-vue-next';

const props = defineProps<{
    ticket: any;
    histories: any[];
}>();

const breadcrumbs = [
    { title: 'Dashboard', href: '/helpdesk/dashboard' },
    { title: 'Riwayat Tiket', href: '/helpdesk/tickets' },
    { title: 'Detail', href: '#' },
];
</script>

<template>
    <Head :title="'Detail #' + ticket.no_tiket" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <Link href="/helpdesk/tickets" class="inline-flex items-center text-xs font-bold text-slate-500 hover:text-indigo-600 mb-2 transition-colors">
                    <ChevronLeft :size="16" /> Kembali ke Daftar
                </Link>

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/30">
                        <h2 class="font-black text-slate-800 text-lg uppercase tracking-tight">{{ ticket.title }}</h2>
                        <span class="font-mono text-sm font-bold text-indigo-500">#{{ ticket.no_tiket }}</span>
                    </div>
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex items-center gap-3 text-slate-600">
                                <MapPin :size="18" class="text-slate-400" />
                                <div class="text-sm">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase">Asal OPD</p>
                                    <p class="font-bold">{{ ticket.opd?.name }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 text-slate-600">
                                <Tag :size="18" class="text-slate-400" />
                                <div class="text-sm">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase">Kategori</p>
                                    <p class="font-bold">{{ ticket.subcategory?.name }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-slate-50 p-5 rounded-xl border border-slate-100">
                            <p class="text-[10px] font-bold text-slate-400 uppercase mb-2 tracking-widest">Deskripsi Laporan</p>
                            <p class="text-sm text-slate-700 leading-relaxed italic">{{ ticket.description }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                    <h3 class="font-black text-slate-800 text-xs uppercase mb-6 flex items-center gap-2">
                        <Calendar :size="16" class="text-indigo-500" /> Progress Tiket
                    </h3>
                    
                    <div class="relative space-y-8 before:absolute before:inset-0 before:ml-5 before:-translate-x-px before:h-full before:w-0.5 before:bg-gradient-to-b before:from-indigo-500 before:via-slate-200 before:to-slate-100">
                        <div v-for="log in histories" :key="log.id" class="relative flex items-start group">
                            <div class="absolute left-0 w-10 h-10 flex items-center justify-center bg-white rounded-full border-2 border-indigo-500 shadow-sm z-10">
                                <div class="w-2 h-2 bg-indigo-500 rounded-full animate-pulse"></div>
                            </div>
                            <div class="ml-14">
                                <p class="text-xs font-black text-indigo-600 uppercase">{{ log.status }}</p>
                                <p class="text-xs text-slate-800 font-medium mt-1">{{ log.note || 'Status diperbarui' }}</p>
                                <p class="text-[9px] text-slate-400 font-bold mt-2 uppercase">{{ log.created_at }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>