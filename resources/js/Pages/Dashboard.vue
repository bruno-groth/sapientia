<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import ProgressCircle from '@/Components/UI/ProgressCircle.vue'
import ProgressBar from '@/Components/UI/ProgressBar.vue'
import StatsCard from '@/Components/UI/StatsCard.vue'
import WeekBar from '@/Components/UI/WeekBar.vue'
import StudyQueue from '@/Components/Knowledge/StudyQueue.vue'
import { Head, Link, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

const page   = usePage()
const user   = computed(() => page.props.auth?.user)
const tenant = computed(() => page.props.tenant)

const props = defineProps({
    hasActivePath:     { type: Boolean, default: false },
    studyQueue:        { type: Array, default: () => [] },
    domainProgress:    { type: Array, default: () => [] },
    overallProgress:   { type: Number, default: 0 },
    currentStreak:     { type: Number, default: 0 },
    bestStreak:        { type: Number, default: 0 },
    activeDays:        { type: Array, default: () => [] },
    studyTimeHours:    { type: Number, default: 0 },
    completedConcepts: { type: Number, default: 0 },
    recentSessions:    { type: Array, default: () => [] },
})

const greeting = computed(() => {
    const hour = new Date().getHours()
    if (hour < 12) return 'Bom dia'
    if (hour < 18) return 'Boa tarde'
    return 'Boa noite'
})
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">{{ greeting }}, {{ user?.name }}</h2>
                    <p class="text-xs text-gray-500">{{ tenant?.name }}</p>
                </div>
                <div class="flex items-center gap-2 rounded-full bg-amber-50 px-3 py-1 text-amber-600 border border-amber-100 shadow-sm">
                    <span class="text-lg">🔥</span>
                    <span class="text-sm font-bold">{{ currentStreak }} dias de sequência</span>
                </div>
            </div>
        </template>

        <div class="space-y-8 pb-10">
            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Left Column: Study Queue & Recent -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Study Queue -->
                    <StudyQueue :queue="studyQueue" :has-active-path="hasActivePath" />

                    <!-- Recent sessions -->
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-bold uppercase tracking-wider text-gray-400">Últimas Sessões</h3>
                            <Link :href="route('study-sessions.index')" class="text-xs font-bold text-primary hover:underline">
                                Ver Histórico →
                            </Link>
                        </div>

                        <div v-if="recentSessions.length === 0" class="rounded-xl border border-gray-100 bg-white p-8 text-center">
                            <p class="text-sm text-gray-400 italic">Nenhuma sessão registrada recentemente.</p>
                        </div>

                        <div v-else class="grid grid-cols-1 gap-3">
                            <div v-for="s in recentSessions" :key="s.id" 
                                 class="flex items-center gap-4 rounded-xl bg-white p-3 shadow-sm border border-gray-50 hover:border-gray-200 transition-all">
                                <!-- Book Thumbnail -->
                                <div class="h-14 w-10 flex-shrink-0 overflow-hidden rounded-md bg-gray-100 shadow-sm">
                                    <img v-if="s.book?.cover_url" :src="s.book.cover_url" class="h-full w-full object-cover" />
                                    <div v-else class="flex h-full w-full items-center justify-center text-lg opacity-20">📖</div>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2">
                                        <h4 class="truncate text-sm font-bold text-gray-900">{{ s.concept?.name }}</h4>
                                        <span class="text-[10px] text-gray-300">·</span>
                                        <span class="text-xs text-gray-500">{{ s.date }}</span>
                                    </div>
                                    <div class="flex items-center gap-2 text-xs">
                                        <span class="font-medium" :style="{ color: s.concept?.topic?.subdomain?.domain?.color || '#2D7DF6' }">
                                            {{ s.concept?.topic?.subdomain?.domain?.name }}
                                        </span>
                                        <span class="text-gray-300">·</span>
                                        <span class="text-gray-500">{{ s.duration_minutes }} min</span>
                                    </div>
                                </div>

                                <div v-if="s.book" class="hidden sm:block">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-bold text-primary border border-blue-100">
                                        📚 {{ s.book.title }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Stats & Progress -->
                <div class="space-y-8">
                    <!-- Progress Card -->
                    <div class="rounded-2xl bg-white p-6 shadow-card border border-gray-100 text-center">
                        <div class="mb-4 flex flex-col items-center">
                            <ProgressCircle :progress="overallProgress" :size="160" :stroke-width="12" />
                            <h3 class="mt-4 text-2xl font-black text-gray-900">{{ Math.round(overallProgress * 100) }}%</h3>
                            <p class="text-xs font-bold uppercase tracking-widest text-gray-400">Progresso Geral</p>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4 pt-4 border-t border-gray-50">
                            <div>
                                <p class="text-lg font-bold text-gray-900">{{ completedConcepts }}</p>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Concluídos</p>
                            </div>
                            <div>
                                <p class="text-lg font-bold text-gray-900">{{ studyTimeHours }}h</p>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Estudadas</p>
                            </div>
                        </div>
                    </div>

                    <!-- Streak Week -->
                    <div class="rounded-2xl bg-white p-6 shadow-card border border-gray-100">
                        <h3 class="mb-4 text-xs font-black uppercase tracking-widest text-gray-400">Esta Semana</h3>
                        <WeekBar :active-days="activeDays" />
                    </div>

                    <!-- Domain list -->
                    <div class="space-y-4">
                        <div class="flex items-center justify-between px-1">
                            <h3 class="text-xs font-black uppercase tracking-widest text-gray-400">Por Domínio</h3>
                            <Link :href="route('progress.index')" class="text-[10px] font-black uppercase tracking-widest text-primary hover:underline">
                                Detalhes
                            </Link>
                        </div>

                        <div class="space-y-3">
                            <div v-for="d in domainProgress" :key="d.id" class="rounded-xl bg-white p-3 shadow-sm border border-gray-50">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs font-bold text-gray-700">{{ d.name }}</span>
                                    <span class="text-[10px] font-bold text-gray-400">{{ Math.round(d.progress * 100) }}%</span>
                                </div>
                                <ProgressBar
                                    :progress="d.progress"
                                    :color="d.color || '#2D7DF6'"
                                    height="h-1"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Quick actions -->
                    <div class="grid grid-cols-2 gap-3">
                        <Link
                            :href="route('study-sessions.create')"
                            class="flex flex-col items-center justify-center gap-2 rounded-xl bg-primary p-4 text-center text-white hover:bg-blue-600 transition shadow-sm"
                        >
                            <span class="text-xl">✍️</span>
                            <span class="text-[10px] font-bold uppercase tracking-wider">Registar</span>
                        </Link>
                        <Link
                            :href="route('domains.index')"
                            class="flex flex-col items-center justify-center gap-2 rounded-xl bg-white p-4 text-center text-gray-700 hover:bg-gray-50 border border-gray-100 transition shadow-sm"
                        >
                            <span class="text-xl">🧠</span>
                            <span class="text-[10px] font-bold uppercase tracking-wider">Explorar</span>
                        </Link>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>

