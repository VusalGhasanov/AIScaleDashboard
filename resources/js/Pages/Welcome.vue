<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { BeakerIcon, CpuChipIcon, CloudArrowUpIcon } from '@heroicons/vue/24/outline';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});

const features = [
    { title: 'Yüksək Dəqiqlik', desc: 'YOLOv10 arxitekturası ilə məhsulları 99% dəqiqliklə tanıyırıq.', icon: BeakerIcon },
    { title: 'GPU Gücü', desc: 'Vast.ai GPU klasterlərimiz sayəsində tanınma milisaniyələr ərzində baş verir.', icon: CpuChipIcon },
    { title: 'Bulud İnteqrasiyası', desc: 'AWS S3 ilə bütün şəkilləriniz və nəticələr təhlükəsiz saxlanılır.', icon: CloudArrowUpIcon }
];
</script>

<template>
    <Head title="AIScale - Ağıllı Tərəzi Sistemi" />
    <div class="min-h-screen bg-[#f4f7f9] text-[#2d3748] font-sans">
        <nav class="flex items-center justify-between px-8 py-6 max-w-7xl mx-auto">
            <div class="flex items-center space-x-2">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white font-black text-xl">S</div>
                <span class="text-2xl font-black tracking-tighter text-[#171923]">AIScale</span>
            </div>
            <div v-if="canLogin" class="space-x-6 font-bold text-sm uppercase">
                <Link v-if="$page.props.auth.user" :href="route('dashboard')" class="text-indigo-600">Dashboard</Link>
                <template v-else>
                    <Link :href="route('login')" class="text-gray-500">Daxil Ol</Link>
                    <Link v-if="canRegister" :href="route('register')" class="bg-indigo-600 text-white px-6 py-3 rounded-xl">Qeydiyyat</Link>
                </template>
            </div>
        </nav>
        <main class="max-w-7xl mx-auto px-8 py-20 grid lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-8">
                <h1 class="text-6xl font-black text-[#171923] leading-tight">Məhsullarınızı <span class="text-indigo-600">Gözündən Tanıyan</span> Ağıllı Tərəzi.</h1>
                <p class="text-xl text-gray-500 leading-relaxed">AIScale ilə tərəziyə qoyulan hər bir məhsul anında tanınır, çəkisi ölçülür. Vast.ai GPU gücü ilə 99% dəqiqlik.</p>
                <div class="flex items-center space-x-4">
                    <Link :href="route('register')" class="bg-[#171923] text-white px-10 py-5 rounded-2xl font-black">İndi Başla</Link>
                </div>
            </div>
            <div class="relative bg-white p-4 rounded-[3rem] shadow-2xl">
                <img src="/images/hero.png" class="rounded-[2.5rem] w-full" />
            </div>
        </main>
        <section class="bg-white py-32">
            <div class="max-w-7xl mx-auto px-8 grid md:grid-cols-3 gap-12">
                <div v-for="f in features" :key="f.title" class="p-8 rounded-3xl bg-gray-50">
                    <component :is="f.icon" class="w-12 h-12 text-indigo-600 mb-6" />
                    <h3 class="text-xl font-black mb-4">{{ f.title }}</h3>
                    <p class="text-gray-500 font-medium">{{ f.desc }}</p>
                </div>
            </div>
        </section>
    </div>
</template>
