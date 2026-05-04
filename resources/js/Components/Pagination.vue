<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    links: {
        type: Array,
        required: true,
    },
});
</script>

<template>
    <nav v-if="links.length > 3" class="flex flex-wrap gap-1 mt-6">
        <template v-for="(link, index) in links" :key="index">
            <span
                v-if="!link.url"
                class="px-3 py-1.5 text-sm text-slate-400 border rounded-md border-slate-200"
                v-html="link.label"
            />
            <Link
                v-else
                :href="link.url"
                preserve-scroll
                preserve-state
                class="px-3 py-1.5 text-sm border rounded-md hover:bg-slate-100"
                :class="link.active
                    ? 'bg-indigo-600 text-white border-indigo-600 hover:bg-indigo-700'
                    : 'border-slate-200 text-slate-700'"
                v-html="link.label"
            />
        </template>
    </nav>
</template>
