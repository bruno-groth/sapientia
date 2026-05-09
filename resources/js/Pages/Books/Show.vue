<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link } from '@inertiajs/vue3'

defineProps({ book: Object })
</script>

<template>
    <Head :title="book.title" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <Link :href="route('books.index')" class="text-gray-400 hover:text-gray-600">←</Link>
                <h2 class="text-xl font-semibold text-gray-800">{{ book.title }}</h2>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8 space-y-6">
                <!-- Book card -->
                <div class="bg-white rounded-xl shadow-card p-6 flex gap-5">
                    <div class="w-24 h-32 rounded-md overflow-hidden bg-gray-100 flex-shrink-0">
                        <img v-if="book.cover_url" :src="book.cover_url" :alt="book.title" class="w-full h-full object-cover" />
                        <div v-else class="w-full h-full flex items-center justify-center text-4xl">📖</div>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-gray-900">{{ book.title }}</h3>
                        <p v-if="book.author" class="text-gray-600 mt-1">{{ book.author }}</p>
                        <p v-if="book.year" class="text-sm text-gray-400 mt-0.5">{{ book.year }}</p>
                        <p v-if="book.notes" class="mt-3 text-sm text-gray-600 whitespace-pre-line">{{ book.notes }}</p>

                        <div class="mt-4">
                            <Link :href="route('books.edit', book.id)"
                                  class="rounded-lg border border-primary px-4 py-1.5 text-sm text-primary hover:bg-blue-50 transition">
                                Editar
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Linked concepts -->
                <div v-if="book.concepts && book.concepts.length" class="bg-white rounded-xl shadow-card p-6">
                    <h4 class="text-sm font-semibold text-gray-700 mb-3">Conceitos relacionados</h4>
                    <div class="flex flex-wrap gap-2">
                        <span
                            v-for="c in book.concepts"
                            :key="c.id"
                            class="rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-primary"
                        >
                            {{ c.name }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
