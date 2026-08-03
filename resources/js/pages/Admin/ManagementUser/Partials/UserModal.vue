<script setup>
import { useForm } from '@inertiajs/vue3';
import { watch } from 'vue';

const props = defineProps({
    isOpen: Boolean,
    isEditOpen: Boolean,
    editingUser: Object,
    roles: Array,
    opds: Array,
    teams: Array
});

const emit = defineEmits(['close-add', 'close-edit', 'cancel-add', 'cancel-edit', 'show-incomplete', 'success']);

//menampung data pembuatan user baru beserta nilai defaultnya
const form = useForm({
    name: '', opd_id: '', email: '', password: '', role: '', team_id: '', status: 'Aktif' 
});

const editForm = useForm({ 
    id: null, name: '', opd_id: '', email: '', password: '', role: '', team_id: '', status: 'Aktif'
});

// Watcher untuk sinkronisasi data saat Edit Modal dibuka
watch(
    // Pantau perubahan isEditOpen ATAU editingUser secara spesifik
    () => [props.isEditOpen, props.editingUser], 
    ([isOpen, user]) => {
        if (isOpen && user) {
            // Reset form sebelum mengisi agar tidak ada data nyangkut
            editForm.clearErrors(); 
            
            editForm.id = user.id;
            editForm.name = user.name;
            editForm.opd_id = user.opd_id || ''; 
            editForm.email = user.email || '';
            
            // Logika Role
            editForm.role = user.roles && user.roles.length > 0 
                ? (typeof user.roles[0] === 'object' ? user.roles[0].name : user.roles[0]) 
                : 'Client';
                
            editForm.team_id = user.team_id || '';
            editForm.status = user.status || 'Aktif';
            editForm.password = ''; // Pastikan password kosong saat buka modal edit
        }
    }, 
    { immediate: true, deep: true } // Penting agar data langsung terdeteksi
);

//Memvalidasi kelengkapan form tambah
const validateAndSubmit = () => {
    if (!form.name || !form.email || !form.opd_id || !form.role || !form.password) {
        emit('show-incomplete');
        return;
    }
    form.post('/admin/users', { 
        onSuccess: () => {
            emit('close-add');
            form.reset();
            emit('success', 'User berhasil ditambahkan ke sistem. Data pengguna baru telah tersimpan.');
        },
        onError: () => alert('Gagal! Pastikan data unik.')
    });
};

//Memvalidasi kelengkapan data form ubah
const validateAndUpdate = () => {
    if (!editForm.name || !editForm.email || !editForm.opd_id || !editForm.role) {
        emit('show-incomplete');
        return;
    }
    editForm.post(`/admin/users/${editForm.id}/update`, {
        onSuccess: () => {
            emit('close-edit');
            emit('success', 'Akun berhasil diperbarui. Data pengguna telah tersimpan.');
        },
        onError: () => alert('Gagal! Cek kembali input Anda.')
    });
};
</script>

<template>
    <Teleport to="body">
        <!-- MODAL TAMBAH USER (ADD MODAL) -->
        <div v-if="isOpen" class="fixed inset-0 z-[100] flex items-center justify-center bg-black/50 p-4 backdrop-blur-sm">
            <div class="bg-white rounded-lg w-full max-w-2xl shadow-2xl overflow-hidden">
                <div class="bg-slate-600 p-4 text-white font-bold flex items-center">
                    <span class="flex-1 text-center pl-6">Tambah Pengguna Baru</span>
                    <button @click="$emit('cancel-add')" class="text-white hover:text-gray-200">✕</button>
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
                            <option v-for="opd in opds" :key="opd.id" :value="opd.id">{{ opd.name }}</option>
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
                            <option v-for="role in roles" :key="role.id" :value="role.name">{{ role.name }}</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-4 items-center gap-4">
                        <label class="font-bold text-sm text-slate-700">Bidang</label>
                        <select v-model="form.team_id" class="col-span-3 border p-2 rounded w-full">
                            <option value="">Pilih Bidang</option>
                            <option v-for="team in teams" :key="team.id" :value="team.id">{{ team.name }}</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-4 items-center gap-4">
                        <label class="font-bold text-sm text-slate-700">Status</label>
                        <select v-model="form.status" class="col-span-3 border p-2 rounded w-full">
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" @click="$emit('cancel-add')" class="px-6 py-2 bg-red-600 text-white font-bold rounded hover:bg-red-700 transition">Batal</button>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-bold rounded hover:bg-blue-700">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL EDIT USER (EDIT MODAL) -->
        <div v-if="isEditOpen" class="fixed inset-0 z-[100] flex items-center justify-center bg-black/50 p-4 backdrop-blur-sm">
            <div class="bg-white rounded-lg w-full max-w-2xl shadow-2xl overflow-hidden">
                <div class="bg-slate-600 p-4 text-white font-bold flex justify-between items-center">
                    <span>Edit Pengguna</span>
                    <button @click="$emit('cancel-edit')" class="text-white hover:text-gray-200">✕</button>
                </div>
                <form @submit.prevent="validateAndUpdate" class="p-6 space-y-4 max-h-[70vh] overflow-y-auto">
                    <div class="grid grid-cols-1 md:grid-cols-4 items-center gap-4">
                        <label class="font-bold text-sm text-slate-700">Nama Lengkap</label>
                        <input v-model="editForm.name" class="col-span-3 border p-2 rounded w-full" required>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-4 items-center gap-4">
                        <label class="font-bold text-sm text-slate-700">Nama OPD</label>
                        <select v-model="editForm.opd_id" class="col-span-3 border p-2 rounded bg-white w-full" required>
                            <option v-for="opd in opds" :key="opd.id" :value="opd.id">{{ opd.name }}</option>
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
                            <option v-for="role in roles" :key="role.id" :value="role.name">{{ role.name }}</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-4 items-center gap-4">
                        <label class="font-bold text-sm text-slate-700">Status</label>
                        <select v-model="editForm.status" class="col-span-3 border p-2 rounded w-full">
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                    <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
                        <button type="button" @click="$emit('cancel-edit')" class="px-6 py-2 bg-red-600 text-white font-bold rounded shadow hover:bg-red-700">Batal</button>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-bold rounded shadow hover:bg-blue-700">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </Teleport>
</template>