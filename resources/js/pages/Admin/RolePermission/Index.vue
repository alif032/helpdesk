<script setup lang="ts">
import { useForm, Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';
import { ref, computed, watch } from 'vue';

// --- IMPORT PARTIALS ---
import RoleTable from './Partials/RoleTable.vue';
import RoleModal from './Partials/RoleModal.vue';
import PermissionModal from './Partials/PermissionModal.vue';
import DialogModals from './Partials/DialogModals.vue';

// --- INTERFACES ---
interface RoleForm { id: number | null; name: string; description: string; permissions: string[]; }
interface PermissionForm { name: string; module: string; description: string; }

// --- PROPS ---
const props = defineProps<{ roles: any[]; permissions: any[]; }>();

// --- STATE KONTROL UI ---
const showModal = ref(false);            
const showPermissionModal = ref(false);  
const isEditing = ref(false);            

// --- STATE NOTIFIKASI ---
const showSuccessModal = ref(false);
const successMessage = ref('');
const showIncompleteModal = ref(false);
const showCancelConfirmModal = ref(false);
const showDeleteConfirmModal = ref(false);
const cancelType = ref<'role' | 'permission' | null>(null);
const itemToDelete = ref<{ type: 'role' | 'permission'; id: number; name: string } | null>(null);
const deleteConfirmName = ref('');

// --- FORM STATE ---
const form = useForm<RoleForm>({ id: null, name: '', description: '', permissions: [], });
const permissionForm = useForm<PermissionForm>({ name: '', module: 'Ticket', description : '', });

// Fungsi Role Edit dan submit
const openCreateModal = () => { isEditing.value = false; form.reset(); form.clearErrors(); showModal.value = true; };

const editRole = (role: any) => {
    isEditing.value = true; form.clearErrors(); form.id = role.id; form.name = role.name; form.description = role.description || '';
    form.permissions = role.permissions ? role.permissions.map((p: any) => p.name) : [];
    showModal.value = true;
};

const submit = () => {
    const url = isEditing.value ? `/admin/roles/${form.id}?_method=PUT` : '/admin/roles';
    form.post(url, { onSuccess: () => { showModal.value = false; successMessage.value = isEditing.value ? 'Role berhasil diperbarui!' : 'Role berhasil disimpan!'; showSuccessModal.value = true; form.reset(); } });
};

const validateAndSubmit = () => { if (!form.name) { showIncompleteModal.value = true; return; } submit(); };


const triggerCancelRole = () => {
    cancelType.value = 'role';
    showCancelConfirmModal.value = true;
};

// Fungsi Permission
const openPermissionModal = () => { 
    permissionForm.reset(); 
    showModal.value = false; // Tutup modal Role agar tidak numpuk backdrop
    setTimeout(() => { showPermissionModal.value = true; }, 100); 
};

//Mengirimkan data Permission baru ke backend menggunakan POST
const submitPermission = () => {
    permissionForm.post('/admin/permissions/store', { 
        onSuccess: () => { 
            showPermissionModal.value = false; 
            permissionForm.reset(); 
            successMessage.value = 'Izin berhasil ditambahkan!'; 
            showSuccessModal.value = true; 
            showModal.value = true; // Balik ke modal Role
        } 
    });
};

// Fungsi Validasi nama permission dan Pop-up
const validateAndSubmitPermission = () => { if (!permissionForm.name) { showIncompleteModal.value = true; return; } submitPermission(); };
const triggerCancelPermission = () => { cancelType.value = 'permission'; showCancelConfirmModal.value = true; };

// Fungsi Global (Cancel & Delete)
const confirmCancel = () => {
    if (cancelType.value === 'role') { showModal.value = false; form.reset(); } 
    else { showPermissionModal.value = false; permissionForm.reset(); showModal.value = true; }
    showCancelConfirmModal.value = false;
};

//Fungsi Konfirmasi Hapus Data
const openDeleteModal = (type: 'role' | 'permission', item: any) => {
    itemToDelete.value = { type, id: item.id, name: item.name }; deleteConfirmName.value = ''; showDeleteConfirmModal.value = true;
};

//Fungsi Proses Pengahpusan Data ke server
const confirmDelete = () => {
    if (!itemToDelete.value || deleteConfirmName.value !== itemToDelete.value.name) return;
    const url = itemToDelete.value.type === 'role' ? `/admin/roles/${itemToDelete.value.id}` : `/admin/permissions/${itemToDelete.value.id}`;
    form.delete(url, { onSuccess: () => { showDeleteConfirmModal.value = false; successMessage.value = itemToDelete.value?.type === 'role' ? 'Role berhasil dihapus!' : 'Izin berhasil dihapus!'; showSuccessModal.value = true; if(itemToDelete.value?.type === 'permission') window.location.reload(); } });
};

// --- WATCHER (SCROLL LOCK) ---
watch(() => [showModal.value, showPermissionModal.value, showDeleteConfirmModal.value, showCancelConfirmModal.value, showSuccessModal.value], (states) => {
    if (states.some(state => state === true)) {
        document.body.style.overflow = 'hidden';
    } else {
        document.body.style.overflow = 'unset';
    }
});
</script>

<template>
    <AppLayout title="Management Role & Permission">
        <div class="p-6 bg-slate-100 min-h-screen font-sans text-slate-900 flex justify-center">
            <div class="max-w-3xl w-full bg-white shadow-md border border-gray-300 rounded-sm overflow-hidden self-start">
                
                <div class="bg-[#3B82F6] py-3 border-b border-blue-600">
                    <h1 class="text-white font-bold text-center text-lg tracking-wide uppercase">Management Role & Permission</h1>
                </div>

                <!-- TOMBOL AKSI Tambah Role & Permission" untuk pembuatan data baru -->
                <div class="p-4 flex items-center justify-start gap-4">
                    <button @click="openCreateModal" class="bg-[#22C55E] text-white px-3 py-1.5 rounded-sm flex items-center gap-2 font-semibold text-[11px] hover:bg-green-600 shadow-sm transition-all">
                        <span class="text-base">+</span> Tambah Role & Permission
                    </button>
                </div>

                <!-- TABEL DATA: Menampilkan daftar list tabel -->
                <RoleTable 
                    :roles="roles" 
                    @edit="editRole" 
                    @delete="openDeleteModal" 
                />

                <!-- MODAL FORM ROLE: Jendela input data Role -->
                <RoleModal 
                    :show="showModal" 
                    :is-editing="isEditing" 
                    :form="form" 
                    :permissions="permissions"
                    @close="triggerCancelRole"
                    @submit="validateAndSubmit" 
                    @open-permission="openPermissionModal" 
                    @delete-perm="openDeleteModal"
                />

                <!-- MODAL FORM PERMISSION -->
                <PermissionModal 
                    :show="showPermissionModal" 
                    :form="permissionForm" 
                    @close="triggerCancelPermission" 
                    @submit="validateAndSubmitPermission"
                />

                <!-- popup notifikasi sistem seperti sukses simpan, gagal validasi, konfirmasi batal, dan konfirmasi hapus data keselamatan -->
                <DialogModals 
                    :success="showSuccessModal" 
                    :success-msg="successMessage" 
                    @close-success="showSuccessModal = false"
                    :incomplete="showIncompleteModal" 
                    @close-incomplete="showIncompleteModal = false"
                    :cancel="showCancelConfirmModal" 
                    @confirm-cancel="confirmCancel" 
                    @close-cancel="showCancelConfirmModal = false"
                    :delete-modal="showDeleteConfirmModal" 
                    :item-to-delete="itemToDelete" 
                    v-model:confirm-name="deleteConfirmName" 
                    @confirm-delete="confirmDelete" 
                    @close-delete="showDeleteConfirmModal = false"
                />
            </div>
        </div>
    </AppLayout>
</template>