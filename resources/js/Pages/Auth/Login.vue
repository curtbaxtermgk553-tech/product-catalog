<script setup>
import { Head, router } from '@inertiajs/vue3';
import { reactive, ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import { useAuth } from '@/Composables/useAuth.js';

const { login } = useAuth();

const form = reactive({
    email: 'admin@example.com',
    password: 'password',
});

const errors = ref({});
const generalError = ref('');
const submitting = ref(false);

async function submit() {
    submitting.value = true;
    errors.value = {};
    generalError.value = '';

    try {
        await login(form);
        router.visit('/admin/products');
    } catch (error) {
        if (error.response?.status === 422) {
            errors.value = error.response.data.errors ?? {};
        } else {
            generalError.value = error.response?.data?.message ?? 'Ошибка входа';
        }
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <Head title="Вход" />

    <AppLayout>
        <div class="max-w-md mx-auto bg-white rounded-lg shadow-sm border border-slate-200 p-6">
            <h1 class="text-xl font-semibold text-slate-900">Вход в админ-панель</h1>
            <p class="mt-1 text-sm text-slate-500">
                Тестовый аккаунт: <code>admin@example.com</code> / <code>password</code>
            </p>

            <form class="mt-6 space-y-4" @submit.prevent="submit">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Email</label>
                    <input
                        v-model="form.email"
                        type="email"
                        required
                        autocomplete="email"
                        class="mt-1 w-full px-3 py-2 border border-slate-300 rounded-md focus:border-indigo-500 focus:ring-indigo-500"
                    />
                    <p v-if="errors.email" class="mt-1 text-xs text-rose-600">
                        {{ errors.email[0] }}
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Пароль</label>
                    <input
                        v-model="form.password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="mt-1 w-full px-3 py-2 border border-slate-300 rounded-md focus:border-indigo-500 focus:ring-indigo-500"
                    />
                    <p v-if="errors.password" class="mt-1 text-xs text-rose-600">
                        {{ errors.password[0] }}
                    </p>
                </div>

                <p v-if="generalError" class="text-sm text-rose-600">
                    {{ generalError }}
                </p>

                <button
                    type="submit"
                    :disabled="submitting"
                    class="w-full bg-indigo-600 text-white py-2 rounded-md font-medium hover:bg-indigo-700 disabled:opacity-50"
                >
                    {{ submitting ? 'Вход...' : 'Войти' }}
                </button>
            </form>
        </div>
    </AppLayout>
</template>
