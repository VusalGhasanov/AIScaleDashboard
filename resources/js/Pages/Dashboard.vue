<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import RecognitionUpload from '@/Components/RecognitionUpload.vue';
import CompanyManager from '@/Components/CompanyManager.vue';

const props = defineProps({
    companies: Array,
    products: Array,
    recentJobs: Array
});

const getStatusClass = (status) => {
    switch (status) {
        case 'completed': return 'bg-green-100 text-green-700';
        case 'processing': return 'bg-blue-100 text-blue-700 animate-pulse';
        case 'failed': return 'bg-red-100 text-red-700';
        default: return 'bg-gray-100 text-gray-700';
    }
};
</script>

<template>
    <Head title="AIScale - İdarəetmə Paneli" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                    İdarəetmə Paneli
                </h2>
                <div class="flex space-x-2">
                    <span class="px-3 py-1 bg-indigo-50 text-indigo-700 rounded-full text-xs font-bold uppercase tracking-wider">
                        Sistem Aktivdir
                    </span>
                </div>
            </div>
        </template>

        <div class="py-12 bg-gray-50 min-h-screen">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Left Column: Upload & Companies -->
                    <div class="lg:col-span-1 space-y-8">
                        <RecognitionUpload :companies="companies" />
                        <CompanyManager :companies="companies" />
                    </div>

                    <!-- Right Column: Recent Jobs -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                            <div class="p-6 border-b border-gray-50 flex justify-between items-center">
                                <h3 class="text-xl font-bold text-gray-800">Son Tanınma Tapşırıqları</h3>
                                <button class="text-sm text-indigo-600 font-bold hover:underline">Hamısına Bax</button>
                            </div>
                            
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead class="bg-gray-50 text-xs font-bold text-gray-400 uppercase tracking-widest">
                                        <tr>
                                            <th class="px-6 py-4">ID / Şirkət</th>
                                            <th class="px-6 py-4">Şəkil</th>
                                            <th class="px-6 py-4">Çəki</th>
                                            <th class="px-6 py-4">Status</th>
                                            <th class="px-6 py-4">Nəticə</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-50">
                                        <tr v-for="job in recentJobs" :key="job.id" class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4">
                                                <div class="font-bold text-gray-800">#{{ job.id }}</div>
                                                <div class="text-xs text-gray-500">{{ job.company.name }}</div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="w-12 h-12 rounded-lg bg-gray-200 overflow-hidden border border-gray-100 shadow-sm">
                                                    <img v-if="job.image_path" :src="`/storage/${job.image_path}`" class="object-cover w-full h-full" />
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 font-mono text-sm text-gray-600">
                                                {{ job.weight }} kq
                                            </td>
                                            <td class="px-6 py-4">
                                                <span :class="getStatusClass(job.status)" class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter">
                                                    {{ job.status }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div v-if="job.result" class="text-xs font-bold text-indigo-600">
                                                    {{ job.result.product_name }} ({{ job.result.confidence }}%)
                                                </div>
                                                <div v-else class="text-xs text-gray-400 italic">Gözlənilir...</div>
                                            </td>
                                        </tr>
                                        <tr v-if="recentJobs.length === 0">
                                            <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                                Hələ ki heç bir tapşırıq yoxdur.
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
