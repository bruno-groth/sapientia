<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import Pagination from '@/Components/UI/Pagination.vue';
import BookCard from '@/Components/Books/BookCard.vue';
import { ref, onUnmounted } from 'vue';

defineProps({
    books: {
        type: Object,
        required: true,
    },
});

const loading = ref(false)
const stopStart = router.on('start', () => { loading.value = true })
const stopFinish = router.on('finish', () => { loading.value = false })
onUnmounted(() => { stopStart(); stopFinish() })
</script>

<template>
    <Head title="Biblioteca" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h1 class="text-xl font-bold text-gray-900">As Minhas Referências</h1>
                <p class="text-xs text-gray-500">Obras e autores que fundamentam o seu conhecimento</p>
            </div>
        </template>

        <div class="p-6 pb-20">
            <div v-if="!books.data.length" class="flex flex-col items-center justify-center py-20 text-center">
                <div class="h-20 w-20 rounded-full bg-gray-50 flex items-center justify-center mb-6 text-4xl">
                    📚
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-1">Biblioteca vazia</h3>
                <p class="text-sm text-gray-400 mb-8 max-w-xs">Adicione os livros que está lendo para vinculá-los aos seus estudos.</p>
                <Link
                    :href="route('books.create')"
                    class="inline-flex items-center gap-2 rounded-lg bg-primary px-6 py-2.5 text-sm font-bold text-white hover:bg-blue-600 shadow-sm transition-all"
                >
                    Adicionar Livro
                </Link>
            </div>

            <div v-else-if="loading" class="grid grid-cols-2 gap-6 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 animate-pulse">
                <div v-for="i in 6" :key="i" class="flex flex-col gap-2">
                    <div class="aspect-[2/3] w-full rounded-xl bg-gray-100" />
                    <div class="h-3 w-3/4 rounded bg-gray-100" />
                    <div class="h-3 w-1/2 rounded bg-gray-50" />
                </div>
            </div>

            <div v-else>
                <div class="grid grid-cols-2 gap-6 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6">
                    <BookCard
                        v-for="book in books.data"
                        :key="book.id"
                        :book="book"
                    />
                    <!-- Add book card -->
                    <Link
                        :href="route('books.create')"
                        class="group flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-200 transition-all hover:border-primary/40 hover:bg-primary/5 aspect-[2/3]"
                    >
                        <svg class="h-8 w-8 text-gray-300 group-hover:text-primary transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <p class="mt-2 text-[10px] font-bold text-gray-300 group-hover:text-primary transition-colors">Adicionar</p>
                    </Link>
                </div>

                <Pagination v-if="books.last_page > 1" :links="books.links" class="mt-12" />
            </div>
        </div>
    </AuthenticatedLayout>
</template>
