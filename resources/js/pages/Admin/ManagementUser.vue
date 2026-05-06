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

// Fungsi untuk melakukan debouncing pencarian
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

// State untuk pop-up sukses
const showSuccessModal = ref(false);
const successMessage = ref('');

// --- STATE MODAL BARU ---
const showIncompleteModal = ref(false);     
const showCancelConfirmModal = ref(false);  
const showDeleteConfirmModal = ref(false);  
const cancelType = ref(''); // Mengetahui apakah membatalkan tambah atau edit
const deleteConfirmName = ref('');
const userToDelete = ref(null);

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

// --- LOGIKA VALIDASI SEBELUM SIMPAN ---
const validateAndSubmit = () => {
    if (!form.name || !form.email || !form.opd_id || !form.role || !form.password) {
        showIncompleteModal.value = true;
        return;
    }
    submit();
};

const validateAndUpdate = () => {
    if (!editForm.name || !editForm.email || !editForm.opd_id || !editForm.role) {
        showIncompleteModal.value = true;
        return;
    }
    updateSubmit();
};

// --- LOGIKA BATAL ---
const triggerCancelAdd = () => {
    cancelType.value = 'add';
    showCancelConfirmModal.value = true;
};

const triggerCancelEdit = () => {
    cancelType.value = 'edit';
    showCancelConfirmModal.value = true;
};

const confirmCancel = () => {
    if (cancelType.value === 'add') {
        showModal.value = false;
        form.reset();
    } else {
        showEditModal.value = false;
        editForm.reset();
    }
    showCancelConfirmModal.value = false;
};

// --- LOGIKA HAPUS ---
const openDeleteModal = (user) => {
    userToDelete.value = user;
    deleteConfirmName.value = '';
    showDeleteConfirmModal.value = true;
};

const confirmDelete = () => {
    if (deleteConfirmName.value === userToDelete.value.name) {
        router.delete(`/admin/users/${userToDelete.value.id}`, {
            onSuccess: () => {
                showDeleteConfirmModal.value = false;
            }
        });
    } else {
        alert('Konfirmasi nama user tidak sesuai!');
    }
};

