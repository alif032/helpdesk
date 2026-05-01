<script setup lang="ts">
import { useForm, Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';
import { ref } from 'vue';
import { computed } from 'vue';


const activePermissions = computed(() => {
    return props.permissions; 
});

// Definisikan Interface 
interface RoleForm {
    id: number | null;
    name: string;
    description: string;
    permissions: string[];
}

interface PermissionForm {
    name: string;
    module: string;
    description: string;
}

// Definisi props dari laravel
const props = defineProps<{
    roles: any[];
    permissions: any[]; 
}>();

// STATE KONTROL UI 
const showModal = ref(false);            
const showPermissionModal = ref(false);  
const isEditing = ref(false);            

// 2. FORM UTAMA (Ini yang tadi hilang/belum didefinisikan)
const form = useForm<RoleForm>({
    id: null,
    name: '',
    description: '',
    permissions: [],
});

// FORM KHUSUS PERMISSION NEW
const permissionForm = useForm<PermissionForm>({
    name: '',
    module: 'Ticket', // Default module
    description : '', // Deskripsi permission biasanya string, bukan array
});

// --- LOGIKA MODAL ROLE ---

// Fungsi membuka modal untuk Tambah Data
const openCreateModal = () => {
    isEditing.value = false;
    form.reset(); // Menghapus data lama agar modal bersih
    form.clearErrors();
    showModal.value = true;
};

// Fungsi membuka modal Edit 
const editRole = (role: any) => {
    isEditing.value = true;
    form.clearErrors();
    
    form.id = role.id;
    form.name = role.name;
    form.description = role.description || '';

    // PROSES MAPPING: Ambil hanya properti 'name' dari setiap object permission
    if (role.permissions) {
        form.permissions = role.permissions.map((p: any) => p.name);
    } else {
        form.permissions = [];
    }
    
    showModal.value = true;
};

// Fungsi Submit
const submit = () => {
    if (isEditing.value) {
        // Gunakan form.post tapi tambahkan query _method=PUT
        // Ini adalah cara paling aman di Laravel agar data terkirim sempurna
        form.post(`/admin/roles/${form.id}?_method=PUT`, {
            onSuccess: () => {
                showModal.value = false;
                alert('Role berhasil diperbarui!');
                form.reset();
            },
            onError: (err) => {
                console.log(err);
                alert('Gagal update, cek console log');
            }
        });
    } else {
        form.post('/admin/roles', {
            onSuccess: () => {
                showModal.value = false;
                alert('Role berhasil disimpan!');
                form.reset();
            }
        });
    }
};

// LOGIKA PERMISSION BARU
const openPermissionModal = () => {
    permissionForm.reset();
    showPermissionModal.value = true;
};

const submitPermission = () => {
    // URL ini harus SAMA dengan gabungan prefix + route di web.php
    permissionForm.post('/admin/permissions/store', { 
        onSuccess: () => {
            showPermissionModal.value = false;
            permissionForm.reset();
            alert('Izin berhasil ditambahkan!');
        },
        onError: (err) => {
            console.log(err); // Untuk melihat jika ada error validasi
        }
    });
};

const deleteRole = (id: number) => {
    if (confirm('Apakah Anda yakin ingin menghapus role ini?')) {
        // Logika hapus
        form.delete(`/admin/roles/${id}`, { preserveScroll: true });
    }
};

//FUNGSI MENGHAPUS PERMISSION DARI DATABASE
const deletePermission = (id: number) => {
    if (confirm('Yakin ingin menghapus izin ini?')) {
        form.delete(`/admin/permissions/${id}`, {
            preserveScroll: true,
            onSuccess: () => {
                // Opsi A: Refresh halaman secara paksa agar data sinkron
                window.location.reload(); 
                
                // Opsi B: Jika pakai Modal, pastikan list-nya diupdate
                alert('Izin berhasil dihapus!');
            },
            onError: () => {
                alert('Gagal menghapus, cek console');
            }
        });
    }
};
</script>

<template>
    <AppLayout title="Management Role & Permission">
        <div class="p-6 bg-slate-100 min-h-screen font-sans text-slate-900 flex justify-center">
            <div class="max-w-3xl w-full bg-white shadow-md border border-gray-300 rounded-sm overflow-hidden self-start">
                
                <div class="bg-[#3B82F6] py-3 border-b border-blue-600">
                    <h1 class="text-white font-bold text-center text-lg tracking-wide uppercase">Management Role & Permission</h1>
                </div>

                <div class="p-4 flex items-center justify-start gap-4">
                    <button @click="openCreateModal" class="bg-[#22C55E] text-white px-3 py-1.5 rounded-sm flex items-center gap-2 font-semibold text-[11px] hover:bg-green-600 shadow-sm transition-all whitespace-nowrap">
                        <span class="text-base">+</span> Tambah Role & Permission
                    </button>
                </div>

                <div class="px-4 pb-4">
                    <div class="border-t border-gray-200 overflow-x-auto">
                        <table class="w-full table-fixed border-collapse"> 
                            <thead>
                                <tr class="border-b border-gray-300 bg-gray-50 text-center">
                                    <th class="p-3 text-xs font-bold text-black w-[18%]">Nama Role</th>
                                    <th class="p-3 text-xs font-bold text-black w-[35%] text-left">Deskripsi</th>
                                    <th class="p-3 text-xs font-bold text-black w-[12%]">Status</th>
                                    <th class="p-3 text-xs font-bold text-black w-[20%]">Terakhir Update</th>
                                    <th class="p-3 text-xs font-bold text-black w-[15%]">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="role in roles" :key="role.id" class="border-b border-gray-200 hover:bg-gray-50 transition-colors text-center align-middle">
                                    <td class="p-3 text-xs font-bold text-gray-800">{{ role.name }}</td>
                                    <td class="p-3 pr-1 text-xs text-gray-600 text-left whitespace-pre-line">
                                        {{ role.description || '-' }}
                                    </td>
                                    <td class="p-3 text-xs font-semibold text-green-600">AKTIF</td>
                                    <td class="p-3 text-[11px] text-gray-500 font-medium">
                                        {{ new Date(role.updated_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) }}
                                    </td>
                                    <td class="p-3">
                                        <div class="flex justify-center gap-3">
                                            <button @click="editRole(role)" class="text-gray-700 hover:text-blue-600">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z"/></svg>
                                            </button>
                                            <button @click="deleteRole(role.id)" class="text-gray-700 hover:text-red-600">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/><path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1-1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div v-if="showModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
                    <div class="bg-white w-full max-w-lg rounded-sm shadow-xl overflow-hidden border border-gray-300">
                        <div class="bg-[#3B82F6] px-4 py-3 flex justify-between items-center">
                            <h2 class="text-white font-bold text-sm uppercase tracking-wider">
                                {{ isEditing ? 'Edit Role & Permission' : 'Tambah Role & Permission' }}
                            </h2>
                            <button @click="showModal = false" class="text-white text-xl">&times;</button>
                        </div>

                        <form @submit.prevent="submit" class="p-5 space-y-4">
                            <div class="grid grid-cols-3 items-center">
                                <label class="text-xs font-bold text-gray-700">Nama Role</label>
                                <input v-model="form.name" type="text" class="col-span-2 border border-gray-300 p-1.5 text-xs outline-none" placeholder="Contoh: Helpdesk">
                            </div>

                            <div class="grid grid-cols-3 items-center">
                                <label class="text-xs font-bold text-gray-700">Deskripsi</label>
                                <input v-model="form.description" type="text" class="col-span-2 border border-gray-300 p-1.5 text-xs outline-none">
                            </div>

                            <div>
                                <button 
                                    v-if="!isEditing" 
                                    type="button" 
                                    @click="openPermissionModal" 
                                    class="text-green-500 font-bold text-[11px] mb-2 hover:underline"
                                > 
                                    (+ Tambah Permission) 
                                </button>
                                
                               <div class="border border-gray-200 p-3 h-48 overflow-y-auto bg-gray-50">
                                    <div class="flex flex-col gap-2"> 
                                        <div v-for="perm in activePermissions" :key="perm.id" class="flex items-center justify-between group border-b border-gray-100 pb-1">  
                                            <label class="flex items-center gap-2 cursor-pointer grow">
                                                <input 
                                                    type="checkbox" 
                                                    :value="perm.name" 
                                                    v-model="form.permissions" 
                                                    class="w-3.5 h-3.5 text-blue-600 rounded">
                                                <span class="text-[11px] text-gray-600">{{ perm.name }}</span>
                                            </label>

                                            <button 
                                                type="button" 
                                                @click="deletePermission(perm.id)"
                                                class="text-red-500 hover:text-red-700 p-1"
                                                title="Hapus Izin Permanen">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                                    <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/>
                                                    <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1-1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/>
                                                </svg>
                                            </button>
                                            </div>
                                    </div>
                                </div>
                                </div>
                               

                            <div class="flex justify-end gap-2 pt-2">
                                <button type="submit" :disabled="form.processing" class="bg-[#3B82F6] text-white px-6 py-1.5 text-xs font-bold rounded-sm hover:bg-blue-700">
                                    {{ isEditing ? 'UPDATE' : 'SIMPAN' }}
                                </button>
                                <button type="button" @click="showModal = false" class="bg-[#EF4444] text-white px-6 py-1.5 text-xs font-bold rounded-sm">
                                    BATAL
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div v-if="showPermissionModal" class="fixed inset-0 bg-black/60 flex items-center justify-center z-[1000] backdrop-blur-sm">
                    <div class="bg-white rounded shadow-2xl w-full max-w-md border border-gray-300">
                        <div class="bg-blue-600 p-3 flex justify-between items-center">
                            <h2 class="text-white font-bold text-sm uppercase">Tambah Permission Baru</h2>
                            <button @click="showPermissionModal = false" class="text-white text-2xl">&times;</button>
                        </div>

                        <div class="p-6 space-y-4">
                            <div class="grid grid-cols-3 items-center">
                                <label class="text-xs font-bold">Nama Permission</label>
                                <input v-model="permissionForm.name" type="text" placeholder="Contoh: Edit Ticket" class="col-span-2 border p-2 text-xs outline-none">
                            </div>

                            <div class="grid grid-cols-3 items-center">
                                <label class="text-xs font-bold">Deskripsi</label>
                                <input v-model="permissionForm.description" type="text" placeholder="Penjelasan singkat" class="col-span-2 border p-2 text-xs outline-none">
                            </div>

                            <div class="flex justify-end gap-2 pt-4">
                                <button @click="submitPermission" type="button" :disabled="permissionForm.processing" class="bg-blue-600 text-white px-6 py-1.5 rounded font-bold text-xs hover:bg-blue-700">
                                    SIMPAN
                                </button>
                                <button @click="showPermissionModal = false" type="button" class="bg-red-600 text-white px-6 py-1.5 rounded font-bold text-xs">
                                    BATAL
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AppLayout>
</template>