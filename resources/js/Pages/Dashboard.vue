<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import ProgressCircle from '@/Components/UI/ProgressCircle.vue'
import ProgressBar from '@/Components/UI/ProgressBar.vue'
import StatsCard from '@/Components/UI/StatsCard.vue'
import { Head, Link, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

const page   = usePage()
const user   = computed(() => page.props.auth?.user)
const tenant = computed(() => page.props.tenant)

const props = defineProps({
    domainProgress:    { type: Array, default: () => [] },
    overallProgress:   { type: Number, default: 0 },
    currentStreak:     { type: Number, default: 0 },
    bestStreak:        { type: Number, default: 0 },
    studyTimeHours:    { type: Number, default: 0 },
    completedConcepts: { type: Number, default: 0 },
    recentSessions:    { type: Array, default: () => [] },
})
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold text-gray-800">Dashboard</h2>
        </template>

        <div class="space-y-6">
            <!-- Welcome banner -->
            <div class="rounded-xl bg-gradient-to-r from-primary to-blue-600 p-6 text-white shadow-sm">
                <h2 class="text-2xl font-bold">Olá, {{ user?.name }} 👋</h2>
                <p class="mt-1 text-blue-100 text-sm">{{ tenant?.name }} · plano {{ tenant?.plan }}</p>
            </div>

            <!-- Stats row -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <StatsCard
                    label="Progresso geral"
                    :value="Math.round(overallProgress * 100) + '%'"
                    icon="📈"
                    color="#2D7DF6"
                />
                <StatsCard
                    label="Sequência atual"
                    :value="currentStreak + ' dias'"
                    icon="🔥"
                    color="#F59E0B"
                    :subtitle="bestStreak > 0 ? 'Melhor: ' + bestStreak + ' dias' : null"
                />
                <StatsCard
                    label="Conceitos concluídos"
                    :value="completedConcepts"
                    icon="✅"
                    color="#10B981"
                />
                <StatsCard
                    label="Horas de estudo"
                    :value="studyTimeHours"
                    icon="⏱"
                    color="#8B5CF6"
                />
            </div>

            <!-- Progress circle + Domain bars -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Overall circle -->
                <div class="rounded-xl bg-white shadow-card p-6 flex flex-col items-center justify-center gap-3">
                    <ProgressCircle :progress="overallProgress" :size="140" />
                    <p class="text-sm font-medium text-gray-600">Progresso Geral</p>
                    <p class="text-xs text-gray-400">{{ domainProgress.length }} domínio(s)</p>
                </div>

                <!-- Domain progress bars -->
                <div class="lg:col-span-2 rounded-xl bg-white shadow-card p-6">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="text-sm font-semibold text-gray-700">Progresso por Domínio</h3>
                        <Link :href="route('progress.index')" class="text-xs text-primary hover:underline">
                            Ver detalhes →
                        </Link>
                    </div>

                    <div v-if="domainProgress.length === 0" class="py-6 text-center text-sm text-gray-400">
                        Nenhum domínio criado ainda.
                        <Link :href="route('domains.index')" class="text-primary hover:underline ml-1">Criar domínio</Link>
                    </div>

                    <div v-else class="space-y-4">
                        <div v-for="d in domainProgress" :key="d.id">
                            <ProgressBar
                                :progress="d.progress"
                                :label="d.name"
                                :color="d.color || '#2D7DF6'"
                            />
                            <p class="text-xs text-gray-400 mt-0.5 pl-0.5">
                                {{ d.completed }}/{{ d.concept_count }} conceitos
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent sessions -->
            <div class="rounded-xl bg-white shadow-card p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-gray-700">Sessões Recentes</h3>
                    <Link :href="route('study-sessions.index')" class="text-xs text-primary hover:underline">
                        Calendário →
                    </Link>
                </div>

                <div v-if="recentSessions.length === 0" class="py-6 text-center text-sm text-gray-400">
                    Nenhuma sessão registada ainda.
                    <Link :href="route('study-sessions.create')" class="text-primary hover:underline ml-1">Registar agora</Link>
                </div>

                <div v-else class="divide-y divide-gray-50">
                    <div v-for="s in recentSessions" :key="s.id" class="py-3 flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-800 truncate">{{ s.concept?.name }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ s.date }} · {{ s.duration_minutes }} min</p>
                        </div>
                        <span v-if="s.book"
                              class="flex-shrink-0 text-xs text-primary bg-blue-50 rounded-full px-2.5 py-0.5 truncate max-w-[140px]">
                            📖 {{ s.book.title }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Quick actions -->
            <div class="rounded-xl bg-white shadow-card p-6">
                <h3 class="mb-4 text-sm font-semibold text-gray-700">Ações rápidas</h3>
                <div class="flex flex-wrap gap-3">
                    <Link
                        :href="route('study-sessions.create')"
                        class="rounded-lg bg-primary px-4 py-2 text-sm font-medium text-white hover:bg-blue-600 transition"
                    >
                        + Registar Sessão
                    </Link>
                    <Link
                        :href="route('domains.index')"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
                    >
                        Conhecimento
                    </Link>
                    <Link
                        :href="route('books.index')"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
                    >
                        Biblioteca
                    </Link>
                    <Link
                        :href="route('progress.index')"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
                    >
                        Ver Progresso
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

