<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import Pagination from '@/Components/UI/Pagination.vue'
import FlashMessages from '@/Components/UI/FlashMessages.vue'
import { Head, Link, router } from '@inertiajs/vue3'

const props = defineProps({
    books: Object,
})

function deleteBook(book) {
    if (!confirm(`Remover "${book.title}"?`)) return
    router.delete(route('books.destroy', book.id))
}
</script>

<template>
    <Head title="Biblioteca" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-800">Biblioteca</h2>
                <Link
                    :href="route('books.create')"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-white hover:bg-blue-600 transition"
                >
                    <span>+ Novo Livro</span>
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
                <FlashMessages />

                <!-- Empty state -->
                <div v-if="books.data.length === 0" class="flex flex-col items-center justify-center py-20 text-center">
                    <div class="text-5xl mb-4">📚</div>
                    <h3 class="text-lg font-semibold text-gray-700">Nenhum livro registado</h3>
                    <p class="text-sm text-gray-500 mt-1 mb-6">Adicione referências bibliográficas ao seu estudo.</p>
                    <Link
                        :href="route('books.create')"
                        class="rounded-lg bg-primary px-5 py-2 text-sm font-medium text-white hover:bg-blue-600 transition"
                    >
                        Adicionar primeiro livro
                    </Link>
                </div>

                <!-- Book list -->
                <div v-else class="space-y-3">
                    <div
                        v-for="book in books.data"
                        :key="book.id"
                        class="flex items-center gap-4 rounded-xl bg-white shadow-card px-5 py-4"
                    >
                        <!-- Cover placeholder -->
                        <div class="w-12 h-16 rounded-md overflow-hidden bg-gray-100 flex-shrink-0">
                            <img v-if="book.cover_url" :src="book.cover_url" :alt="book.title" class="w-full h-full object-cover" />
                            <div v-else class="w-full h-full flex items-center justify-center text-2xl">📖</div>
                        </div>

                        <!-- Info -->
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900 truncate">{{ book.title }}</h3>
                            <p class="text-sm text-gray-500">
                                <span v-if="book.author">{{ book.author }}</span>
                                <span v-if="book.author && book.year"> · </span>
                                <span v-if="book.year">{{ book.year }}</span>
                            </p>
                        </div>

                        <!-- Actions -->
                        <div class="flex gap-2 flex-shrink-0">
                            <Link
                                :href="route('books.edit', book.id)"
                                class="rounded-md px-3 py-1.5 text-xs font-medium text-primary border border-primary hover:bg-blue-50 transition"
                            >
                                Editar
                            </Link>
                            <button
                                @click="deleteBook(book)"
                                class="rounded-md px-3 py-1.5 text-xs font-medium text-red-600 border border-red-200 hover:bg-red-50 transition"
                            >
                                Remover
                            </button>
                        </div>
                    </div>
                </div>

                <Pagination v-if="books.last_page > 1" :links="books.links" class="mt-6" />
            </div>
        </div>
    </AuthenticatedLayout>
</template>
