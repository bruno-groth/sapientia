<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';

const props = defineProps({
    note: { type: Object, required: true },
    domains: { type: Array, default: () => [] },
});

const form = useForm({
    domain_id: props.note.domain_id ?? null,
    title: props.note.title ?? '',
    content: props.note.content ?? '',
    tags: props.note.tags ?? [],
});

const submit = () => {
    form.put(route('notes.update', props.note.id));
};
</script>

<template>
    <Head title="Editar Nota" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <Link :href="route('notes.show', note.id)" class="flex h-9 w-9 items-center justify-center rounded-xl bg-white border border-gray-100 text-gray-400 hover:text-gray-600 shadow-sm transition-colors">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>
                </Link>
                <h2 class="text-xl font-bold text-gray-900">Editar Nota</h2>
            </div>
        </template>

        <div class="p-6 max-w-3xl mx-auto">
            <form @submit.prevent="submit" class="space-y-6">
                <div class="rounded-2xl bg-white p-8 shadow-sm border border-gray-100 space-y-6">
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Título (Opcional)</label>
                        <input
                            v-model="form.title"
                            type="text"
                            placeholder="Um título para esta reflexão..."
                            class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all"
                        />
                        <p v-if="form.errors.title" class="mt-1 text-xs text-red-500">{{ form.errors.title }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Domínio Relacionado</label>
                        <select
                            v-model="form.domain_id"
                            class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all"
                        >
                            <option :value="null">Nenhum (Reflexão Geral)</option>
                            <option v-for="d in domains" :key="d.id" :value="d.id">{{ d.name }}</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Conteúdo</label>
                        <textarea
                            v-model="form.content"
                            rows="14"
                            placeholder="Escreva a sua nota aqui..."
                            class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all resize-none"
                            required
                        ></textarea>
                        <p v-if="form.errors.content" class="mt-1 text-xs text-red-500">{{ form.errors.content }}</p>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <Link :href="route('notes.show', note.id)" class="text-sm font-bold text-gray-400 hover:text-gray-600">Cancelar</Link>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-xl bg-primary px-8 py-3 text-sm font-bold text-white hover:bg-blue-600 shadow-md transition-all disabled:opacity-50"
                    >
                        Guardar Alterações
                    </button>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
