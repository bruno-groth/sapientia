<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import { computed } from 'vue'

const props = defineProps({
    concepts:    Array,
    books:       Array,
    defaultDate: String,
})

const form = useForm({
    concept_id:       '',
    book_id:          '',
    date:             props.defaultDate ?? new Date().toISOString().slice(0, 10),
    duration_minutes: 30,
    notes:            '',
})

// Group concepts by domain > subdomain > topic for the select
const conceptGroups = computed(() => {
    const groups = {}
    for (const c of props.concepts) {
        const domain    = c.topic?.subdomain?.domain?.name ?? 'Sem domínio'
        const subdomain = c.topic?.subdomain?.name        ?? ''
        const key       = subdomain ? `${domain} › ${subdomain}` : domain
        if (!groups[key]) groups[key] = []
        groups[key].push(c)
    }
    return groups
})

function submit() {
    form.post(route('study-sessions.store'))
}
</script>

<template>
    <Head title="Registrar Sessão" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <Link :href="route('study-sessions.index')" class="text-gray-400 hover:text-gray-600">←</Link>
                <h2 class="text-xl font-semibold text-gray-800">Registrar Sessão de Estudo</h2>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-xl px-4 sm:px-6 lg:px-8">
                <form @submit.prevent="submit" class="bg-white rounded-xl shadow-card p-6 space-y-5">

                    <!-- Concept -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Conceito <span class="text-red-500">*</span>
                        </label>
                        <select
                            v-model="form.concept_id"
                            class="w-full rounded-md border-gray-300 focus:border-primary focus:ring-primary text-sm"
                            :class="{ 'border-red-500': form.errors.concept_id }"
                        >
                            <option value="">Selecione um conceito...</option>
                            <optgroup v-for="(concepts, group) in conceptGroups" :key="group" :label="group">
                                <option v-for="c in concepts" :key="c.id" :value="c.id">
                                    {{ c.name }}
                                </option>
                            </optgroup>
                        </select>
                        <p v-if="form.errors.concept_id" class="mt-1 text-xs text-red-500">{{ form.errors.concept_id }}</p>
                    </div>

                    <!-- Book (optional) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Livro (opcional)</label>
                        <select
                            v-model="form.book_id"
                            class="w-full rounded-md border-gray-300 focus:border-primary focus:ring-primary text-sm"
                        >
                            <option value="">Nenhum</option>
                            <option v-for="b in books" :key="b.id" :value="b.id">
                                {{ b.title }}<span v-if="b.author"> — {{ b.author }}</span>
                            </option>
                        </select>
                    </div>

                    <!-- Date + Duration -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Data <span class="text-red-500">*</span></label>
                            <input
                                v-model="form.date"
                                type="date"
                                class="w-full rounded-md border-gray-300 focus:border-primary focus:ring-primary text-sm"
                                :class="{ 'border-red-500': form.errors.date }"
                                :max="new Date().toISOString().slice(0,10)"
                            />
                            <p v-if="form.errors.date" class="mt-1 text-xs text-red-500">{{ form.errors.date }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Duração (min) <span class="text-red-500">*</span></label>
                            <input
                                v-model="form.duration_minutes"
                                type="number"
                                min="1"
                                max="480"
                                class="w-full rounded-md border-gray-300 focus:border-primary focus:ring-primary text-sm"
                                :class="{ 'border-red-500': form.errors.duration_minutes }"
                            />
                            <p v-if="form.errors.duration_minutes" class="mt-1 text-xs text-red-500">{{ form.errors.duration_minutes }}</p>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Notas</label>
                        <textarea
                            v-model="form.notes"
                            rows="3"
                            class="w-full rounded-md border-gray-300 focus:border-primary focus:ring-primary text-sm"
                            placeholder="O que estudou? Reflexões, dúvidas..."
                        />
                    </div>

                    <!-- Actions -->
                    <div class="flex justify-end gap-3 pt-2">
                        <Link
                            :href="route('study-sessions.index')"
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
