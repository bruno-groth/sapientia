<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import ProgressCircle from '@/Components/UI/ProgressCircle.vue'
import ProgressBar from '@/Components/UI/ProgressBar.vue'
import { Head, Link } from '@inertiajs/vue3'
import { ref } from 'vue'

defineProps({
    domains:         { type: Array, default: () => [] },
    overallProgress: { type: Number, default: 0 },
})

const expanded = ref({})

function toggle(id) {
    expanded.value[id] = !expanded.value[id]
}

function statusClass(status) {
    return {
        completed:   'bg-green-100 text-green-700',
        in_progress: 'bg-amber-100 text-amber-700',
        not_started: 'bg-gray-100 text-gray-500',
    }[status] ?? 'bg-gray-100 text-gray-500'
}

function statusLabel(status) {
    return {
        completed:   'Concluído',
        in_progress: 'Em progresso',
        not_started: 'Não iniciado',
    }[status] ?? 'Não iniciado'
}

function difficultyStars(n) {
    return '★'.repeat(n ?? 1) + '☆'.repeat(5 - (n ?? 1))
}
</script>

<template>
    <Head title="Progresso" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-800">Progresso</h2>
                <Link :href="route('domains.index')" class="text-sm text-primary hover:underline">
                    Mapa do Conhecimento →
                </Link>
            </div>
        </template>

        <div class="space-y-6">
            <!-- Overall summary card -->
            <div class="rounded-xl bg-white shadow-card p-6 flex items-center gap-8">
                <ProgressCircle :progress="overallProgress" :size="110" />
                <div>
                    <p class="text-3xl font-bold text-gray-900">{{ Math.round(overallProgress * 100) }}%</p>
                    <p class="text-sm text-gray-500 mt-0.5">Progresso geral do conhecimento</p>
                    <p class="text-xs text-gray-400 mt-2">
                        {{ domains.length }} domínio(s) ·
                        {{ domains.reduce((s, d) => s + d.concept_count, 0) }} conceito(s) ·
                        {{ domains.reduce((s, d) => s + d.completed, 0) }} concluídos
                    </p>
                </div>
            </div>

            <!-- Empty state -->
            <div v-if="domains.length === 0" class="text-center py-16 text-gray-400">
                <p class="text-4xl mb-3">🗺️</p>
                <p class="text-sm">Nenhum domínio activo.</p>
                <Link :href="route('domains.index')" class="text-primary hover:underline text-sm mt-2 inline-block">
                    Criar primeiro domínio
                </Link>
            </div>

            <!-- Domain cards -->
            <div v-else class="space-y-3">
                <div v-for="domain in domains" :key="domain.id"
                     class="rounded-xl bg-white shadow-card overflow-hidden">

                    <!-- Domain header (clickable to expand) -->
                    <button
                        type="button"
                        class="w-full px-5 py-4 flex items-center gap-4 hover:bg-gray-50 transition text-left"
                        @click="toggle(domain.id)"
                    >
                        <!-- Icon -->
                        <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl text-xl"
                             :style="{ backgroundColor: (domain.color || '#2D7DF6') + '20' }">
                            {{ domain.icon || '📚' }}
                        </div>

                        <!-- Info -->
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-800">{{ domain.name }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">
                                {{ domain.completed }} concluídos ·
                                {{ domain.in_progress }} em progresso ·
                                {{ domain.concept_count - domain.completed - domain.in_progress }} não iniciados
                            </p>
                        </div>

                        <!-- Progress bar + chevron -->
                        <div class="flex items-center gap-4 flex-shrink-0">
                            <div class="w-28 hidden sm:block">
                                <ProgressBar
                                    :progress="domain.progress"
                                    :color="domain.color || '#2D7DF6'"
                                    :show-pct="true"
                                />
                            </div>
                            <span class="text-sm font-semibold sm:hidden" :style="{ color: domain.color || '#2D7DF6' }">
                                {{ Math.round(domain.progress * 100) }}%
                            </span>
                            <svg class="h-4 w-4 text-gray-400 transition-transform duration-200 flex-shrink-0"
                                 :class="{ 'rotate-180': expanded[domain.id] }"
                                 fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </div>
                    </button>

                    <!-- Subdomain breakdown (expandable) -->
                    <Transition
                        enter-active-class="transition-all duration-200 ease-out"
                        leave-active-class="transition-all duration-150 ease-in"
                        enter-from-class="opacity-0"
                        leave-to-class="opacity-0"
                    >
                        <div v-if="expanded[domain.id]" class="border-t border-gray-100">
                            <div v-if="!domain.subdomains || domain.subdomains.length === 0"
                                 class="px-5 py-4 text-xs text-gray-400 italic">
                                Nenhum subdomínio criado.
                            </div>

                            <div v-for="sub in domain.subdomains" :key="sub.id"
                                 class="px-5 py-4 border-b border-gray-50 last:border-b-0">
                                <!-- Subdomain row -->
                                <div class="flex items-center justify-between mb-3">
                                    <p class="text-sm font-semibold text-gray-700">{{ sub.name }}</p>
                                    <span class="text-xs text-gray-400">
                                        {{ sub.completed }}/{{ sub.concept_count }}
                                    </span>
                                </div>
                                <ProgressBar
                                    :progress="sub.progress"
                                    :color="domain.color || '#2D7DF6'"
                                    :show-pct="false"
                                    height="h-1.5"
                                />

                                <!-- Topics -->
                                <div class="mt-4 space-y-3 pl-2">
                                    <div v-for="topic in sub.topics" :key="topic.id">
                                        <div class="flex items-center gap-2 mb-2">
                                            <p class="text-xs font-medium text-gray-500">{{ topic.name }}</p>
                                            <span class="text-xs text-gray-300">
                                                {{ topic.completed }}/{{ topic.concept_count }}
                                            </span>
                                        </div>

                                        <!-- Concept pills -->
                                        <div class="flex flex-wrap gap-1.5">
                                            <span
                                                v-for="c in topic.concepts"
                                                :key="c.id"
                                                class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium cursor-default"
                                                :class="statusClass(c.status)"
                                                :title="`${statusLabel(c.status)} · dificuldade: ${difficultyStars(c.difficulty)} · domínio: ${Math.round(c.mastery_score * 100)}%`"
                                            >
                                                {{ c.name }}
                                                <span class="ml-1 opacity-60 text-[10px]">
                                                    {{ Math.round(c.mastery_score * 100) }}%
                                                </span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </Transition>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
