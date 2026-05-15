<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import Pagination from '@/Components/UI/Pagination.vue';
import { ref, computed, onUnmounted } from 'vue';

const props = defineProps({
    notes: {
        type: Object,
        required: true,
    },
    domains: {
        type: Array,
        default: () => [],
    },
});

const loading = ref(false)
const stopStart = router.on('start', () => { loading.value = true })
const stopFinish = router.on('finish', () => { loading.value = false })
onUnmounted(() => { stopStart(); stopFinish() })

const selectedDomain = ref(null);

const filteredNotes = computed(() => {
    if (!selectedDomain.value) return props.notes.data;
    return props.notes.data.filter(n => n.domain?.id === selectedDomain.value);
});

const groupedNotes = computed(() => {
    const groups = {};
    for (const note of filteredNotes.value) {
        const key = note.created_at.slice(0, 10);
        if (!groups[key]) groups[key] = [];
        groups[key].push(note);
    }
    return Object.entries(groups).sort(([a], [b]) => b.localeCompare(a));
});

const formatGroupDate = (dateKey) => {
    return new Date(dateKey + 'T12:00:00').toLocaleDateString('pt-PT', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });
};
</script>

<template>
    <Head title="As Minhas Notas" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h1 class="text-xl font-bold text-gray-900">O Meu Diário de Conhecimento</h1>
                    <p class="text-xs text-gray-500">Reflexões e notas capturadas durante o estudo</p>
                </div>
                <select
                    v-if="domains.length"
                    v-model="selectedDomain"
                    class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm font-bold text-gray-600 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-sm"
                >
                    <option :value="null">Todos os Domínios</option>
                    <option v-for="d in domains" :key="d.id" :value="d.id">{{ d.name }}</option>
                </select>
            </div>
        </template>

        <div class="p-6 pb-20 max-w-5xl mx-auto">
            <!-- Loading skeleton -->
            <div v-if="loading" class="space-y-6 animate-pulse">
                <div v-for="i in 3" :key="i" class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100 space-y-3">
                    <div class="h-3 w-20 rounded bg-gray-100" />
                    <div class="h-4 w-2/3 rounded bg-gray-100" />
                    <div class="space-y-2">
                        <div class="h-3 w-full rounded bg-gray-50" />
                        <div class="h-3 w-5/6 rounded bg-gray-50" />
                        <div class="h-3 w-3/4 rounded bg-gray-50" />
                    </div>
                </div>
            </div>

            <div v-else-if="notes.data.length === 0" class="flex flex-col items-center justify-center py-20 text-center">
                <div class="h-20 w-20 rounded-full bg-gray-50 flex items-center justify-center mb-6 text-4xl">
                    📝
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-1">Ainda não tem notas</h3>
                <p class="text-sm text-gray-400 mb-8 max-w-xs">As notas que escrever durante o Modo de Estudo aparecerão aqui automaticamente.</p>
                <Link
                    :href="route('domains.index')"
                    class="inline-flex items-center gap-2 rounded-lg bg-primary px-6 py-2.5 text-sm font-bold text-white hover:bg-blue-600 shadow-sm transition-all"
                >
                    Começar a Estudar
                </Link>
            </div>

            <div v-else-if="groupedNotes.length === 0 && !loading" class="py-16 text-center">
                <p class="text-sm text-gray-400 italic">Nenhuma nota para este domínio.</p>
            </div>

            <div v-else-if="!loading" class="space-y-10">
                <div v-for="([dateKey, notesForDay]) in groupedNotes" :key="dateKey" class="space-y-4">
                    <!-- Date separator -->
                    <div class="flex items-center gap-3">
                        <span class="text-xs font-black uppercase tracking-widest text-gray-400">{{ formatGroupDate(dateKey) }}</span>
                        <div class="flex-1 h-px bg-gray-100" />
                    </div>

                    <!-- Notes for this day -->
                    <div
                        v-for="note in notesForDay"
                        :key="note.id"
                        class="group relative flex flex-col gap-4 rounded-2xl bg-white p-6 shadow-sm border border-gray-100 hover:border-primary/20 hover:shadow-md transition-all"
                    >
                        <div class="flex items-start justify-between gap-4">
                            <div class="space-y-1 min-w-0">
                                <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-gray-400">
                                    <span v-if="note.domain" :style="{ color: note.domain.color || '#2D7DF6' }">
                                        {{ note.domain.name }}
                                    </span>
                                    <span v-if="note.domain && note.concept" class="text-gray-200">/</span>
                                    <span v-if="note.concept" class="text-gray-400">{{ note.concept.name }}</span>
                                </div>
                                <h3 class="text-base font-bold text-gray-900 group-hover:text-primary transition-colors">
                                    {{ note.title || 'Nota sem título' }}
                                </h3>
                            </div>

                            <Link :href="route('notes.show', note.id)" class="flex-shrink-0 text-xs font-bold text-primary hover:underline">
                                Ler mais →
                            </Link>
                        </div>

                        <div class="text-sm text-gray-600 leading-relaxed line-clamp-3">
                            {{ note.content }}
                        </div>

                        <div v-if="note.tags && note.tags.length" class="flex flex-wrap gap-2">
                            <span v-for="tag in note.tags" :key="tag" class="rounded-full bg-gray-100 px-2 py-0.5 text-[10px] font-bold text-gray-400">
                                #{{ tag }}
                            </span>
                        </div>
                    </div>
                </div>

                <Pagination v-if="notes.last_page > 1" :links="notes.links" />

                <!-- Add note link -->
                <Link
                    :href="route('notes.create')"
                    class="group flex items-center justify-center gap-3 rounded-2xl border-2 border-dashed border-gray-200 py-5 text-sm font-bold text-gray-400 transition-all hover:border-primary/40 hover:text-primary hover:bg-primary/5"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Nova Nota Livre
                </Link>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
