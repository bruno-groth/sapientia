<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    domain: {
        type: Object,
        required: true,
    },
});

// ─── State ────────────────────────────────────────────────────────────────
const expandedSubdomains = ref(props.domain.subdomains.map(s => s.id));
const expandedTopics = ref([]);

const toggleSubdomain = (id) => {
    const idx = expandedSubdomains.value.indexOf(id);
    if (idx >= 0) expandedSubdomains.value.splice(idx, 1);
    else expandedSubdomains.value.push(id);
};

const toggleTopic = (id) => {
    const idx = expandedTopics.value.indexOf(id);
    if (idx >= 0) expandedTopics.value.splice(idx, 1);
    else expandedTopics.value.push(id);
};

// ─── Inline Add Subdomain ─────────────────────────────────────────────────
const showAddSubdomain = ref(false);
const addSubdomainForm = useForm({ domain_id: props.domain.id, name: '', description: '', order: 0 });
const submitSubdomain = () => addSubdomainForm.post(route('subdomains.store'), {
    onSuccess: () => { showAddSubdomain.value = false; addSubdomainForm.reset('name', 'description'); },
});

// ─── Inline Add Topic ─────────────────────────────────────────────────────
const addTopicSubdomainId = ref(null);
const addTopicForm = useForm({ subdomain_id: null, name: '', description: '', order: 0 });
const openAddTopic = (subdomainId) => { addTopicSubdomainId.value = subdomainId; addTopicForm.subdomain_id = subdomainId; };
const submitTopic = () => addTopicForm.post(route('topics.store'), {
    onSuccess: () => { addTopicSubdomainId.value = null; addTopicForm.reset('name', 'description'); },
});

// ─── Inline Add Concept ───────────────────────────────────────────────────
const addConceptTopicId = ref(null);
const addConceptForm = useForm({ topic_id: null, name: '', description: '', difficulty: 3, weight: 1.0 });
const openAddConcept = (topicId) => { addConceptTopicId.value = topicId; addConceptForm.topic_id = topicId; };
const submitConcept = () => addConceptForm.post(route('concepts.store'), {
    onSuccess: () => { addConceptTopicId.value = null; addConceptForm.reset('name', 'description'); },
});

// ─── Skip Toggle ──────────────────────────────────────────────────────────
const toggleSkipTopic = (topic) => {
    router.put(route('topics.update', topic.id), { is_skipped: !topic.is_skipped }, { preserveScroll: true });
};
const toggleSkipConcept = (concept) => {
    router.put(route('concepts.update', concept.id), { is_skipped: !concept.is_skipped }, { preserveScroll: true });
};

// ─── Delete ───────────────────────────────────────────────────────────────
const confirmDelete = (message, action) => {
    if (window.confirm(message)) action();
};
</script>

