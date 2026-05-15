<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted } from 'vue';

const showDomainMenu = ref(false);
const closeDomainMenu = () => { showDomainMenu.value = false; };
onMounted(() => document.addEventListener('click', closeDomainMenu));
onUnmounted(() => document.removeEventListener('click', closeDomainMenu));
import ConceptRow from '@/Components/Knowledge/ConceptRow.vue';
import ProgressBar from '@/Components/UI/ProgressBar.vue';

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

// ─── Handlers ───────────────────────────────────────────────────────────
const startStudy = (concept) => {
    router.get(route('concepts.study', concept.id));
};

const toggleSkipTopic = (topic) => {
    router.put(route('topics.update', topic.id), { is_skipped: !topic.is_skipped }, { preserveScroll: true });
};
const toggleSkipConcept = (concept) => {
    router.put(route('concepts.update', concept.id), { is_skipped: !concept.is_skipped }, { preserveScroll: true });
};

// ─── Progress helpers ─────────────────────────────────────────────────────
const conceptScore = (c) => c.status === 'completed' ? 1 : c.status === 'in_progress' ? 0.5 : 0;

const topicProgress = (topic) => {
    if (!topic.concepts.length) return 0;
    return topic.concepts.reduce((sum, c) => sum + conceptScore(c), 0) / topic.concepts.length;
};

const subdomainProgress = (subdomain) => {
    const all = subdomain.topics.flatMap(t => t.concepts);
    if (!all.length) return 0;
    return all.reduce((sum, c) => sum + conceptScore(c), 0) / all.length;
};

// ─── Delete ───────────────────────────────────────────────────────────────
const confirmDelete = (message, action) => {
    if (window.confirm(message)) action();
};

const deleteConcept = (concept) => {
    confirmDelete('Remover este conceito?', () => router.delete(route('concepts.destroy', concept.id), { preserveScroll: true }));
};
</script>

