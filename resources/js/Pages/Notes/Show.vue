<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    note: Object,
});

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('pt-PT', {
        day: '2-digit',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};
</script>

<template>
    <Head :title="note.title || 'Nota'" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Link :href="route('notes.index')" class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-gray-400 shadow-sm border border-gray-100 hover:text-gray-600 transition-colors">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                        </svg>
                    </Link>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">{{ note.title || 'Nota sem título' }}</h1>
                        <p class="text-xs text-gray-500">{{ formatDate(note.created_at) }}</p>
                    </div>
                </div>
            </div>
        </template>

        <div class="p-6 max-w-4xl mx-auto pb-20">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                
                <!-- Main Content -->
                <div class="lg:col-span-3 space-y-6">
                    <div class="rounded-2xl bg-white p-8 lg:p-12 shadow-sm border border-gray-100">
                        <div class="prose prose-blue prose-lg max-w-none text-gray-700 leading-relaxed whitespace-pre-wrap">
                            {{ note.content }}
                        </div>
                    </div>
                </div>

                <!-- Sidebar Metadata -->
                <div class="space-y-8">
                    <div v-if="note.domain" class="space-y-3">
                        <h3 class="text-[10px] font-black uppercase tracking-widest text-gray-400">Domínio</h3>
                        <div class="flex items-center gap-2 px-4 py-3 rounded-xl bg-white shadow-sm border border-gray-100">
                            <span class="h-3 w-3 rounded-full" :style="{ backgroundColor: note.domain.color || '#2D7DF6' }" />
                            <span class="text-sm font-bold text-gray-700">{{ note.domain.name }}</span>
                        </div>
                    </div>

                    <div v-if="note.concept" class="space-y-3">
                        <h3 class="text-[10px] font-black uppercase tracking-widest text-gray-400">Conceito Estudado</h3>
                        <Link :href="route('concepts.study', note.concept.id)" class="flex items-center gap-2 px-4 py-3 rounded-xl bg-primary/5 border border-primary/10 hover:bg-primary/10 transition-all group">
                            <div class="flex-1">
                                <p class="text-sm font-bold text-primary group-hover:underline">{{ note.concept.name }}</p>
                                <p class="text-[10px] font-bold text-primary/60 uppercase">Retomar Estudo</p>
                            </div>
                            <svg class="h-4 w-4 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </Link>
                    </div>

                    <div v-if="note.tags" class="space-y-3">
                        <h3 class="text-[10px] font-black uppercase tracking-widest text-gray-400">Tags</h3>
                        <div class="flex flex-wrap gap-2">
                            <span v-for="tag in note.tags" :key="tag" class="rounded-full bg-gray-100 px-3 py-1 text-xs font-bold text-gray-500">
                                #{{ tag }}
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
