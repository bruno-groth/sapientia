<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted } from 'vue';

const props = defineProps({
    book: {
        type: Object,
        required: true,
    },
});

const showBookMenu = ref(false);
const closeBookMenu = () => { showBookMenu.value = false; };
onMounted(() => document.addEventListener('click', closeBookMenu));
onUnmounted(() => document.removeEventListener('click', closeBookMenu));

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
                <!-- ⋯ dropdown -->
                <div class="relative" @click.stop>
                    <button
                        @click="showBookMenu = !showBookMenu"
                        class="flex h-9 w-9 items-center justify-center rounded-xl border border-gray-200 bg-white text-gray-400 hover:text-gray-700 shadow-sm transition-colors"
                    >
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/>
                        </svg>
                    </button>
                    <div v-if="showBookMenu" class="absolute right-0 top-full mt-1 z-50 w-36 rounded-xl border border-gray-100 bg-white shadow-lg py-1">
                        <Link
                            :href="route('books.edit', book.id)"
                            class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors"
                        >
                            <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                            </svg>
                            Editar
                        </Link>
                        <button
                            @click="confirmDelete"
                            class="flex w-full items-center gap-2 px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 transition-colors"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                            </svg>
                            Excluir
                        </button>
                    </div>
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
