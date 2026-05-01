<script setup>
import { ref, computed, watch } from 'vue';
import { Head, useForm, router, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'; 

const props = defineProps({
    users: Object,
    roles: Array,
    opds: Array, 
    teams: Array,
    filters: Object
});

// Menggunakan filter pencarian dari server
const searchQuery = ref(props.filters?.search || '');

// Fungsi untuk melakukan debouncing pencarian agar server tidak terlalu terbebani
let timeout = null;
watch(searchQuery, (newVal) => {
    clearTimeout(timeout);
    timeout = setTimeout(() => {
        router.get('/admin/users', { search: newVal }, {
            preserveState: true,
            preserveScroll: true,
            replace: true
        });
    }, 300);
});

// Urutkan data berdasarkan ID pengguna dari yang paling awal
const filteredUsers = computed(() => {
    let results = props.users.data;
    return [...results].sort((a, b) => a.id - b.id); 
});

const showModal = ref(false);
const showEditModal = ref(false);

const form = useForm({
    name: '',
    opd_id: '',
    email: '',
    password: '',
    role: '',
    team_id: '',   // untuk menampilkan bidang
    status: 'Aktif' 
});

const editForm = useForm({ 
    id: null, 
    name: '',
    opd_id: '', 
    email: '',
    password: '',
    role: '',
    team_id: '',
    status: 'Aktif'
});

const editingUser = ref(null);

// Membuka modal edit data
const openEditModal = (user) => {
    editingUser.value = user;
    editForm.id = user.id;
    editForm.name = user.name;
    editForm.opd_id = user.opd_id || ''; 
    editForm.email = user.email || '';
    editForm.role = user.roles && user.roles.length > 0 ? user.roles[0].name : 'Client';
    editForm.team_id = user.team_id || '';
    editForm.status = user.status || 'Aktif'; 
    showEditModal.value = true;
};

// Menghapus pengguna
const deleteUser = (id) => {
    if (confirm('Apakah Anda yakin ingin menghapus user ini?')) {
        router.delete(`/admin/users/${id}`);
    }
};

// Menyimpan data pengguna baru
const submit = () => {
    form.post('/admin/users', { 
        onSuccess: () => {
            showModal.value = false;
            form.reset();
            alert('User berhasil ditambahkan!');
        },
        onError: (err) => {
            console.error(err);
            alert('Gagal! Pastikan data unik atau telah mengisi data dengan benar.');
        }
    });
};

// Mengirimkan perubahan data yang telah diperbarui
const updateSubmit = () => {
    if (!editForm.id) return alert("ID User tidak ditemukan!");

    editForm.put(`/admin/users/${editForm.id}`, {
        onSuccess: () => {
            showEditModal.value = false; 
            alert('Data berhasil diperbarui!'); 
        },
        onError: (err) => {
            console.error(err);
            alert('Gagal! Cek kembali input Anda.');
        }
    });
};
</script>

<template>
    <Head title="Management User" />

    <AppLayout>
        <div class="p-4 md:p-6 bg-slate-50 min-h-screen mx-auto max-w-7xl w-full">
            
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 md:p-6 space-y-6">

                <div class="flex flex-col-reverse sm:flex-row justify-between sm:justify-end items-stretch sm:items-center gap-3">
                    
                    <button @click="showModal = true" class="bg-[#22C55E] hover:bg-green-600 text-white px-4 py-2 rounded-lg font-bold flex items-center justify-center gap-2 shadow-sm transition-all text-sm w-full sm:w-auto">
                        <span class="text-lg">+</span> Tambah User
                    </button>
                    
                    <div class="relative w-full sm:w-64">
                        <input v-model="searchQuery" type="text" placeholder="Search..." class="border border-slate-300 rounded-lg py-2 px-4 w-full focus:outline-none focus:ring-2 focus:ring-sky-500 shadow-sm text-sm">
                    </div>

                </div>

                <div class="overflow-x-auto rounded-lg border border-slate-100 shadow-sm">
                    <table class="w-full text-left border-collapse min-w-[900px]">
                        <thead>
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
                                        <button @click="openEditModal(user)" class="text-blue-500 hover:text-blue-700 font-bold">✎</button>
                                        <button @click="deleteUser(user.id)" class="text-red-500 hover:text-red-700 font-bold">🗑</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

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
                            <span 
                                v-else 
                                v-html="link.label" 
                                class="min-w-[32px] h-8 flex items-center justify-center text-xs text-slate-400 cursor-not-allowed"
                            ></span>
                        </template>
                    </nav>
                </div>

            </div>
        </div>

        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="bg-white rounded-lg w-full max-w-2xl shadow-2xl overflow-hidden">
                <div class="bg-slate-600 p-4 text-white font-bold flex items-center">
                    <span class="flex-1 text-center pl-6">Tambah Pengguna Baru</span>
                    <button @click="showModal = false" class="text-white hover:text-gray-200">✕</button>
                </div>

                <form @submit.prevent="submit" class="p-6 space-y-4 max-h-[70vh] overflow-y-auto">
                    <div class="grid grid-cols-1 md:grid-cols-4 items-center gap-4">
                        <label class="font-bold text-sm text-slate-700">Nama Lengkap</label>
                        <input v-model="form.name" class="col-span-3 border p-2 rounded w-full" placeholder="Contoh: Rania" required>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 items-center gap-4">
                        <label class="font-bold text-sm text-slate-700">Nama OPD</label>
                        <select v-model="form.opd_id" class="col-span-3 border p-2 rounded bg-white w-full" required>
                            <option value="" disabled>-- Pilih OPD --</option>
                            <option v-for="opd in opds" :key="opd.id" :value="opd.id">
                                {{ opd.name }}
                            </option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 items-center gap-4">
                        <label class="font-bold text-sm text-slate-700">Email</label>
                        <input v-model="form.email" type="email" class="col-span-3 border p-2 rounded w-full" required>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 items-center gap-4">
                        <label class="font-bold text-sm text-slate-700">Password</label>
                        <div class="col-span-3 flex items-center gap-2 w-full">
                            <input v-model="form.password" type="password" class="flex-1 border p-2 rounded" required>
                            <span class="font-bold text-sm">General</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 items-center gap-4">
                        <label class="font-bold text-sm text-slate-700">Role</label>
                        <select v-model="form.role" class="col-span-3 border p-2 rounded bg-white w-full" required>
                            <option value="" disabled>-- Pilih Role --</option>
                            <option v-for="role in roles" :key="role.id" :value="role.name">
                                {{ role.name }}
                            </option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 items-center gap-4">
                        <label class="font-bold text-sm text-slate-700">Bidang</label>
                        <select v-model="form.team_id" class="col-span-3 border p-2 rounded w-full">
                            <option value="">Pilih Bidang</option>
                            <option v-for="team in teams" :key="team.id" :value="team.id">
                                {{ team.name }}
                            </option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 items-center gap-4">
                        <label class="font-bold text-sm text-slate-700">Status</label>
                        <select v-model="form.status" class="col-span-3 border p-2 rounded w-full">
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>

                    <hr class="my-4">
                    
                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" @click="showModal = false" class="px-6 py-2 bg-red-600 text-white font-bold rounded hover:bg-red-700 transition">
                            Batal
                        </button>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-bold rounded hover:bg-blue-700">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div v-if="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="bg-white rounded-lg w-full max-w-2xl shadow-2xl overflow-hidden">
                <div class="bg-slate-600 p-4 text-white font-bold flex justify-between items-center">
                    <span>Edit Pengguna</span>
                    <button @click="showEditModal = false" class="text-white hover:text-gray-200">✕</button>
                </div>

                <form @submit.prevent="updateSubmit" class="p-6 space-y-4 max-h-[70vh] overflow-y-auto">
                    <div class="grid grid-cols-1 md:grid-cols-4 items-center gap-4">
                        <label class="font-bold text-sm text-slate-700">Nama Lengkap</label>
                        <input v-model="editForm.name" class="col-span-3 border p-2 rounded w-full" required>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 items-center gap-4">
                        <label class="font-bold text-sm text-slate-700">Nama OPD</label>
                        <select v-model="editForm.opd_id" class="col-span-3 border p-2 rounded bg-white w-full" required>
                            <option value="" disabled>-- Pilih OPD --</option>
                            <option v-for="opd in opds" :key="opd.id" :value="opd.id">
                                {{ opd.name }}
                            </option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 items-center gap-4">
                        <label class="font-bold text-sm text-slate-700">Email</label>
                        <input v-model="editForm.email" type="email" class="col-span-3 border p-2 rounded w-full" required>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 items-center gap-4">
                        <label class="font-bold text-sm text-slate-700">Password</label>
                        <div class="col-span-3">
                            <input v-model="editForm.password" type="password" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500 outline-none" placeholder="...........................">
                            <p class="text-[10px] text-slate-500 mt-1 italic">*Kosongkan jika tidak ingin mengubah password lama</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 items-center gap-4">
                        <label class="font-bold text-sm text-slate-700">Role</label>
                        <select v-model="editForm.role" class="col-span-3 border p-2 rounded bg-white w-full" required>
                            <option value="" disabled>-- Pilih Role --</option>
                            <option v-for="role in roles" :key="role.id" :value="role.name">
                                {{ role.name }}
                            </option>
                        </select>
                    </div>

                    <div v-if="editForm.role === 'Katim' || editForm.role === 'Teknisi'" class="space-y-2">
                        <p class="text-[11px] font-bold text-slate-800">Bidang akan muncul jika role Teknis</p>
                        <div class="grid grid-cols-1 md:grid-cols-4 items-center gap-4">
                            <label class="font-bold text-sm text-slate-700">Bidang</label>
                            <select v-model="editForm.bidang" class="col-span-3 border p-2 rounded w-full">
                                <option value="">Pilih Bidang</option>
                                <option value="Infrastruktur">Infrastruktur</option>
                                <option value="Persandian">Persandian</option>
                                <option value="Aplikasi">Aplikasi</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 items-center gap-4">
                        <label class="font-bold text-sm text-slate-700">Status</label>
                        <select v-model="editForm.status" class="col-span-3 border p-2 rounded w-full">
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
                        <button type="button" @click="showEditModal = false" class="px-6 py-2 bg-red-600 text-white font-bold rounded shadow hover:bg-red-700">Batal</button>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-bold rounded shadow hover:bg-blue-700">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

    </AppLayout>
</template>