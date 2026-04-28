<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

// Tambahkan baris ini jika kamu tidak mengaktifkan Ziggy secara global
// import { route } from 'ziggy-js'; 

const props = defineProps<{
    roles: any[];
    permissions: any[];
}>();

const isEditing = ref(false);
const roleId = ref<number | null>(null);

const form = useForm({
    name: '',
    permissions: [] as string[],
});

const submit = () => {
    // Gunakan pengecekan manual agar tidak error jika helper route bermasalah
    const url = isEditing.value 
        ? `/admin/roles/${roleId.value}` 
        : '/admin/roles';

    if (isEditing.value) {
        form.put(url, {
            onSuccess: () => resetForm(),
            onError: (err) => console.log(err)
        });
    } else {
        form.post(url, {
            onSuccess: () => resetForm(),
            onError: (err) => console.log(err)
        });
    }
};

const editRole = (role: any) => {
    isEditing.value = true;
    roleId.value = role.id;
    form.name = role.name;
    form.permissions = role.permissions.map((p: any) => p.name);
};

const resetForm = () => {
    form.reset();
    isEditing.value = false;
    roleId.value = null;
};
</script>

<template>
    <div class="p-8 bg-gray-100 min-h-screen">
        <h1 class="text-2xl font-bold mb-6">Manajemen Role & Izin</h1>

        <div class="bg-white p-6 rounded-lg shadow mb-8">
            <h2 class="font-semibold mb-4">{{ isEditing ? 'Edit Role' : 'Tambah Role Baru' }}</h2>
            <div class="grid gap-4">
                <input v-model="form.name" type="text" placeholder="Nama Role (Contoh: Client)" class="border p-2 rounded w-full md:w-1/3" />
                
                <div class="border-t pt-4">
                    <p class="text-sm font-medium mb-3">Daftar Izin (Permissions):</p>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                        <div v-for="perm in permissions" :key="perm.id" class="flex items-center gap-2">
                            <input 
                                type="checkbox" 
                                :id="`perm-${perm.id}`" 
                                :value="perm.name" 
                                v-model="form.permissions"
                                class="rounded border-gray-300 text-blue-600"
                            />
                            <label :for="`perm-${perm.id}`" class="text-sm cursor-pointer">{{ perm.name }}</label>
                        </div>
                    </div>
                </div>

                <div class="flex gap-2">
                    <button @click="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        {{ isEditing ? 'Update Role' : 'Simpan Role' }}
                    </button>
                    <button v-if="isEditing" @click="resetForm" class="bg-gray-400 text-white px-4 py-2 rounded">Batal</button>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="p-4">Nama Role</th>
                        <th class="p-4">Permissions</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="role in roles" :key="role.id" class="border-b hover:bg-gray-50">
                        <td class="p-4 font-bold">{{ role.name }}</td>
                        <td class="p-4">
                            <div class="flex flex-wrap gap-1">
                                <span v-for="rp in role.permissions" :key="rp.id" class="bg-blue-100 text-blue-700 text-xs px-2 py-0.5 rounded">
                                    {{ rp.name }}
                                </span>
                            </div>
                        </td>
                        <td class="p-4">
                            <button @click="editRole(role)" class="text-blue-600 font-medium hover:underline">Edit Izin</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>