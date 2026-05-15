<script setup>
import ConceptRow from '@/Components/Knowledge/ConceptRow.vue';
import { router } from '@inertiajs/vue3';

defineProps({
    queue: {
        type: Array,
        required: true,
    },
    title: {
        type: String,
        default: 'Estudar Hoje',
    },
    hasActivePath: {
        type: Boolean,
        default: false,
    },
});

const startStudy = (concept) => {
    // Navigate to Study Mode (to be implemented)
    router.get(route('concepts.study', concept.id));
};

const toggleSkip = (concept) => {
    router.put(route('concepts.update', concept.id), { is_skipped: !concept.is_skipped }, { preserveScroll: true });
};

const deleteConcept = (concept) => {
    if (confirm('Remover este conceito?')) {
        router.delete(route('concepts.destroy', concept.id), { preserveScroll: true });
    }
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-bold uppercase tracking-wider text-gray-400">{{ title }}</h3>
            <span v-if="queue.length > 0" class="rounded-full bg-primary/10 px-2 py-0.5 text-[10px] font-bold text-primary">
                {{ queue.length }} pendentes
            </span>
        </div>

        <!-- Empty state: no active path → CTA to create one -->
        <div v-if="queue.length === 0 && !hasActivePath" class="rounded-xl border-2 border-dashed border-primary/20 bg-primary/5 p-6 text-center space-y-3">
            <p class="text-sm font-bold text-gray-700">Sem trilha de estudo ativa</p>
            <p class="text-xs text-gray-500">Crie uma trilha para ter um plano de estudo ordenado, ou escolha um conceito diretamente no mapa.</p>
            <div class="flex flex-col sm:flex-row gap-2 justify-center pt-1">
                <a :href="route('learning-paths.index')" class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-primary px-4 py-2 text-sm font-bold text-white hover:bg-amber-600 shadow-sm transition-all">
                    + Criar Trilha
                </a>
                <a :href="route('domains.index')" class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-white border border-gray-200 px-4 py-2 text-sm font-bold text-gray-600 hover:bg-gray-50 shadow-sm transition-all">
                    Ver Domínios
                </a>
            </div>
        </div>

        <!-- Empty state: has active path but all done -->
        <div v-else-if="queue.length === 0" class="rounded-xl border-2 border-dashed border-gray-100 p-8 text-center">
            <p class="text-sm font-bold text-gray-500 mb-1">Trilha em dia!</p>
            <p class="text-xs text-gray-400">Todos os conceitos da sua trilha estão concluídos. Explore novos domínios ou crie uma nova trilha.</p>
        </div>

        <div v-else class="grid grid-cols-1 gap-3">
            <ConceptRow
                v-for="concept in queue"
                :key="concept.id"
                :concept="concept"
                show-topic
                show-domain
                @start-study="startStudy"
                @toggle-skip="toggleSkip"
                @delete="deleteConcept"
            />
        </div>
    </div>
</template>
