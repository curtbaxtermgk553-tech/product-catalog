<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, reactive, ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import { useAuth } from '@/Composables/useAuth.js';
import { useProductApi } from '@/Composables/useProductApi.js';

const props = defineProps({
    product: Object,
    categories: Object,
});

const { isAuthenticated } = useAuth();
const { create, update, errors, isLoading } = useProductApi();

if (!isAuthenticated.value) {
    router.visit('/login');
}

const productData = props.product?.data ?? null;
const isEditing = computed(() => productData !== null);

const form = reactive({
    name: productData?.name ?? '',
    description: productData?.description ?? '',
    price: productData?.price ?? '',
    category_id: productData?.category_id ?? '',
});

const generalError = ref('');

async function submit() {
    generalError.value = '';

    const payload = {
        name: form.name.trim(),
        description: form.description?.trim() || null,
        price: Number(form.price),
        category_id: Number(form.category_id),
    };

    try {
        if (isEditing.value) {
            await update(productData.id, payload);
        } else {
            await create(payload);
        }
        router.visit('/admin/products');
    } catch (error) {
        if (error.response?.status === 401) {
            generalError.value = 'Сессия истекла, войдите заново.';
            router.visit('/login');
        } else if (error.response?.status !== 422) {
            generalError.value = error.response?.data?.message ?? 'Не удалось сохранить товар';
        }
    }
}

function fieldError(name) {
    return errors.value[name]?.[0] ?? '';
}
</script>

<template>
    <Head :title="isEditing ? 'Редактирование товара' : 'Новый товар'" />

    <AppLayout>
        <div class="flex items-center justify-between flex-wrap gap-3">
            <h1 class="text-2xl font-semibold text-slate-900">
                {{ isEditing ? 'Редактирование товара' : 'Новый товар' }}
            </h1>
            <Link
                href="/admin/products"
                class="text-sm text-slate-500 hover:text-slate-700"
            >
                ← Назад к списку
            </Link>
        </div>

        <form
            class="mt-6 max-w-2xl bg-white rounded-lg shadow-sm border border-slate-200 p-6 space-y-4"
            @submit.prevent="submit"
        >
            <div>
                <label class="block text-sm font-medium text-slate-700">
                    Название <span class="text-rose-500">*</span>
                </label>
                <input
                    v-model="form.name"
                    type="text"
                    required
                    minlength="1"
                    maxlength="255"
                    class="mt-1 w-full px-3 py-2 border border-slate-300 rounded-md focus:border-indigo-500 focus:ring-indigo-500"
                />
                <p v-if="fieldError('name')" class="mt-1 text-xs text-rose-600">
                    {{ fieldError('name') }}
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">
                    Категория <span class="text-rose-500">*</span>
                </label>
                <select
                    v-model="form.category_id"
                    required
                    class="mt-1 w-full px-3 py-2 border border-slate-300 rounded-md focus:border-indigo-500 focus:ring-indigo-500"
                >
                    <option value="" disabled>Выберите категорию</option>
                    <option
                        v-for="category in categories.data"
                        :key="category.id"
                        :value="category.id"
                    >
                        {{ category.name }}
                    </option>
                </select>
                <p v-if="fieldError('category_id')" class="mt-1 text-xs text-rose-600">
                    {{ fieldError('category_id') }}
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">
                    Цена <span class="text-rose-500">*</span>
                </label>
                <input
                    v-model="form.price"
                    type="number"
                    required
                    min="0.01"
                    step="0.01"
                    class="mt-1 w-full px-3 py-2 border border-slate-300 rounded-md focus:border-indigo-500 focus:ring-indigo-500"
                />
                <p v-if="fieldError('price')" class="mt-1 text-xs text-rose-600">
                    {{ fieldError('price') }}
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Описание</label>
                <textarea
                    v-model="form.description"
                    rows="5"
                    class="mt-1 w-full px-3 py-2 border border-slate-300 rounded-md focus:border-indigo-500 focus:ring-indigo-500"
                />
                <p v-if="fieldError('description')" class="mt-1 text-xs text-rose-600">
                    {{ fieldError('description') }}
                </p>
            </div>

            <p v-if="generalError" class="text-sm text-rose-600">
                {{ generalError }}
            </p>

            <div class="flex items-center gap-2">
                <button
                    type="submit"
                    :disabled="isLoading"
                    class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700 disabled:opacity-50"
                >
                    {{ isLoading ? 'Сохранение...' : 'Сохранить' }}
                </button>
                <Link
                    href="/admin/products"
                    class="px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 rounded-md"
                >
                    Отмена
                </Link>
            </div>
        </form>
    </AppLayout>
</template>
