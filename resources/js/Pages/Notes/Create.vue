<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';

defineProps({
    domains: Array,
});

const form = useForm({
    domain_id: null,
    title: '',
    content: '',
    tags: [],
});

const submit = () => {
    form.post(route('notes.store'));
};
</script>

<template>
    <Head title="Nova Nota" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-bold text-gray-900">Nova Nota Livre</h2>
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
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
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
                    </div>

                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Conteúdo</label>
                        <textarea
                            v-model="form.content"
                            rows="12"
                            placeholder="Escreva a sua nota aqui..."
                            class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all resize-none"
                            required
                        ></textarea>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-4">
                    <Link :href="route('notes.index')" class="text-sm font-bold text-gray-400 hover:text-gray-600">Cancelar</Link>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-xl bg-primary px-8 py-3 text-sm font-bold text-white hover:bg-blue-600 shadow-md transition-all disabled:opacity-50"
                    >
                        Salvar Nota
                    </button>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
