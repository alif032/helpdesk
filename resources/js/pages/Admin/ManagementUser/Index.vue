<script setup>
import { ref, computed, watch } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/app/AppSidebarLayout.vue'; 
import UserTable from './Partials/UserTable.vue';
import UserModal from './Partials/UserModal.vue';
import DialogModals from './Partials/DialogModals.vue';

const props = defineProps({
    users: Object,
    roles: Array,
    opds: Array, 
    teams: Array,
    filters: Object
});

const searchQuery = ref(props.filters?.search || '');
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

const filteredUsers = computed(() => {
    let results = props.users.data;
    return [...results].sort((a, b) => a.id - b.id); 
});

// State Management
const showModal = ref(false);
const showEditModal = ref(false);
const showSuccessModal = ref(false);
const successMessage = ref('');
const showIncompleteModal = ref(false);     
const showCancelConfirmModal = ref(false);  
const showDeleteConfirmModal = ref(false);  
const cancelType = ref(''); 
const userToDelete = ref(null);
const editingUser = ref(null);

// Actions
const openEditModal = (user) => {
    editingUser.value = user;
    showEditModal.value = true;
};

const openDeleteModal = (user) => {
    userToDelete.value = user;
    showDeleteConfirmModal.value = true;
};

const handleSuccess = (msg) => {
    successMessage.value = msg;
    showSuccessModal.value = true;
};

const triggerCancel = (type) => {
    cancelType.value = type;
    showCancelConfirmModal.value = true;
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

                <!-- TABEL USER  -->
                <UserTable 
                    :users="users" 
                    :filtered-users="filteredUsers" 
                    @edit="openEditModal" 
                    @delete="openDeleteModal" 
                />

            </div>
        </div>

        <!-- Proses untuk pengisian data akun user baru dan lama  -->
        <UserModal 
            v-if="showModal || showEditModal"
            :is-open="showModal"
            :is-edit-open="showEditModal"
            :editing-user="editingUser"
            :roles="roles"
            :opds="opds"
            :teams="teams"
            @close-add="showModal = false"
            @close-edit="showEditModal = false"
            @cancel-add="triggerCancel('add')"
            @cancel-edit="triggerCancel('edit')"
            @show-incomplete="showIncompleteModal = true"
            @success="handleSuccess"
        />

        <!-- Notifikasi Pop-up  -->
        <DialogModals 
            :show-success="showSuccessModal"
            :success-message="successMessage"
            :show-incomplete="showIncompleteModal"
            :show-cancel-confirm="showCancelConfirmModal"
            :show-delete-confirm="showDeleteConfirmModal"
            :user-to-delete="userToDelete"
            :cancel-type="cancelType"
            @close-success="showSuccessModal = false"
            @close-incomplete="showIncompleteModal = false"
            @close-cancel="showCancelConfirmModal = false"
            @close-delete="showDeleteConfirmModal = false"
            @confirm-cancel-add="showModal = false"
            @confirm-cancel-edit="showEditModal = false"
        />
    </AppLayout>
</template>