<template>
    <Head :title="domain.name" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <Link :href="route('domains.index')" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                        </svg>
                    </Link>
                    <div class="flex items-center gap-2">
                        <span v-if="domain.icon" class="text-2xl">{{ domain.icon }}</span>
                        <div v-else class="h-7 w-7 rounded-lg flex items-center justify-center text-white text-xs font-bold" :style="{ backgroundColor: domain.color || '#2D7DF6' }">
                            {{ domain.name.charAt(0) }}
                        </div>
                        <h1 class="text-xl font-semibold text-gray-900">{{ domain.name }}</h1>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <Link
                        :href="route('domains.edit', domain.id)"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                        </svg>
                        Editar
                    </Link>
                    <button
                        @click="confirmDelete('Remover este domínio e todo seu conteúdo?', () => router.delete(route('domains.destroy', domain.id)))"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 px-3 py-1.5 text-sm font-medium text-red-600 hover:bg-red-50 transition-colors"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                        </svg>
                        Excluir
                    </button>
                </div>
            </div>
        </template>

        <div class="p-6">
            <!-- Domain description -->
            <p v-if="domain.description" class="mb-6 text-sm text-gray-600 max-w-2xl">{{ domain.description }}</p>

            <!-- Knowledge tree -->
            <div class="space-y-3">
                <!-- Subdomain -->
                <div
                    v-for="subdomain in domain.subdomains"
                    :key="subdomain.id"
                    class="rounded-xl border border-gray-200 bg-white overflow-hidden shadow-sm"
                >
                    <!-- Subdomain header -->
                    <div class="flex items-center justify-between px-4 py-3 cursor-pointer hover:bg-gray-50 transition-colors" @click="toggleSubdomain(subdomain.id)">
                        <div class="flex items-center gap-2">
                            <svg
                                :class="['h-4 w-4 text-gray-400 transition-transform', expandedSubdomains.includes(subdomain.id) ? 'rotate-90' : '']"
                                fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                            <span class="font-semibold text-gray-800">{{ subdomain.name }}</span>
                            <span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs text-gray-500">
                                {{ subdomain.topics.length }} tópico{{ subdomain.topics.length !== 1 ? 's' : '' }}
                            </span>
                        </div>
                        <div class="flex items-center gap-1" @click.stop>
                            <button
                                @click="openAddTopic(subdomain.id)"
                                class="rounded p-1 text-xs text-primary hover:bg-primary/10 transition-colors"
                                title="Adicionar tópico"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                            <button
                                @click="confirmDelete('Remover este subdomínio?', () => router.delete(route('subdomains.destroy', subdomain.id), { preserveScroll: true }))"
                                class="rounded p-1 text-xs text-red-400 hover:bg-red-50 transition-colors"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Add Topic inline form -->
                    <div v-if="addTopicSubdomainId === subdomain.id" class="border-t border-gray-100 px-4 py-3 bg-blue-50/50" @click.stop>
                        <form @submit.prevent="submitTopic" class="flex items-center gap-2">
                            <input
                                v-model="addTopicForm.name"
                                type="text"
                                placeholder="Nome do tópico..."
                                class="flex-1 rounded-md border border-gray-300 px-3 py-1.5 text-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
                                autofocus
                                required
                            />
                            <button type="submit" :disabled="addTopicForm.processing" class="rounded-md bg-primary px-3 py-1.5 text-sm font-medium text-white hover:bg-primary/90 disabled:opacity-60">
                                Adicionar
                            </button>
                            <button type="button" @click="addTopicSubdomainId = null" class="rounded-md border border-gray-300 px-3 py-1.5 text-sm text-gray-600 hover:bg-gray-100">
                                Cancelar
                            </button>
                        </form>
                    </div>

                    <!-- Topics -->
                    <div v-show="expandedSubdomains.includes(subdomain.id)" class="border-t border-gray-100">
                        <div
                            v-for="topic in subdomain.topics"
                            :key="topic.id"
                            class="border-b border-gray-50 last:border-0"
                        >
                            <!-- Topic header -->
                            <div
                                class="flex items-center justify-between px-6 py-2.5 cursor-pointer hover:bg-gray-50 transition-colors"
                                :class="topic.is_skipped ? 'opacity-50' : ''"
                                @click="toggleTopic(topic.id)"
                            >
                                <div class="flex items-center gap-2">
                                    <svg
                                        :class="['h-3.5 w-3.5 text-gray-400 transition-transform', expandedTopics.includes(topic.id) ? 'rotate-90' : '']"
                                        fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                    >
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                    </svg>
                                    <span :class="['text-sm font-medium', topic.is_skipped ? 'line-through text-gray-400' : 'text-gray-700']">
                                        {{ topic.name }}
                                    </span>
                                    <span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs text-gray-400">
                                        {{ topic.concepts.length }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-1" @click.stop>
                                    <button
                                        @click="toggleSkipTopic(topic)"
                                        :class="['rounded p-1 text-xs transition-colors', topic.is_skipped ? 'text-amber-500 hover:bg-amber-50' : 'text-gray-400 hover:bg-gray-100']"
                                        :title="topic.is_skipped ? 'Reativar tópico' : 'Pular tópico'"
                                    >
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8.689c0-.864.933-1.406 1.683-.977l7.108 4.061a1.125 1.125 0 0 1 0 1.954l-7.108 4.061A1.125 1.125 0 0 1 3 16.811V8.69ZM12.75 8.689c0-.864.933-1.406 1.683-.977l7.108 4.061a1.125 1.125 0 0 1 0 1.954l-7.108 4.061a1.125 1.125 0 0 1-1.683-.977V8.69Z" />
                                        </svg>
                                    </button>
                                    <button
                                        @click="openAddConcept(topic.id)"
                                        class="rounded p-1 text-xs text-primary hover:bg-primary/10 transition-colors"
                                        title="Adicionar conceito"
                                    >
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                        </svg>
                                    </button>
                                    <button
                                        @click="confirmDelete('Remover este tópico?', () => router.delete(route('topics.destroy', topic.id), { preserveScroll: true }))"
                                        class="rounded p-1 text-xs text-red-400 hover:bg-red-50 transition-colors"
                                    >
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Add Concept inline form -->
                            <div v-if="addConceptTopicId === topic.id" class="px-10 py-2 bg-blue-50/50 border-b border-gray-100" @click.stop>
                                <form @submit.prevent="submitConcept" class="flex items-center gap-2">
                                    <input
                                        v-model="addConceptForm.name"
                                        type="text"
                                        placeholder="Nome do conceito..."
                                        class="flex-1 rounded-md border border-gray-300 px-3 py-1 text-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
                                        autofocus
                                        required
                                    />
                                    <button type="submit" :disabled="addConceptForm.processing" class="rounded-md bg-primary px-3 py-1 text-sm font-medium text-white hover:bg-primary/90 disabled:opacity-60">
                                        Adicionar
                                    </button>
                                    <button type="button" @click="addConceptTopicId = null" class="rounded-md border border-gray-300 px-3 py-1 text-sm text-gray-600 hover:bg-gray-100">
                                        Cancelar
                                    </button>
                                </form>
                            </div>

                            <!-- Concepts -->
                            <div v-show="expandedTopics.includes(topic.id)" class="px-10 py-1 space-y-0.5 bg-gray-50/50">
                                <div
                                    v-for="concept in topic.concepts"
                                    :key="concept.id"
                                    :class="['flex items-center justify-between rounded-md px-3 py-1.5 text-sm group', concept.is_skipped ? 'opacity-50' : 'hover:bg-white transition-colors']"
                                >
                                    <div class="flex items-center gap-2">
                                        <span :class="['w-1.5 h-1.5 rounded-full shrink-0', concept.is_skipped ? 'bg-gray-300' : 'bg-primary']" />
                                        <span :class="concept.is_skipped ? 'line-through text-gray-400' : 'text-gray-700'">
                                            {{ concept.name }}
                                        </span>
                                        <!-- Difficulty stars -->
                                        <span class="text-xs text-gray-300">
                                            <span v-for="n in concept.difficulty" :key="n" class="text-amber-400">★</span>
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <button
                                            @click="toggleSkipConcept(concept)"
                                            :class="['rounded p-0.5 text-xs transition-colors', concept.is_skipped ? 'text-amber-500' : 'text-gray-400 hover:text-amber-500']"
                                            title="Pular/reativar conceito"
                                        >
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8.689c0-.864.933-1.406 1.683-.977l7.108 4.061a1.125 1.125 0 0 1 0 1.954l-7.108 4.061A1.125 1.125 0 0 1 3 16.811V8.69ZM12.75 8.689c0-.864.933-1.406 1.683-.977l7.108 4.061a1.125 1.125 0 0 1 0 1.954l-7.108 4.061a1.125 1.125 0 0 1-1.683-.977V8.69Z" />
                                            </svg>
                                        </button>
                                        <button
                                            @click="confirmDelete('Remover este conceito?', () => router.delete(route('concepts.destroy', concept.id), { preserveScroll: true }))"
                                            class="rounded p-0.5 text-xs text-red-400 hover:text-red-600"
                                        >
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <p v-if="!topic.concepts.length" class="py-2 text-xs text-gray-400 italic">
                                    Nenhum conceito cadastrado
                                </p>
                            </div>
                        </div>

                        <p v-if="!subdomain.topics.length" class="px-6 py-3 text-sm text-gray-400 italic">
                            Nenhum tópico cadastrado
                        </p>
                    </div>
                </div>

                <!-- Add Subdomain -->
                <div v-if="!showAddSubdomain">
                    <button
                        @click="showAddSubdomain = true"
                        class="flex items-center gap-2 rounded-xl border-2 border-dashed border-gray-200 px-4 py-3 text-sm text-gray-400 hover:border-primary/40 hover:text-primary transition-colors w-full"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Adicionar Subdomínio
                    </button>
                </div>
                <div v-else class="rounded-xl border border-primary/30 bg-blue-50/30 p-4">
                    <form @submit.prevent="submitSubdomain" class="flex items-center gap-2">
                        <input
                            v-model="addSubdomainForm.name"
                            type="text"
                            placeholder="Nome do subdomínio..."
                            class="flex-1 rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
                            autofocus
                            required
                        />
                        <button type="submit" :disabled="addSubdomainForm.processing" class="rounded-md bg-primary px-4 py-2 text-sm font-medium text-white hover:bg-primary/90 disabled:opacity-60">
                            Adicionar
                        </button>
                        <button type="button" @click="showAddSubdomain = false" class="rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-600 hover:bg-gray-100">
                            Cancelar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
