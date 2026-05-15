<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FlashMessages from '@/Components/UI/FlashMessages.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    paths: { type: Array, default: () => [] },
});

const showCreate = ref(false);
const form = useForm({ name: '', description: '' });

const submit = () => {
    form.post(route('learning-paths.store'), {
        onSuccess: () => { showCreate.value = false; form.reset(); },
    });
};

const deletePath = (path) => {
    if (confirm(`Remover a trilha "${path.name}"?`)) {
        router.delete(route('learning-paths.destroy', path.id));
    }
};
</script>

<template>
    <Head title="Trilhas de Estudo" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h1 class="text-xl font-bold text-gray-900">Trilhas de Estudo</h1>
                <p class="text-xs text-gray-500">Planos de estudo sequenciais para os seus objectivos</p>
            </div>
        </template>

        <div class="max-w-4xl mx-auto space-y-6 pb-20">
            <FlashMessages />

            <!-- Create form -->
            <div v-if="showCreate" class="rounded-2xl border-2 border-primary/20 bg-blue-50/20 p-6 shadow-sm">
                <h3 class="text-sm font-bold text-gray-700 mb-4">Nova Trilha</h3>
                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <input
                            v-model="form.name"
                            type="text"
                            placeholder="Nome da trilha (ex: Filosofia Clássica)"
                            class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                            autofocus
                            required
                        />
                        <p v-if="form.errors.name" class="mt-1 text-xs text-red-500">{{ form.errors.name }}</p>
                    </div>
                    <div>
                        <textarea
                            v-model="form.description"
                            placeholder="Descrição opcional..."
                            rows="2"
                            class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 resize-none"
                        ></textarea>
                    </div>
                    <div class="flex gap-3">
                        <button type="submit" :disabled="form.processing" class="rounded-xl bg-primary px-6 py-2.5 text-sm font-bold text-white hover:bg-blue-600 disabled:opacity-60 transition-all shadow-md">
                            Criar Trilha
                        </button>
                        <button type="button" @click="showCreate = false" class="rounded-xl border border-gray-200 bg-white px-6 py-2.5 text-sm font-bold text-gray-500 hover:bg-gray-50 transition-all">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>

            <!-- Empty state -->
            <div v-if="paths.length === 0 && !showCreate" class="flex flex-col items-center justify-center py-24 text-center">
                <div class="h-20 w-20 rounded-full bg-gray-50 flex items-center justify-center mb-6 text-4xl">🗺️</div>
                <h3 class="text-lg font-bold text-gray-900 mb-1">Nenhuma trilha criada</h3>
                <p class="text-sm text-gray-400 mb-8 max-w-xs">Crie uma trilha para organizar os conceitos que quer estudar em sequência.</p>
                <button @click="showCreate = true" class="inline-flex items-center gap-2 rounded-xl bg-primary px-6 py-2.5 text-sm font-bold text-white hover:bg-blue-600 shadow-sm transition-all">
                    Criar primeira trilha
                </button>
            </div>

            <!-- Path cards -->
            <div v-if="paths.length > 0" class="space-y-4">
                <Link
                    v-for="path in paths"
                    :key="path.id"
                    :href="route('learning-paths.show', path.id)"
                    class="group relative rounded-2xl bg-white border shadow-sm overflow-hidden transition-all hover:shadow-md block"
                    :class="path.is_active ? 'border-amber-200 shadow-amber-50' : 'border-gray-100'"
                >
                    <!-- Active indicator stripe -->
                    <div v-if="path.is_active" class="absolute top-0 left-0 right-0 h-0.5 bg-gradient-to-r from-amber-400 to-amber-300" />

                    <div class="flex items-center gap-5 px-6 py-5">
                        <!-- Icon / number -->
                        <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl text-2xl"
                             :class="path.is_active ? 'bg-amber-50' : 'bg-gray-50'">
                            {{ path.is_active ? '★' : '○' }}
                        </div>

                        <!-- Info -->
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-0.5">
                                <h3 class="font-bold text-gray-900 truncate group-hover:text-primary transition-colors">{{ path.name }}</h3>
                                <span v-if="path.is_active" class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-black uppercase tracking-wider text-amber-700">
                                    Activa
                                </span>
                            </div>
                            <p v-if="path.description" class="text-xs text-gray-400 truncate">{{ path.description }}</p>
                            <p class="text-xs text-gray-300 mt-0.5">{{ path.items_count }} conceito(s)</p>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <Link
                                :href="route('learning-paths.show', path.id)"
                                class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-xs font-bold text-gray-600 hover:bg-gray-50 transition-all"
                            >
                                Ver Trilha
                            </Link>
                            <button
                                @click="deletePath(path)"
                                class="rounded-lg p-2 text-gray-300 hover:text-red-500 hover:bg-red-50 transition-colors"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </Link>

                <!-- Add path card -->
                <button
                    v-if="!showCreate"
                    @click="showCreate = true"
                    class="group flex w-full items-center justify-center gap-3 rounded-2xl border-2 border-dashed border-gray-200 py-5 text-sm font-bold text-gray-400 transition-all hover:border-primary/40 hover:text-primary hover:bg-primary/5"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Nova Trilha
                </button>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
