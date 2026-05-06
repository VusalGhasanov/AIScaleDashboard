<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';

const props = defineProps({
    companies: Array
});

const previewUrls = ref([]);
const form = useForm({
    images: [],
    company_id: '',
    weight: ''
});

const onFileChange = (e) => {
    const files = Array.from(e.target.files);
    form.images = files;
    
    // Önizləmə linklərini yarat
    previewUrls.value = files.map(file => URL.createObjectURL(file));
};

const submit = () => {
    form.post(route('recognition.upload'), {
        onSuccess: () => {
            form.reset();
            previewUrls.value = [];
        },
    });
};
</script>

<template>
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
        <h3 class="text-2xl font-black text-gray-800 mb-6">Yeni Tanınma Tapşırığı</h3>
        
        <form @submit.prevent="submit" class="space-y-6">
            <div>
                <InputLabel for="company" value="Şirkət Seçin" />
                <select 
                    id="company" 
                    v-model="form.company_id"
                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm"
                    required
                >
                    <option value="" disabled>Şirkət seçin...</option>
                    <option v-for="company in companies" :key="company.id" :value="company.id">
                        {{ company.name }}
                    </option>
                </select>
            </div>

            <div>
                <InputLabel for="weight" value="Çəki (kq) - Opsional" />
                <TextInput
                    id="weight"
                    type="number"
                    step="0.01"
                    class="mt-1 block w-full"
                    v-model="form.weight"
                    placeholder="0.00"
                />
            </div>

            <div>
                <InputLabel for="images" value="Şəkilləri Yükləyin (Multi)" />
                <div class="mt-2 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-2xl hover:border-indigo-400 transition-colors cursor-pointer relative">
                    <div class="space-y-1 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="flex text-sm text-gray-600">
                            <label for="images" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none">
                                <span>Şəkilləri seçin</span>
                                <input id="images" type="file" class="sr-only" multiple @change="onFileChange" accept="image/*" required>
                            </label>
                        </div>
                        <p class="text-xs text-gray-500">PNG, JPG, GIF max 2MB</p>
                    </div>
                </div>
            </div>

            <!-- Previews -->
            <div v-if="previewUrls.length > 0" class="grid grid-cols-3 gap-4 mt-4">
                <div v-for="(url, index) in previewUrls" :key="index" class="relative aspect-square">
                    <img :src="url" class="h-full w-full object-cover rounded-xl border border-gray-200 shadow-sm" />
                </div>
            </div>

            <div class="flex items-center justify-end">
                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    Prosesi Başlat ({{ form.images.length }} şəkil)
                </PrimaryButton>
            </div>
        </form>
    </div>
</template>
