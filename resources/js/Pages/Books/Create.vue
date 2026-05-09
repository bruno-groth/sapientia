<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const form = useForm({
    title: '',
    author: '',
    cover_url: '',
    year: '',
    notes: '',
})

function submit() {
    form.post(route('books.store'))
}
</script>

<template>
    <Head title="Novo Livro" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <Link :href="route('books.index')" class="text-gray-400 hover:text-gray-600">←</Link>
                <h2 class="text-xl font-semibold text-gray-800">Novo Livro</h2>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-xl px-4 sm:px-6 lg:px-8">
                <form @submit.prevent="submit" class="bg-white rounded-xl shadow-card p-6 space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Título <span class="text-red-500">*</span></label>
                        <input
                            v-model="form.title"
                            type="text"
                            class="w-full rounded-md border-gray-300 focus:border-primary focus:ring-primary text-sm"
                            :class="{ 'border-red-500': form.errors.title }"
                            placeholder="Ex: A República"
                        />
                        <p v-if="form.errors.title" class="mt-1 text-xs text-red-500">{{ form.errors.title }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Autor</label>
                        <input
                            v-model="form.author"
                            type="text"
                            class="w-full rounded-md border-gray-300 focus:border-primary focus:ring-primary text-sm"
                            placeholder="Ex: Platão"
                        />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Ano</label>
                            <input
                                v-model="form.year"
                                type="number"
                                class="w-full rounded-md border-gray-300 focus:border-primary focus:ring-primary text-sm"
                                placeholder="Ex: -380"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">URL da Capa</label>
                            <input
                                v-model="form.cover_url"
                                type="url"
                                class="w-full rounded-md border-gray-300 focus:border-primary focus:ring-primary text-sm"
                                placeholder="https://..."
                            />
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Notas</label>
                        <textarea
                            v-model="form.notes"
                            rows="3"
                            class="w-full rounded-md border-gray-300 focus:border-primary focus:ring-primary text-sm"
                            placeholder="Observações sobre o livro..."
                        />
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <Link
                            :href="route('books.index')"
                            class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-600 hover:bg-gray-50 transition"
                        >
                            Cancelar
                        </Link>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="rounded-lg bg-primary px-5 py-2 text-sm font-medium text-white hover:bg-blue-600 disabled:opacity-50 transition"
                        >
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
