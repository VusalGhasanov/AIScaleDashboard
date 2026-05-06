<script setup>
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    companies: Array
});

const form = useForm({
    name: '',
    slug: ''
});

const generateSlug = () => {
    form.slug = form.name.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
};

const submit = () => {
    form.post(route('companies.store'), {
        onSuccess: () => form.reset()
    });
};
</script>

<template>
    <div class="p-6 bg-white rounded-2xl shadow-xl border border-gray-100">
        <h3 class="text-xl font-bold text-gray-800 mb-6">Şirkət İdarəetməsi</h3>
        
        <!-- Create Company Form -->
        <form @submit.prevent="submit" class="mb-8 p-4 bg-gray-50 rounded-xl space-y-4">
            <h4 class="text-sm font-bold text-gray-600 uppercase tracking-wider">Yeni Şirkət Əlavə Et</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <input v-model="form.name" @input="generateSlug" type="text" placeholder="Şirkət adı" 
                        class="w-full rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500" />
                </div>
                <div>
                    <input v-model="form.slug" type="text" placeholder="slug (avtomatik)" 
                        class="w-full rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 bg-gray-100" readonly />
                </div>
            </div>
            <button type="submit" :disabled="form.processing"
                class="px-6 py-2 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition-all active:scale-95 disabled:opacity-50">
                Əlavə et
            </button>
        </form>

        <!-- Company List -->
        <div class="space-y-3">
            <h4 class="text-sm font-bold text-gray-600 uppercase tracking-wider">Mövcud Şirkətlər</h4>
            <div v-for="company in companies" :key="company.id" 
                class="flex items-center justify-between p-4 bg-white border border-gray-100 rounded-xl hover:shadow-md transition-all">
                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold">
                        {{ company.name.charAt(0) }}
                    </div>
                    <div>
                        <div class="font-bold text-gray-800">{{ company.name }}</div>
                        <div class="text-xs text-gray-400">ID: #{{ company.id }}</div>
                    </div>
                </div>
                <div class="text-sm text-gray-500">
                    {{ company.slug }}
                </div>
            </div>
        </div>
    </div>
</template>
