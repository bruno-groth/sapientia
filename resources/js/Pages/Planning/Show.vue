<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FlashMessages from '@/Components/UI/FlashMessages.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, computed, watch } from 'vue';

const props = defineProps({
    path:        { type: Object, required: true },
    items:       { type: Array, default: () => [] },
    allConcepts: { type: Array, default: () => [] },
});

// ─── Add Concept ────────────────────────────────────────────────────────────
const showAddConcept = ref(false);
const searchQuery = ref('');
const selectedConceptId = ref(null);

const filteredConcepts = computed(() => {
    const q = searchQuery.value.toLowerCase();
    const existingIds = props.items.map(i => i.concept.id);
    return props.allConcepts
        .filter(c => !existingIds.includes(c.id))
        .filter(c => !q || c.name.toLowerCase().includes(q) || c.domain_name.toLowerCase().includes(q))
        .slice(0, 20);
});

const addConcept = (conceptId) => {
    router.post(route('learning-paths.concepts.add', props.path.id), { concept_id: conceptId }, {
        preserveScroll: true,
        onSuccess: () => { showAddConcept.value = false; searchQuery.value = ''; selectedConceptId.value = null; },
    });
};

const removeConcept = (item) => {
    if (confirm(`Remover "${item.concept.name}" da trilha?`)) {
        router.delete(route('learning-paths.concepts.remove', { learningPath: props.path.id, item: item.id }), {
            preserveScroll: true,
        });
    }
};

// ─── Reorder (drag & drop) ───────────────────────────────────────────────────
const dragIndex = ref(null);
const dragOverIndex = ref(null);
const localItems = ref([...props.items]);

watch(() => props.items, (newItems) => {
    localItems.value = [...newItems];
}, { deep: true });

const onDragStart = (index) => { dragIndex.value = index; };
const onDragOver = (e, index) => { e.preventDefault(); dragOverIndex.value = index; };
const onDrop = (index) => {
    if (dragIndex.value === null || dragIndex.value === index) return;
    const arr = [...localItems.value];
    const [moved] = arr.splice(dragIndex.value, 1);
    arr.splice(index, 0, moved);
    localItems.value = arr;
    dragIndex.value = null;
    dragOverIndex.value = null;
    saveOrder();
};
const onDragEnd = () => { dragIndex.value = null; dragOverIndex.value = null; };

const saveOrder = () => {
    const payload = localItems.value.map((item, i) => ({ id: item.id, order: i + 1 }));
    router.put(route('learning-paths.reorder', props.path.id), { items: payload }, { preserveScroll: true });
};

// ─── Activate / Deactivate ──────────────────────────────────────────────────
const activate = () => {
    router.post(route('learning-paths.activate', props.path.id), {}, { preserveScroll: true });
};
const deactivate = () => {
    router.post(route('learning-paths.deactivate', props.path.id), {}, { preserveScroll: true });
};

// ─── Status helpers ──────────────────────────────────────────────────────────
const statusConfig = {
    completed:   { icon: '✓', bg: 'bg-green-500', ring: 'ring-green-200', text: 'text-green-700', label: 'Concluído' },
    in_progress: { icon: '◐', bg: 'bg-blue-500',  ring: 'ring-blue-200',  text: 'text-blue-700',  label: 'Em progresso' },
    not_started: { icon: '○', bg: 'bg-gray-200',   ring: 'ring-gray-100',  text: 'text-gray-500',  label: 'Não iniciado' },
};

const getStatus = (status) => statusConfig[status] ?? statusConfig.not_started;
</script>