<template>
    <Head :title="domain.name" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Link :href="route('domains.index')" class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-gray-400 shadow-sm border border-gray-100 hover:text-gray-600 transition-colors">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                        </svg>
                    </Link>
                    <div class="flex items-center gap-3">
                        <span v-if="domain.icon" class="text-3xl">{{ domain.icon }}</span>
                        <div v-else class="h-10 w-10 rounded-xl flex items-center justify-center text-white text-lg font-bold shadow-sm" :style="{ backgroundColor: domain.color || '#2D7DF6' }">
                            {{ domain.name.charAt(0) }}
                        </div>
                        <div>
                            <h1 class="text-xl font-bold text-gray-900">{{ domain.name }}</h1>
                            <p v-if="domain.description" class="text-xs text-gray-500 line-clamp-1">{{ domain.description }}</p>
                        </div>
                    </div>
                </div>
                <!-- ⋯ dropdown -->
                <div class="relative" @click.stop>
                    <button
                        @click="showDomainMenu = !showDomainMenu"
                        class="flex h-9 w-9 items-center justify-center rounded-xl border border-gray-200 bg-white text-gray-400 hover:text-gray-700 shadow-sm transition-colors"
                    >
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/>
                        </svg>
                    </button>
                    <div v-if="showDomainMenu" class="absolute right-0 top-full mt-1 z-50 w-40 rounded-xl border border-gray-100 bg-white shadow-lg py-1">
                        <Link
                            :href="route('domains.edit', domain.id)"
                            class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors"
                        >
                            <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                            </svg>
                            Editar
                        </Link>
                        <button
                            @click="confirmDelete('Remover este domínio e todo seu conteúdo?', () => router.delete(route('domains.destroy', domain.id)))"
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

        <div class="space-y-8 p-6 pb-20">
            <!-- Knowledge tree -->
            <div class="max-w-4xl space-y-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-gray-400">Mapa do Domínio</h3>
                </div>

                <div class="space-y-4">
                    <!-- Subdomain -->
                    <div
                        v-for="subdomain in domain.subdomains"
                        :key="subdomain.id"
                        class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden"
                    >
                        <!-- Subdomain header -->
                        <div class="flex items-center justify-between px-5 py-4 cursor-pointer hover:bg-gray-50 transition-colors" @click="toggleSubdomain(subdomain.id)">
                            <div class="flex items-center gap-3">
                                <svg
                                    :class="['h-5 w-5 text-gray-300 transition-transform', expandedSubdomains.includes(subdomain.id) ? 'rotate-90 text-primary' : '']"
                                    fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                </svg>
                                <span class="text-base font-bold text-gray-800">{{ subdomain.name }}</span>
                                <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-[10px] font-black uppercase text-gray-400">
                                    {{ subdomain.topics.length }} Tópicos
                                </span>
                            </div>
                            <div class="flex items-center gap-3" @click.stop>
                                <div class="hidden sm:flex items-center gap-2">
                                    <ProgressBar :progress="subdomainProgress(subdomain)" :color="domain.color || '#2D7DF6'" height="h-1" class="w-20" />
                                    <span class="text-[10px] font-bold text-gray-400 w-8 text-right">{{ Math.round(subdomainProgress(subdomain) * 100) }}%</span>
                                </div>
                                <button
                                    @click="openAddTopic(subdomain.id)"
                                    class="rounded-lg p-2 text-primary hover:bg-primary/5 transition-colors"
                                    title="Adicionar tópico"
                                >
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                    </svg>
                                </button>
                                <button
                                    @click="confirmDelete('Remover este subdomínio?', () => router.delete(route('subdomains.destroy', subdomain.id), { preserveScroll: true }))"
                                    class="rounded-lg p-2 text-gray-300 hover:text-red-500 hover:bg-red-50 transition-colors"
                                >
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Add Topic inline form -->
                        <div v-if="addTopicSubdomainId === subdomain.id" class="border-t border-gray-50 px-5 py-4 bg-gray-50/50" @click.stop>
                            <form @submit.prevent="submitTopic" class="flex items-center gap-2">
                                <input
                                    v-model="addTopicForm.name"
                                    type="text"
                                    placeholder="Nome do tópico..."
                                    class="flex-1 rounded-xl border border-gray-200 px-4 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                                    autofocus
                                    required
                                />
                                <button type="submit" :disabled="addTopicForm.processing" class="rounded-xl bg-primary px-5 py-2 text-sm font-bold text-white hover:bg-blue-600 disabled:opacity-60 transition-all">
                                    Adicionar
                                </button>
                                <button type="button" @click="addTopicSubdomainId = null" class="rounded-xl border border-gray-200 bg-white px-5 py-2 text-sm font-bold text-gray-500 hover:bg-gray-50 transition-all">
                                    Cancelar
                                </button>
                            </form>
                        </div>

                        <!-- Topics -->
                        <div v-show="expandedSubdomains.includes(subdomain.id)" class="border-t border-gray-50 bg-gray-50/20">
                            <div
                                v-for="topic in subdomain.topics"
                                :key="topic.id"
                                class="border-b border-gray-50 last:border-0"
                            >
                                <!-- Topic header -->
                                <div
                                    class="flex items-center justify-between px-8 py-3 cursor-pointer hover:bg-white transition-colors"
                                    :class="topic.is_skipped ? 'opacity-50' : ''"
                                    @click="toggleTopic(topic.id)"
                                >
                                    <div class="flex items-center gap-3">
                                        <svg
                                            :class="['h-4 w-4 text-gray-300 transition-transform', expandedTopics.includes(topic.id) ? 'rotate-90 text-primary' : '']"
                                            fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor"
                                        >
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                        </svg>
                                        <span :class="['text-sm font-bold', topic.is_skipped ? 'line-through text-gray-400' : 'text-gray-700']">
                                            {{ topic.name }}
                                        </span>
                                        <span class="text-[10px] font-bold text-gray-300">
                                            {{ topic.concepts.length }}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-3" @click.stop>
                                        <div v-if="topic.concepts.length" class="hidden sm:flex items-center gap-1.5">
                                            <ProgressBar :progress="topicProgress(topic)" :color="domain.color || '#2D7DF6'" height="h-1" class="w-14" />
                                            <span class="text-[10px] text-gray-300">{{ Math.round(topicProgress(topic) * 100) }}%</span>
                                        </div>
                                        <button
                                            @click="toggleSkipTopic(topic)"
                                            :class="['rounded-lg p-1.5 transition-colors', topic.is_skipped ? 'text-amber-500 bg-amber-50' : 'text-gray-300 hover:text-amber-500 hover:bg-amber-50']"
                                            :title="topic.is_skipped ? 'Reativar' : 'Pular'"
                                        >
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8.689c0-.864.933-1.406 1.683-.977l7.108 4.061a1.125 1.125 0 0 1 0 1.954l-7.108 4.061A1.125 1.125 0 0 1 3 16.811V8.69ZM12.75 8.689c0-.864.933-1.406 1.683-.977l7.108 4.061a1.125 1.125 0 0 1 0 1.954l-7.108 4.061a1.125 1.125 0 0 1-1.683-.977V8.69Z" />
                                            </svg>
                                        </button>
                                        <button
                                            @click="openAddConcept(topic.id)"
                                            class="rounded-lg p-1.5 text-primary hover:bg-primary/5 transition-colors"
                                            title="Novo conceito"
                                        >
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <!-- Add Concept inline form -->
                                <div v-if="addConceptTopicId === topic.id" class="px-12 py-3 bg-white border-b border-gray-50" @click.stop>
                                    <form @submit.prevent="submitConcept" class="flex items-center gap-2">
                                        <input
                                            v-model="addConceptForm.name"
                                            type="text"
                                            placeholder="Novo conceito..."
                                            class="flex-1 rounded-xl border border-gray-200 px-4 py-1.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                                            autofocus
                                            required
                                        />
                                        <button type="submit" :disabled="addConceptForm.processing" class="rounded-xl bg-primary px-4 py-1.5 text-xs font-bold text-white hover:bg-blue-600 transition-all">
                                            Adicionar
                                        </button>
                                        <button type="button" @click="addConceptTopicId = null" class="rounded-xl border border-gray-200 bg-white px-4 py-1.5 text-xs font-bold text-gray-500 hover:bg-gray-50 transition-all">
                                            Cancelar
                                        </button>
                                    </form>
                                </div>

                                <!-- Concepts -->
                                <div v-show="expandedTopics.includes(topic.id)" class="px-12 py-3 space-y-2">
                                    <ConceptRow
                                        v-for="concept in topic.concepts"
                                        :key="concept.id"
                                        :concept="concept"
                                        @start-study="startStudy"
                                        @toggle-skip="toggleSkipConcept"
                                        @delete="deleteConcept"
                                    />

                                    <p v-if="!topic.concepts.length" class="py-4 text-center text-xs text-gray-400 italic bg-white rounded-xl border border-dashed border-gray-100">
                                        Nenhum conceito cadastrado
                                    </p>
                                </div>
                            </div>

                            <p v-if="!subdomain.topics.length" class="px-8 py-6 text-center text-sm text-gray-400 italic">
                                Nenhum tópico cadastrado
                            </p>
                        </div>
                    </div>

                    <!-- Add Subdomain -->
                    <div v-if="!showAddSubdomain">
                        <button
                            @click="showAddSubdomain = true"
                            class="flex items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-gray-200 px-6 py-4 text-sm font-bold text-gray-400 hover:border-primary/40 hover:text-primary hover:bg-blue-50/30 transition-all w-full group"
                        >
                            <svg class="h-5 w-5 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            Adicionar Subdomínio
                        </button>
                    </div>
                    <div v-else class="rounded-2xl border-2 border-primary/20 bg-blue-50/20 p-5 shadow-sm">
                        <form @submit.prevent="submitSubdomain" class="flex items-center gap-2">
                            <input
                                v-model="addSubdomainForm.name"
                                type="text"
                                placeholder="Nome do subdomínio (ex: Filosofia Antiga)..."
                                class="flex-1 rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-inner"
                                autofocus
                                required
                            />
                            <button type="submit" :disabled="addSubdomainForm.processing" class="rounded-xl bg-primary px-6 py-2.5 text-sm font-bold text-white hover:bg-blue-600 disabled:opacity-60 transition-all shadow-md">
                                Criar
                            </button>
                            <button type="button" @click="showAddSubdomain = false" class="rounded-xl border border-gray-200 bg-white px-6 py-2.5 text-sm font-bold text-gray-500 hover:bg-gray-50 transition-all">
                                Cancelar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