// Menyimpan data pengguna baru
const submit = () => {
    form.post('/admin/users', { 
        onSuccess: () => {
            showModal.value = false;
            form.reset();
            successMessage.value = 'User berhasil ditambahkan ke sistem. Data pengguna baru telah tersimpan.';
            showSuccessModal.value = true;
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
            successMessage.value = 'Akun berhasil diperbarui. Data pengguna telah tersimpan.'; 
            showSuccessModal.value = true;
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
                                        <button @click="openDeleteModal(user)" class="text-red-500 hover:text-red-700 font-bold">🗑</button>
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

        <Teleport to="body">
            <div v-if="showModal" class="fixed inset-0 z-[100] flex items-center justify-center bg-black/50 p-4 backdrop-blur-sm">
                <div class="bg-white rounded-lg w-full max-w-2xl shadow-2xl overflow-hidden">
                    <div class="bg-slate-600 p-4 text-white font-bold flex items-center">
                        <span class="flex-1 text-center pl-6">Tambah Pengguna Baru</span>
                        <button @click="triggerCancelAdd" class="text-white hover:text-gray-200">✕</button>
                    </div>

                    <form @submit.prevent="validateAndSubmit" class="p-6 space-y-4 max-h-[70vh] overflow-y-auto">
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
                            <button type="button" @click="triggerCancelAdd" class="px-6 py-2 bg-red-600 text-white font-bold rounded hover:bg-red-700 transition">
                                Batal
                            </button>
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-bold rounded hover:bg-blue-700">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>

        <Teleport to="body">
            <div v-if="showEditModal" class="fixed inset-0 z-[100] flex items-center justify-center bg-black/50 p-4 backdrop-blur-sm">
                <div class="bg-white rounded-lg w-full max-w-2xl shadow-2xl overflow-hidden">
                    <div class="bg-slate-600 p-4 text-white font-bold flex justify-between items-center">
                        <span>Edit Pengguna</span>
                        <button @click="triggerCancelEdit" class="text-white hover:text-gray-200">✕</button>
                    </div>

                    <form @submit.prevent="validateAndUpdate" class="p-6 space-y-4 max-h-[70vh] overflow-y-auto">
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
                            <button type="button" @click="triggerCancelEdit" class="px-6 py-2 bg-red-600 text-white font-bold rounded shadow hover:bg-red-700">Batal</button>
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-bold rounded shadow hover:bg-blue-700">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>

        <Teleport to="body">
            <div v-if="showSuccessModal" class="fixed inset-0 z-[200] flex items-center justify-center bg-black/50 p-4 backdrop-blur-sm">
                <div class="bg-white p-6 rounded-2xl shadow-2xl max-w-sm w-full mx-4 text-center border-2 border-green-500">
                    <div class="flex justify-center mb-4">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center text-green-600 animate-bounce">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 8" />
                            </svg>
                        </div>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Berhasil</h2>
                    <p class="text-gray-600 mb-6 text-sm leading-relaxed">{{ successMessage }}</p>
                    <button @click="showSuccessModal = false" class="w-full bg-green-500 text-white py-3 px-6 rounded-lg font-bold hover:bg-green-600 transition duration-200 shadow-md">
                        OK
                    </button>
                </div>
            </div>
        </Teleport>

        <Teleport to="body">
            <div v-if="showIncompleteModal" class="fixed inset-0 z-[250] flex items-center justify-center bg-black/40 backdrop-blur-sm">
                <div class="bg-white rounded-[30px] border-2 border-yellow-400 w-full max-w-md p-8 text-center shadow-2xl">
                    <div class="flex justify-center mb-4">
                        <span class="text-5xl">🔔</span>
                    </div>
                    <h2 class="text-2xl font-black text-slate-800 mb-2">Lengkapi Data</h2>
                    <p class="text-slate-600 mb-8 leading-relaxed">
                        Form belum lengkap, harap isi semua kolom yang diperlukan sebelum menyimpan!
                    </p>
                    <button @click="showIncompleteModal = false" class="bg-yellow-500 hover:bg-yellow-600 text-white px-10 py-2 rounded-xl font-bold transition">
                        Kembali
                    </button>
                </div>
            </div>
        </Teleport>

        <Teleport to="body">
            <div v-if="showCancelConfirmModal" class="fixed inset-0 z-[250] flex items-center justify-center bg-black/40 backdrop-blur-sm">
                <div class="bg-white rounded-[30px] border-2 border-orange-500 w-full max-w-md p-8 text-center shadow-2xl">
                    <div class="flex justify-center mb-4">
                        <div class="bg-orange-500 text-white rounded-full w-14 h-14 flex items-center justify-center text-xl font-bold">✕</div>
                    </div>
                    <h2 class="text-2xl font-black text-slate-800 mb-2">Batalkan Pengisian</h2>
                    <p class="text-slate-600 mb-8">
                        Data yang sudah diubah tidak akan disimpan. Apakah Anda yakin ingin membatalkannya?
                    </p>
                    <div class="flex gap-3 justify-center">
                        <button @click="confirmCancel" class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-2.5 rounded-xl font-bold transition text-sm">
                            Ya, Batalkan
                        </button>
                        <button @click="showCancelConfirmModal = false" class="bg-slate-300 hover:bg-slate-400 text-slate-800 px-5 py-2.5 rounded-xl font-bold transition text-sm">
                            Tidak, Kembali
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>

        <Teleport to="body">
            <div v-if="showDeleteConfirmModal" class="fixed inset-0 z-[250] flex items-center justify-center bg-black/40 backdrop-blur-sm">
                <div class="bg-white rounded-[30px] w-full max-w-lg p-8 shadow-2xl border border-slate-200">
                    <h2 class="text-2xl font-black text-center text-slate-800 mb-4">Hapus Pengguna</h2>
                    <div class="flex justify-center mb-4 text-red-500">
                        <div class="border-2 border-red-500 rounded-lg p-2">
                            <span class="text-2xl">⚠️</span>
                        </div>
                    </div>
                    <p class="text-center text-slate-700 font-medium mb-2">
                        Apakah Anda Yakin Ingin Menghapus user <br>
                        <span class="font-black text-slate-900">'{{ userToDelete?.name }}'</span>?
                    </p>
                    <p class="text-center text-[10px] text-slate-500 mb-6">
                        Menghapus user akan menghilangkan akses dan datanya. Aksi ini tidak dapat dibatalkan.
                    </p>
                    
                    <div class="space-y-4 mb-8">
                        <div>
                            <label class="text-xs font-bold text-slate-600">Setel status menjadi :</label>
                            <input type="text" value="Non - Aktif" disabled class="w-full border bg-slate-50 p-2 rounded mt-1 text-sm text-slate-400">
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-600 uppercase">Konfirmasi nama user :</label>
                            <input v-model="deleteConfirmName" type="text" :placeholder="userToDelete?.name" class="w-full border p-2 rounded mt-1 text-sm outline-none focus:ring-2 focus:ring-red-500">
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <button @click="confirmDelete" :disabled="deleteConfirmName !== userToDelete?.name" 
                            class="flex-1 bg-red-600 hover:bg-red-700 disabled:bg-red-300 text-white font-bold py-3 rounded-xl transition">
                            Hapus
                        </button>
                        <button @click="showDeleteConfirmModal = false" class="flex-1 bg-gray-200 hover:bg-gray-300 text-slate-700 font-bold py-3 rounded-xl transition">
                            Batal
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>
        
    </AppLayout>
</template>