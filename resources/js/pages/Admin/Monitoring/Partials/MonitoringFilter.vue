<script setup lang="ts">

// Mendefinisikan Prop yang dikirim
const props = defineProps<{
    search: string;
    status: string;
    priority: string;
    opd: string | number;
    statuses?: string[];
    slas?: any[];
    opds?: any[];
}>();

const emit = defineEmits(['update:search', 'update:status', 'update:priority', 'update:opd', 'filter']);
</script>

<template>
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 mb-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <h1 class="text-2xl font-bold text-slate-800">Tiket</h1>
            <div class="flex flex-wrap gap-2">
                 <!-- FUNGSI DROPDOWN SELECT STATUS  -->
                <select :value="status" @change="$emit('update:status', ($event.target as HTMLSelectElement).value); $emit('filter')" 
                    class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs outline-none focus:ring-2 focus:ring-sky-500 w-36">
                    <option value="">Status</option>
                    <option v-for="s in statuses" :key="s" :value="s">{{ s }}</option>
                </select>

                <!-- FUNGSI DROPDOWN SELECT PRIORITY/TICKET PRIORITAS  -->
                <select :value="priority" @change="$emit('update:priority', ($event.target as HTMLSelectElement).value); $emit('filter')"
                    class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs outline-none focus:ring-2 focus:ring-sky-500 w-36">
                    <option value="">Priority</option>
                    <option v-for="item in slas" :key="item" :value="item">
                        SLA {{ item.toUpperCase() }}
                    </option>
                </select>

                 <!-- FUNGSI DROPDOWN SELECT OPD  -->
                <select :value="opd" @change="$emit('update:opd', ($event.target as HTMLSelectElement).value); $emit('filter')"
                    class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs outline-none focus:ring-2 focus:ring-sky-500 w-40">
                    <option value="">OPD</option>
                    <option v-for="item in opds" :key="item.id" :value="item.id">{{ item.name }}</option>
                </select>
                
                 <!-- FUNGSI DROPDOWN SELECT BY FILTER  -->
                <div class="relative w-full md:w-64">
                    <input :value="search" @input="$emit('update:search', ($event.target as HTMLInputElement).value)"
                        type="text" placeholder="Cari Tiket..." 
                        class="w-full border border-slate-200 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-sky-500 outline-none">
                </div>
            </div>
        </div>
    </div>
</template>