<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    book: {
        type: Object,
        required: true,
    },
});

const confirmDelete = () => {
    if (confirm('Remover este livro da biblioteca?')) {
        router.delete(route('books.destroy', props.book.id));
    }
};
</script>

<template>
    <Head :title="book.title" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Link :href="route('books.index')" class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-gray-400 shadow-sm border border-gray-100 hover:text-gray-600 transition-colors">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                        </svg>
                    </Link>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">{{ book.title }}</h1>
                        <p class="text-xs text-gray-500">{{ book.author }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <Link
                        :href="route('books.edit', book.id)"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm font-bold text-gray-700 hover:bg-gray-50 transition-all shadow-sm"
                    >
                        Editar
                    </Link>
                    <button
                        @click="confirmDelete"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-red-100 bg-white px-3 py-1.5 text-sm font-bold text-red-500 hover:bg-red-50 transition-all shadow-sm"
                    >
                        Excluir
                    </button>
                </div>
            </div>
        </template>

        <div class="p-6 lg:p-12 pb-20 max-w-6xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                
                <!-- Left: Cover & Info -->
                <div class="space-y-6">
                    <div class="aspect-[3/4] overflow-hidden rounded-2xl bg-gray-100 shadow-lg border border-gray-100">
                        <img v-if="book.cover_url" :src="book.cover_url" class="h-full w-full object-cover" />
                        <div v-else class="flex h-full w-full items-center justify-center text-6xl opacity-10">📚</div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <h3 class="text-xs font-black uppercase tracking-widest text-gray-400 mb-1">Autor</h3>
                            <p class="font-bold text-gray-900">{{ book.author }}</p>
                        </div>
                        <div v-if="book.year">
                            <h3 class="text-xs font-black uppercase tracking-widest text-gray-400 mb-1">Ano</h3>
                            <p class="font-bold text-gray-900">{{ book.year }}</p>
                        </div>
                        <div v-if="book.notes">
                            <h3 class="text-xs font-black uppercase tracking-widest text-gray-400 mb-1">Notas Gerais</h3>
                            <p class="text-sm text-gray-600 leading-relaxed italic">"{{ book.notes }}"</p>
                        </div>
                    </div>
                </div>

                <!-- Right: Concepts & Sessions -->
                <div class="lg:col-span-2 space-y-12">
                    
                    <!-- Linked Concepts -->
                    <div class="space-y-6">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                            <h2 class="text-sm font-black uppercase tracking-widest text-gray-400">Conceitos Vinculados</h2>
                        </div>
                        
                        <div v-if="book.concepts.length === 0" class="rounded-xl border-2 border-dashed border-gray-100 p-8 text-center">
                            <p class="text-sm text-gray-400 italic">Este livro ainda não foi vinculado a nenhum conceito.</p>
                        </div>

                        <div v-else class="grid grid-cols-1 gap-3">
                            <div v-for="concept in book.concepts" :key="concept.id" 
                                 class="flex items-center justify-between rounded-xl bg-white p-4 shadow-sm border border-gray-50 hover:border-primary/20 transition-all group">
                                <div class="flex items-center gap-3">
                                    <div class="h-2 w-2 rounded-full" :style="{ backgroundColor: concept.topic?.subdomain?.domain?.color || '#2D7DF6' }" />
                                    <div>
                                        <h4 class="font-bold text-gray-900">{{ concept.name }}</h4>
                                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">
                                            {{ concept.topic?.subdomain?.domain?.name }} › {{ concept.topic?.name }}
                                        </p>
                                    </div>
                                </div>
                                <Link :href="route('concepts.study', concept.id)" class="rounded-lg bg-gray-50 px-3 py-1.5 text-xs font-bold text-gray-600 hover:bg-primary hover:text-white transition-all opacity-0 group-hover:opacity-100">
                                    Estudar
                                </Link>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Notes with this book -->
                    <div class="space-y-6">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                            <h2 class="text-sm font-black uppercase tracking-widest text-gray-400">Notas criadas com esta obra</h2>
                        </div>

                        <div v-if="book.study_sessions.length === 0" class="rounded-xl border-2 border-dashed border-gray-100 p-8 text-center">
                            <p class="text-sm text-gray-400 italic">Nenhuma nota registrada com este livro ainda.</p>
                        </div>

                        <div v-else class="space-y-4">
                            <div v-for="session in book.study_sessions" :key="session.id" 
                                 class="rounded-2xl bg-white p-6 shadow-sm border border-gray-50">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center gap-2">
                                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">{{ new Date(session.date).toLocaleDateString('pt-PT') }}</span>
                                        <span class="text-gray-200">·</span>
                                        <span class="text-xs font-bold text-primary">{{ session.concept?.name }}</span>
                                    </div>
                                </div>
                                <div class="prose prose-sm max-w-none text-gray-700 leading-relaxed italic">
                                    {{ session.notes }}
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
