<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    product: Object,
});

const product = props.product.data;

function formatPrice(price) {
    return new Intl.NumberFormat('ru-RU', {
        style: 'currency',
        currency: 'RUB',
        maximumFractionDigits: 2,
    }).format(price);
}
</script>

<template>
    <Head :title="product.name" />

    <AppLayout>
        <Link
            href="/"
            class="text-sm text-indigo-600 hover:text-indigo-700 inline-flex items-center gap-1"
        >
            ← К каталогу
        </Link>

        <article class="mt-4 bg-white rounded-lg shadow-sm border border-slate-200 p-6 sm:p-8">
            <h1 class="text-3xl font-semibold text-slate-900">
                {{ product.name }}
            </h1>

            <div
                v-if="product.category"
                class="mt-2 inline-flex items-center text-sm font-medium text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded"
            >
                {{ product.category.name }}
            </div>

            <div class="mt-4 text-2xl font-semibold text-indigo-600">
                {{ formatPrice(product.price) }}
            </div>

            <div v-if="product.description" class="mt-6 prose max-w-none text-slate-700 whitespace-pre-line">
                {{ product.description }}
            </div>

            <div v-else class="mt-6 text-slate-500 italic">
                Описание отсутствует.
            </div>
        </article>
    </AppLayout>
</template>
