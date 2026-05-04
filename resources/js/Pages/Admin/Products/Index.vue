<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import { useAuth } from '@/Composables/useAuth.js';
import { useProductApi } from '@/Composables/useProductApi.js';

const props = defineProps({
    products: Object,
});

const { isAuthenticated } = useAuth();
const { destroy, isLoading } = useProductApi();

const productToDelete = ref(null);
const showConfirm = computed(() => productToDelete.value !== null);
const errorMessage = ref('');

if (!isAuthenticated.value) {
    router.visit('/login');
}

function formatPrice(price) {
    return new Intl.NumberFormat('ru-RU', {
        style: 'currency',
        currency: 'RUB',
        maximumFractionDigits: 2,
    }).format(price);
}

function askDelete(product) {
    errorMessage.value = '';
    productToDelete.value = product;
}

async function confirmDelete() {
    if (!productToDelete.value) return;

    try {
        await destroy(productToDelete.value.id);
        productToDelete.value = null;
        router.reload({ only: ['products'] });
    } catch (error) {
        if (error.response?.status === 401) {
            errorMessage.value = 'Сессия истекла, войдите заново.';
            router.visit('/login');
        } else {
            errorMessage.value = error.response?.data?.message ?? 'Не удалось удалить товар';
        }
    }
}
</script>

<template>
    <Head title="Управление товарами" />

    <AppLayout>
        <div class="flex items-center justify-between flex-wrap gap-3">
            <h1 class="text-2xl font-semibold text-slate-900">Управление товарами</h1>
            <Link
                href="/admin/products/create"
                class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700"
            >
                Добавить товар
            </Link>
        </div>

        <p v-if="errorMessage" class="mt-4 text-sm text-rose-600">
            {{ errorMessage }}
        </p>

        <div class="mt-6 overflow-x-auto bg-white rounded-lg shadow-sm border border-slate-200">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-4 py-3 font-medium">ID</th>
                        <th class="px-4 py-3 font-medium">Название</th>
                        <th class="px-4 py-3 font-medium">Категория</th>
                        <th class="px-4 py-3 font-medium">Цена</th>
                        <th class="px-4 py-3 font-medium text-right">Действия</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr v-for="product in products.data" :key="product.id">
                        <td class="px-4 py-3 text-slate-500">{{ product.id }}</td>
                        <td class="px-4 py-3 text-slate-900">{{ product.name }}</td>
                        <td class="px-4 py-3 text-slate-700">
                            {{ product.category?.name ?? '—' }}
                        </td>
                        <td class="px-4 py-3 text-slate-700">{{ formatPrice(product.price) }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <Link
                                :href="`/admin/products/${product.id}/edit`"
                                class="text-indigo-600 hover:text-indigo-700"
                            >
                                Редактировать
                            </Link>
                            <button
                                type="button"
                                class="text-rose-600 hover:text-rose-700"
                                @click="askDelete(product)"
                            >
                                Удалить
                            </button>
                        </td>
                    </tr>
                    <tr v-if="products.data.length === 0">
                        <td colspan="5" class="px-4 py-6 text-center text-slate-500">
                            Товары отсутствуют. <Link href="/admin/products/create" class="text-indigo-600">Добавить первый</Link>.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pagination :links="products.meta.links" />

        <ConfirmModal
            :show="showConfirm"
            title="Удалить товар?"
            :message="productToDelete ? `Товар «${productToDelete.name}» будет удалён.` : ''"
            confirm-label="Удалить"
            :busy="isLoading"
            @confirm="confirmDelete"
            @cancel="productToDelete = null"
        />
    </AppLayout>
</template>
