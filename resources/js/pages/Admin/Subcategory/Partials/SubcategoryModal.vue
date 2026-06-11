<script setup>
import { useForm } from '@inertiajs/vue3';
import { watch } from 'vue';
import Swal from 'sweetalert2';

const props = defineProps({
    isOpen: Boolean,
    editMode: Boolean,
    subcategoryData: Object, // Mengambil data jika dalam posisi Edit
    teams: Array
});

const emit = defineEmits(['close']);

// Menggunakan form helper dari Inertia
const form = useForm({
    name: '',
    team_id: ''
});

// Mengawasi perubahan (watch) jika modal berganti ke mode edit, otomatis isi form
watch(() => props.isOpen, (newVal) => {
    if (newVal) {
        if (props.editMode && props.subcategoryData) {
            form.name = props.subcategoryData.name;
            form.team_id = props.subcategoryData.team_id;
        } else {
            form.reset();
        }
    }
});

// Fungsi submit diperbaiki dengan URL string manual agar tidak bergantung pada Ziggy
const submit = () => {
    if (props.editMode) {
        form.put(`/admin/subcategories/${props.subcategoryData.id}`, {
            onSuccess: () => {
                closeModal();
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Subkategori berhasil diperbarui.',
                    timer: 2000,
                    showConfirmButton: false
                });
            },
            onError: () => {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan saat memperbarui data.'
                });
            }
        });
    } else {
        form.post('/admin/subcategories', {
            onSuccess: () => {
                closeModal();
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Subkategori baru berhasil ditambahkan.',
                    timer: 2000,
                    showConfirmButton: false
                });
            },
            onError: () => {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Pastikan form diisi dengan benar.'
                });
            }
        });
    }
};

const closeModal = () => {
    form.reset();
    form.clearErrors();
    emit('close');
};
</script>

<template>
    <div v-if="isOpen" class="fixed inset-0 z-50 overflow-y-auto bg-gray-600 bg-opacity-50 flex justify-center items-center backdrop-blur-sm">
        <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-md transform transition-all">
            <h3 class="text-lg font-bold text-gray-800 mb-4">
                {{ editMode ? 'Edit Subkategori' : 'Tambah Subkategori Baru' }}
            </h3>
            
            <form @submit.prevent="submit">
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Subkategori</label>
                    <input v-model="form.name" type="text" placeholder="Contoh: Internet Mati" class="w-full border border-gray-300 p-2.5 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required />
                    <div v-if="form.errors.name" class="text-red-500 text-xs mt-1 font-medium">{{ form.errors.name }}</div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Penanggung Jawab (Tim)</label>
                    <select v-model="form.team_id" class="w-full border border-gray-300 p-2.5 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="" disabled>-- Pilih Tim --</option>
                        <option v-for="team in teams" :key="team.id" :value="team.id">
                            {{ team.name }}
                        </option>
                    </select>
                    <div v-if="form.errors.team_id" class="text-red-500 text-xs mt-1 font-medium">{{ form.errors.team_id }}</div>
                </div>

                <div class="flex justify-end gap-2.5">
                    <button type="button" @click="closeModal" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded transition">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded transition shadow-sm" :disabled="form.processing">
                        {{ form.processing ? 'Menyimpan...' : 'Simpan Data' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>