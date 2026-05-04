<script setup>
import { computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { useAuth } from '@/Composables/useAuth.js';

const { isAuthenticated, user, logout } = useAuth();

const navLinks = computed(() => [
    { name: 'Каталог', href: '/' },
]);

async function handleLogout() {
    await logout();
    router.visit('/');
}
</script>

<template>
    <div class="min-h-screen flex flex-col">
        <header class="bg-white border-b border-slate-200">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
                <Link href="/" class="text-xl font-semibold text-indigo-600">
                    Product Catalog
                </Link>

                <nav class="flex items-center gap-6 text-sm">
                    <Link
                        v-for="link in navLinks"
                        :key="link.href"
                        :href="link.href"
                        class="text-slate-700 hover:text-indigo-600"
                    >
                        {{ link.name }}
                    </Link>

                    <template v-if="isAuthenticated">
                        <Link
                            href="/admin/products"
                            class="text-slate-700 hover:text-indigo-600"
                        >
                            Управление товарами
                        </Link>
                        <span class="text-slate-400">|</span>
                        <span class="text-slate-500">{{ user?.email }}</span>
                        <button
                            type="button"
                            class="text-rose-600 hover:text-rose-700"
                            @click="handleLogout"
                        >
                            Выйти
                        </button>
                    </template>
                    <template v-else>
                        <Link
                            href="/login"
                            class="rounded-md bg-indigo-600 px-3 py-1.5 text-white hover:bg-indigo-700"
                        >
                            Войти
                        </Link>
                    </template>
                </nav>
            </div>
        </header>

        <main class="flex-1">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <slot />
            </div>
        </main>

        <footer class="border-t border-slate-200 bg-white">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-4 text-sm text-slate-500">
                &copy; {{ new Date().getFullYear() }} Product Catalog
            </div>
        </footer>
    </div>
</template>
