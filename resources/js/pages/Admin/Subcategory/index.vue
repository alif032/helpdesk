<script setup>
import { ref } from 'vue';
import { useForm , router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';
import SubcategoryTable from './Partials/SubcategoryTable.vue';
import SubcategoryModal from './Partials/SubcategoryModal.vue';
import Swal from 'sweetalert2';

// Mengambil data yang dilempar dari SubcategoryController@index
const props = defineProps({
    subcategories: Array,
    teams: Array
});

// State management untuk mengontrol modal
const isModalOpen = ref(false);
const isEditMode = ref(false);
const selectedSubcategory = ref(null);

const deleteForm = useForm({});

// Fungsi membuka modal saat klik Tambah
const handleCreate = () => {
    isEditMode.value = false;
    selectedSubcategory.value = null;
    isModalOpen.value = true;
};

// Fungsi membuka modal saat klik Edit di SubcategoryTable
const handleEdit = (sub) => {
    isEditMode.value = true;
    selectedSubcategory.value = sub;
    isModalOpen.value = true;
};

// Fungsi Hapus Data
const handleDelete = (id) => {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Data akan dihapus permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!'
    }).then((result) => {
        if (result.isConfirmed) {
            // Menggunakan router yang sudah diimpor
            router.delete(`/admin/subcategories/${id}`, {
                onSuccess: () => {
                    Swal.fire('Terhapus!', 'Data berhasil dihapus.', 'success');
                },
                onError: () => {
                    Swal.fire('Gagal!', 'Terjadi kesalahan saat menghapus.', 'error');
                }
            });
        }
    });
};
</script>

<template>
  <AppLayout>
    <div class="py-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <div class="p-6 bg-white rounded-xl shadow-md border border-gray-100">
            
            <div class="sm:flex sm:items-center sm:justify-between mb-6 pb-5 border-b border-gray-100">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Master Data Subkategori</h1>
                    <p class="mt-1 text-sm text-gray-500">Kelola daftar subkategori masalah pengaduan tiket beserta tim penanggung jawabnya.</p>
                </div>
                <div class="mt-4 sm:mt-0">
                    <button @click="handleCreate" class="inline-flex items-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded shadow transition duration-150 ease-in-out">
                        + Tambah Subkategori
                    </button>
                </div>
            </div>

            <SubcategoryTable 
                :subcategories="subcategories" 
                @edit="handleEdit" 
                @delete="handleDelete" 
            />

            <SubcategoryModal 
                :is-open="isModalOpen" 
                :edit-mode="isEditMode" 
                :subcategory-data="selectedSubcategory" 
                :teams="teams" 
                @close="isModalOpen = false" 
            />

        </div>
    </div>
    </AppLayout>
</template>