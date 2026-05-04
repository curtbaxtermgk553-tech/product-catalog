<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import Pagination from '@/Components/Pagination.vue';

const props = defineProps({
    products: Object,
    categories: Object,
    filters: Object,
});

const selectedCategory = ref(props.filters.category_id ?? '');
const search = ref(props.filters.search ?? '');
let searchTimeout = null;

watch(selectedCategory, (value) => {
    router.get(
        '/',
        {
            category_id: value || undefined,
            search: search.value || undefined,
        },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        },
    );
});

watch(search, (value) => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        router.get(
            '/',
            {
                category_id: selectedCategory.value || undefined,
                search: value || undefined,
            },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            },
        );
    }, 300);
});

function formatPrice(price) {
    return new Intl.NumberFormat('ru-RU', {
        style: 'currency',
        currency: 'RUB',
        maximumFractionDigits: 2,
    }).format(price);
}
</script>

<template>
    <Head title="Каталог товаров" />

    <AppLayout>
        <div class="flex items-center justify-between flex-wrap gap-4">
            <h1 class="text-2xl font-semibold text-slate-900">Каталог товаров</h1>

            <div class="flex flex-wrap gap-3 items-center">
                <input
                    v-model="search"
                    type="search"
                    placeholder="Поиск..."
                    class="px-3 py-2 border border-slate-300 rounded-md text-sm focus:border-indigo-500 focus:ring-indigo-500"
                />
                <select
                    v-model="selectedCategory"
                    class="px-3 py-2 border border-slate-300 rounded-md text-sm focus:border-indigo-500 focus:ring-indigo-500"
                >
                    <option value="">Все категории</option>
                    <option
                        v-for="category in categories.data"
                        :key="category.id"
                        :value="category.id"
                    >
                        {{ category.name }}
                    </option>
                </select>
            </div>
        </div>

        <div v-if="products.data.length === 0" class="mt-8 text-center text-slate-500">
            Товары не найдены.
        </div>

        <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-6">
            <Link
                v-for="product in products.data"
                :key="product.id"
                :href="`/product/${product.id}`"
                class="bg-white rounded-lg shadow-sm border border-slate-200 hover:border-indigo-400 hover:shadow-md transition p-5 flex flex-col"
            >
                <div class="flex items-start justify-between gap-2">
                    <h2 class="text-lg font-medium text-slate-900 line-clamp-2">
                        {{ product.name }}
                    </h2>
                    <span class="text-base font-semibold text-indigo-600 whitespace-nowrap">
                        {{ formatPrice(product.price) }}
                    </span>
                </div>

                <div class="mt-2">
                    <span
                        v-if="product.category"
                        class="inline-flex items-center text-xs font-medium text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded"
                    >
                        {{ product.category.name }}
                    </span>
                </div>

                <p class="mt-3 text-sm text-slate-600 line-clamp-3">
                    {{ product.description }}
                </p>
            </Link>
        </div>

        <Pagination :links="products.meta.links" />
    </AppLayout>
</template>