<template>
    <Head :title="path.name" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <Link :href="route('learning-paths.index')" class="flex h-9 w-9 items-center justify-center rounded-xl bg-white border border-gray-100 text-gray-400 hover:text-gray-600 shadow-sm transition-colors">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                        </svg>
                    </Link>
                    <div>
                        <div class="flex items-center gap-2">
                            <h1 class="text-xl font-bold text-gray-900">{{ path.name }}</h1>
                            <span v-if="path.is_active" class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[10px] font-black uppercase tracking-wider text-amber-700">★ Activa</span>
                        </div>
                        <p v-if="path.description" class="text-xs text-gray-500 mt-0.5">{{ path.description }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <button
                        v-if="!path.is_active"
                        @click="activate"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-amber-50 border border-amber-200 px-4 py-2 text-sm font-bold text-amber-700 hover:bg-amber-100 transition-all"
                    >
                        ★ Tornar Activa
                    </button>
                    <button
                        v-else
                        @click="deactivate"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-bold text-gray-500 hover:bg-gray-50 transition-all"
                    >
                        Desativar
                    </button>
                </div>
            </div>
        </template>

        <div class="max-w-2xl mx-auto pb-20 space-y-6">
            <FlashMessages />

            <!-- Add concept panel -->
            <div v-if="showAddConcept" class="rounded-2xl border-2 border-primary/20 bg-blue-50/20 p-5">
                <h3 class="text-xs font-black uppercase tracking-widest text-gray-400 mb-3">Adicionar Conceito à Trilha</h3>
                <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Pesquisar conceito ou domínio..."
                    class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 mb-3"
                    autofocus
                />
                <div class="max-h-64 overflow-y-auto space-y-1">
                    <button
                        v-for="concept in filteredConcepts"
                        :key="concept.id"
                        @click="addConcept(concept.id)"
                        class="w-full flex items-center gap-3 rounded-xl px-4 py-2.5 text-left hover:bg-white border border-transparent hover:border-gray-100 transition-all group"
                    >
                        <span class="h-2 w-2 rounded-full flex-shrink-0" :style="{ backgroundColor: concept.domain_color || '#2D7DF6' }" />
                        <span class="text-sm font-medium text-gray-700 group-hover:text-primary flex-1">{{ concept.name }}</span>
                        <span class="text-[10px] text-gray-400">{{ concept.domain_name }}</span>
                    </button>
                    <p v-if="filteredConcepts.length === 0" class="py-8 text-center text-sm text-gray-400 italic">
                        Nenhum conceito encontrado
                    </p>
                </div>
                <button @click="showAddConcept = false" class="mt-3 text-xs text-gray-400 hover:text-gray-600">Fechar</button>
            </div>

            <!-- Empty state -->
            <div v-if="localItems.length === 0" class="flex flex-col items-center justify-center py-20 text-center">
                <div class="h-16 w-16 rounded-full bg-gray-50 flex items-center justify-center mb-4 text-3xl">🛤️</div>
                <p class="text-sm font-bold text-gray-700 mb-1">Trilha vazia</p>
                <p class="text-xs text-gray-400 mb-6">Adicione conceitos para construir o seu plano de estudo.</p>
                <button @click="showAddConcept = true" class="text-sm font-bold text-primary hover:underline">+ Adicionar primeiro conceito</button>
            </div>

            <!-- Vertical trail -->
            <div v-else class="relative">
                <!-- Vertical line connecting nodes -->
                <div class="absolute left-6 top-6 bottom-6 w-0.5 bg-gray-100" />

                <div class="space-y-0">
                    <div
                        v-for="(item, index) in localItems"
                        :key="item.id"
                        draggable="true"
                        @dragstart="onDragStart(index)"
                        @dragover="onDragOver($event, index)"
                        @drop="onDrop(index)"
                        @dragend="onDragEnd"
                        class="relative flex gap-4 pb-4 group"
                        :class="dragOverIndex === index ? 'opacity-50' : ''"
                    >
                        <!-- Node circle -->
                        <div class="relative z-10 flex-shrink-0">
                            <div
                                class="flex h-12 w-12 items-center justify-center rounded-full text-white text-lg font-black ring-4 transition-all"
                                :class="[getStatus(item.status).bg, getStatus(item.status).ring]"
                            >
                                {{ getStatus(item.status).icon }}
                            </div>
                            <span class="absolute -bottom-1 -right-1 flex h-5 w-5 items-center justify-center rounded-full bg-white border border-gray-100 text-[9px] font-black text-gray-400 shadow-sm">
                                {{ index + 1 }}
                            </span>
                        </div>

                        <!-- Card -->
                        <div class="flex-1 rounded-2xl bg-white border border-gray-100 p-4 shadow-sm hover:border-primary/20 hover:shadow-md transition-all cursor-grab active:cursor-grabbing">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="text-[10px] font-bold uppercase tracking-wider" :style="{ color: item.concept.topic.subdomain.domain.color || '#2D7DF6' }">
                                            {{ item.concept.topic.subdomain.domain.name }}
                                        </span>
                                        <span class="text-gray-200">/</span>
                                        <span class="text-[10px] text-gray-400">{{ item.concept.topic.subdomain.name }}</span>
                                    </div>
                                    <h3 class="font-bold text-gray-900 truncate">{{ item.concept.name }}</h3>
                                    <p class="text-xs text-gray-400 mt-0.5">{{ item.concept.topic.name }}</p>
                                </div>

                                <div class="flex items-center gap-2 flex-shrink-0">
                                    <span class="rounded-full px-2 py-0.5 text-[10px] font-bold"
                                          :class="getStatus(item.status).text"
                                          :style="{ backgroundColor: getStatus(item.status).text.replace('text-', '').includes('gray') ? '#f3f4f6' : '' }">
                                        {{ getStatus(item.status).label }}
                                    </span>
                                    <Link
                                        :href="route('concepts.study', item.concept.id)"
                                        class="rounded-lg bg-primary/5 px-3 py-1.5 text-xs font-bold text-primary hover:bg-primary hover:text-white transition-all"
                                    >
                                        {{ item.status === 'completed' ? 'Rever' : item.status === 'in_progress' ? 'Continuar' : 'Iniciar' }}
                                    </Link>
                                    <button
                                        @click="removeConcept(item)"
                                        class="rounded-lg p-1.5 text-gray-200 hover:text-red-500 hover:bg-red-50 transition-colors"
                                    >
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                        </svg>
                                    </button>

                                    <!-- Drag handle -->
                                    <div class="cursor-grab text-gray-200 hover:text-gray-400 transition-colors">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9h16.5m-16.5 6.75h16.5" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Difficulty stars -->
                            <div class="mt-2 flex gap-0.5">
                                <span v-for="n in 5" :key="n" class="text-[10px]" :class="n <= (item.concept.difficulty || 1) ? 'text-amber-400' : 'text-gray-100'">★</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add concept card (at end of list) -->
                <button
                    v-if="!showAddConcept"
                    @click="showAddConcept = true"
                    class="group relative flex gap-4 pb-4 w-full text-left"
                >
                    <div class="relative z-10 flex-shrink-0">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full border-2 border-dashed border-gray-200 group-hover:border-primary/40 transition-colors">
                            <svg class="h-5 w-5 text-gray-300 group-hover:text-primary transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1 flex items-center rounded-2xl border-2 border-dashed border-gray-200 px-4 py-3 group-hover:border-primary/40 group-hover:bg-primary/5 transition-all">
                        <span class="text-sm font-bold text-gray-400 group-hover:text-primary transition-colors">Adicionar conceito à trilha</span>
                    </div>
                </button>

                <!-- Trail summary -->
                <div class="mt-4 rounded-2xl bg-gray-50 p-4 flex items-center justify-between">
                    <div class="text-xs text-gray-500">
                        <span class="font-bold text-gray-700">{{ localItems.filter(i => i.status === 'completed').length }}</span>
                        / {{ localItems.length }} conceitos concluídos
                    </div>
                    <div class="flex gap-3 text-xs">
                        <span class="text-green-600">✓ {{ localItems.filter(i => i.status === 'completed').length }} concluídos</span>
                        <span class="text-blue-600">◐ {{ localItems.filter(i => i.status === 'in_progress').length }} em progresso</span>
                        <span class="text-gray-400">○ {{ localItems.filter(i => i.status === 'not_started').length }} não iniciados</span>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
