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

        <div v-if="queue.length === 0" class="rounded-xl border-2 border-dashed border-gray-100 p-8 text-center">
            <p class="text-sm text-gray-400 italic">Nada para estudar neste momento. Explore o mapa do conhecimento para adicionar novos conceitos!</p>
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
