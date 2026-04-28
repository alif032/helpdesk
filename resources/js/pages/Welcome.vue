<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { 
    Monitor, 
    Wifi, 
    Cpu, 
    Send, 
    CheckCircle, 
    Clock, 
    UserCheck, 
    ChevronRight,
    Phone,
    Mail
} from 'lucide-vue-next';

// Data Statistik (Bisa ditarik dari props nantinya)
const stats = [
    { label: 'Tiket Masuk', value: '320', icon: Send, color: 'text-blue-600' },
    { label: 'Sedang Diproses', value: '30', icon: Clock, color: 'text-amber-500' },
    { label: 'Selesai', value: '290', icon: CheckCircle, color: 'text-emerald-500' },
];

// Alur Proses
const steps = [
    { title: 'Buat Laporan', desc: 'Client mengisi form kendala IT.', icon: Send },
    { title: 'Verifikasi', desc: 'Katim memvalidasi & pilih teknisi.', icon: UserCheck },
    { title: 'Pengerjaan', desc: 'Teknisi memperbaiki kendala.', icon: Cpu },
    { title: 'Selesai', desc: 'Laporan ditutup & selesai.', icon: CheckCircle },
];
</script>

<template>
    <Head title="Sistem Ticketing Kominfo Karawang" />

    <div class="min-h-screen bg-slate-50 font-sans text-slate-900">
        <nav class="sticky top-0 z-50 border-b bg-white/80 backdrop-blur-md">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 overflow-hidden">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/1/1a/Logo_Kabupaten_Karawang.png/640px-Logo_Kabupaten_Karawang.png" alt="Logo Karawang" class="h-full w-full object-contain">
                    </div>
                    <div>
                        <span class="block text-lg font-bold leading-none tracking-tight text-slate-900 uppercase">Ticketing</span>
                        <span class="text-[10px] font-bold tracking-widest text-blue-600 uppercase">Kominfo Karawang</span>
                    </div>
                </div>
                <div class="hidden gap-8 text-sm font-bold uppercase tracking-wide md:flex">
                    <a href="#layanan" class="hover:text-blue-600 transition">Layanan</a>
                    <a href="#alur" class="hover:text-blue-600 transition">Alur</a>
                    <a href="#kontak" class="hover:text-blue-600 transition">Kontak</a>
                </div>
                <Link href="/login" class="rounded-full bg-blue-600 px-6 py-2.5 text-sm font-bold text-white shadow-lg shadow-blue-200 transition hover:bg-blue-700 active:scale-95">
                    Login Sistem
                </Link>
            </div>
        </nav>

        <section class="relative flex min-h-[85vh] items-center overflow-hidden bg-slate-900 text-white">
            <div class="absolute inset-0 z-0">
                <img src="https://images.unsplash.com/photo-1570126618953-d437176e8c79?q=80&w=1994&auto=format&fit=crop" class="h-full w-full object-cover opacity-30">
                <div class="absolute inset-0 bg-gradient-to-r from-slate-900 via-slate-900/80 to-transparent"></div>
            </div>

            <div class="relative z-10 mx-auto max-w-7xl px-6 py-20 lg:grid lg:grid-cols-2 lg:gap-12">
                <div class="space-y-8">
                    <div class="inline-flex items-center gap-2 rounded-full bg-blue-500/10 px-4 py-2 text-xs font-bold tracking-widest text-blue-400 uppercase outline outline-1 outline-blue-500/20">
                        <span class="relative flex h-2 w-2"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-blue-400 opacity-75"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-blue-500"></span></span>
                        Layanan IT Terpadu
                    </div>
                    <h1 class="text-5xl font-extrabold leading-tight tracking-tighter md:text-6xl">
                        Sistem Layanan Pengaduan <span class="text-blue-500">&</span> Ticketing IT.
                    </h1>
                    <p class="max-w-lg text-lg text-slate-400 leading-relaxed">
                        Sistem resmi Dinas Komunikasi dan Informatika Kabupaten Karawang untuk pelaporan kendala jaringan, aplikasi, dan perangkat IT secara cepat dan transparan.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <Link href="/login" class="flex items-center gap-2 rounded-xl bg-blue-600 px-8 py-4 font-bold text-white shadow-2xl transition hover:bg-blue-700 active:scale-95">
                            Buat Laporan <ChevronRight :size="18" />
                        </Link>
                        <a href="#alur" class="rounded-xl border border-white/20 bg-white/5 px-8 py-4 font-bold backdrop-blur-sm transition hover:bg-white/10">
                            Lihat Alur
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section id="layanan" class="py-24">
            <div class="mx-auto max-w-7xl px-6">
                <div class="mb-16 text-center">
                    <h2 class="text-sm font-black uppercase tracking-[0.3em] text-blue-600">Layanan Tersedia</h2>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Kategori Permasalahan IT</p>
                </div>
                <div class="grid gap-8 md:grid-cols-3">
                    <div class="group rounded-3xl border bg-white p-8 transition hover:shadow-xl">
                        <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                            <Monitor :size="30" />
                        </div>
                        <h3 class="mb-3 text-xl font-bold">Website & Aplikasi</h3>
                        <p class="text-sm leading-relaxed text-slate-500">Kendala website OPD tidak bisa diakses, error sistem aplikasi, atau lupa password akun dinas.</p>
                    </div>
                    <div class="group rounded-3xl border bg-white p-8 transition hover:shadow-xl">
                        <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-2xl bg-sky-50 text-sky-600 group-hover:bg-sky-600 group-hover:text-white transition-colors">
                            <Wifi :size="30" />
                        </div>
                        <h3 class="mb-3 text-xl font-bold">Jaringan & Internet</h3>
                        <p class="text-sm leading-relaxed text-slate-500">Masalah koneksi Wi-Fi, jaringan LAN kantor terputus, atau pengajuan titik akses internet baru.</p>
                    </div>
                    <div class="group rounded-3xl border bg-white p-8 transition hover:shadow-xl">
                        <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                            <Cpu :size="30" />
                        </div>
                        <h3 class="mb-3 text-xl font-bold">Hardware & PC</h3>
                        <p class="text-sm leading-relaxed text-slate-500">Perbaikan perangkat komputer, printer bermasalah, atau instalasi perangkat keras pendukung kerja.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="alur" class="bg-slate-100 py-24">
            <div class="mx-auto max-w-7xl px-6">
                <div class="mb-16 text-center">
                    <h2 class="text-sm font-black uppercase tracking-[0.3em] text-blue-600">Prosedur</h2>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Alur Penyelesaian Tiket</p>
                </div>
                <div class="grid gap-4 md:grid-cols-4">
                    <div v-for="(step, index) in steps" :key="index" class="relative flex flex-col items-center text-center">
                        <div class="mb-6 flex h-16 w-16 items-center justify-center rounded-full bg-white shadow-sm outline outline-8 outline-slate-200">
                            <component :is="step.icon" class="text-blue-600" :size="24" />
                        </div>
                        <h4 class="font-bold uppercase tracking-wide text-slate-900">{{ step.title }}</h4>
                        <p class="mt-2 px-4 text-xs font-medium text-slate-500 leading-relaxed">{{ step.desc }}</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-24 bg-white">
            <div class="mx-auto max-w-7xl px-6">
                <div class="rounded-[3rem] bg-slate-900 px-12 py-16 text-white shadow-2xl">
                    <div class="grid gap-12 text-center md:grid-cols-3">
                        <div v-for="stat in stats" :key="stat.label">
                            <div class="mb-4 flex justify-center">
                                <component :is="stat.icon" :class="stat.color" :size="32" />
                            </div>
                            <div class="text-4xl font-black">{{ stat.value }}</div>
                            <div class="mt-1 text-sm font-bold uppercase tracking-[0.2em] text-slate-400">{{ stat.label }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <footer id="kontak" class="border-t bg-white pt-20 pb-10">
            <div class="mx-auto max-w-7xl px-6">
                <div class="grid gap-12 md:grid-cols-3">
                    <div class="space-y-6">
                        <div class="flex items-center gap-3">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/1/1a/Logo_Kabupaten_Karawang.png/640px-Logo_Kabupaten_Karawang.png" class="h-10">
                            <span class="text-xl font-black uppercase tracking-tighter">Kominfo <span class="text-blue-600">Karawang</span></span>
                        </div>
                        <p class="text-sm font-medium leading-relaxed text-slate-500">
                            Pusat pelayanan teknologi informasi dan komunikasi terintegrasi Kabupaten Karawang.
                        </p>
                    </div>
                    <div class="space-y-6">
                        <h4 class="text-xs font-black uppercase tracking-widest text-slate-900 underline decoration-blue-600 underline-offset-8">Kontak Helpdesk</h4>
                        <div class="space-y-4 text-sm font-medium text-slate-600">
                            <div class="flex items-center gap-3"><Phone class="text-blue-600" :size="18" /> (0267) 1234567</div>
                            <div class="flex items-center gap-3"><Mail class="text-blue-600" :size="18" /> helpdesk@karawangkab.go.id</div>
                        </div>
                    </div>
                    <div class="space-y-6 text-right md:text-left">
                        <h4 class="text-xs font-black uppercase tracking-widest text-slate-900 underline decoration-blue-600 underline-offset-8">Jam Layanan</h4>
                        <p class="text-sm font-medium text-slate-600">Senin - Jumat: 08:00 - 16:00 WIB</p>
                    </div>
                </div>
                <div class="mt-20 border-t pt-10 text-center">
                    <p class="text-[10px] font-black uppercase tracking-[0.4em] text-slate-400">
                        &copy; 2026 Dinas Komunikasi dan Informatika Kabupaten Karawang
                    </p>
                </div>
            </div>
        </footer>
    </div>
</template>

<style scoped>
/* Halus saat scroll */
html {
    scroll-behavior: smooth;
}
</style>