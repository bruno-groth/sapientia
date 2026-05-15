<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import FlashMessages from '@/Components/UI/FlashMessages.vue'
import CalendarGrid from '@/Components/StudySessions/CalendarGrid.vue'
import WeekBar from '@/Components/UI/WeekBar.vue'
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import { computed, ref, onMounted, onUnmounted } from 'vue'

const page = usePage()

const props = defineProps({
    month:         String,   // 'YYYY-MM' (central month)
    sessionsByDay: Object,   // { 'YYYY-MM-DD': [session, ...] }
    currentStreak: Number,
    bestStreak:    Number,
    activeDays:    { type: Array, default: () => [] },
})

// ─── Calendar navigation ──────────────────────────────────────────────────
const prevMonth = computed(() => {
    const [y, m] = props.month.split('-').map(Number)
    const d = new Date(y, m - 2, 1)
    return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}`
})

const nextMonth = computed(() => {
    const [y, m] = props.month.split('-').map(Number)
    const d = new Date(y, m, 1)
    return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}`
})

const monthsToShow = computed(() => {
    return [prevMonth.value, props.month, nextMonth.value]
})

const loading = ref(false)
const stopStart = router.on('start', () => { loading.value = true })
const stopFinish = router.on('finish', () => { loading.value = false })
onUnmounted(() => { stopStart(); stopFinish() })

function navigate(m) {
    router.get(route('study-sessions.index'), { month: m }, { preserveState: true })
}

// ─── Day Detail ──────────────────────────────────────────────────────────
const selectedDay = ref(null)
function selectDay(data) {
    selectedDay.value = data
}

// Auto-open the day panel when redirected from Study Mode with ?day=
onMounted(() => {
    const urlParams = new URLSearchParams(window.location.search)
    const dayParam = urlParams.get('day')
    if (dayParam && props.sessionsByDay[dayParam]) {
        const sessions = props.sessionsByDay[dayParam]
        const [, , day] = dayParam.split('-').map(Number)
        selectDay({ date: dayParam, day, sessions })
    }
})

function totalMinutes(sessions) {
    return sessions.reduce((s, x) => s + (x.duration_minutes ?? 0), 0)
}

const nextConcept    = computed(() => page.props.flash?.nextConcept)
const topicCompleted = computed(() => page.props.flash?.topicCompleted)
const domainCompleted = computed(() => page.props.flash?.domainCompleted)
</script>

<template>
    <Head title="Calendário de Estudos" />
    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Histórico de Estudos</h2>
                <p class="text-xs text-gray-500">Acompanhe a sua jornada de aprendizado</p>
            </div>
        </template>

        <div class="py-8 pb-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-10">
                <FlashMessages />

                <!-- 10.3 — Domain milestone banner (most prominent) -->
                <div v-if="domainCompleted" class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-primary to-amber-500 p-6 text-white shadow-lg">
                    <div class="flex items-center gap-4">
                        <span class="text-4xl">🏆</span>
                        <div>
                            <p class="text-xs font-black uppercase tracking-widest text-white/70">Domínio Completo!</p>
                            <p class="text-lg font-black">{{ domainCompleted }}</p>
                            <p class="text-sm text-white/80">Você concluiu todos os conceitos deste domínio.</p>
                        </div>
                    </div>
                </div>

                <!-- 10.2 — Topic milestone banner -->
                <div v-if="topicCompleted && !domainCompleted" class="rounded-2xl border border-primary/20 bg-primary/5 p-4">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">🎯</span>
                        <div>
                            <p class="text-xs font-black uppercase tracking-widest text-primary/60">Tópico Concluído</p>
                            <p class="font-bold text-gray-900">{{ topicCompleted }}</p>
                        </div>
                    </div>
                </div>

                <!-- 10.1 — Next concept card from active learning path -->
                <div v-if="nextConcept" class="flex items-center justify-between rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary/10 text-primary">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0-6.75-6.75M19.5 12l-6.75 6.75" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Próximo na Trilha</p>
                            <p class="font-bold text-gray-900">{{ nextConcept.name }}</p>
                            <p class="text-xs text-gray-500">{{ nextConcept.topic }} · {{ nextConcept.domain }}</p>
                        </div>
                    </div>
                    <Link
                        :href="route('concepts.study', nextConcept.id)"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-primary px-4 py-2 text-sm font-bold text-white hover:bg-amber-600 shadow-sm transition-all"
                    >
                        Iniciar
                    </Link>
                </div>

                <!-- 3-Month Navigation -->
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <button @click="navigate(prevMonth)" :disabled="loading" class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-gray-400 shadow-sm border border-gray-100 hover:text-gray-600 transition-all disabled:opacity-40">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                            </svg>
                        </button>

                        <!-- Loading skeleton -->
                        <div v-if="loading" class="flex-1 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 px-4">
                            <div v-for="i in 3" :key="i" class="space-y-3 animate-pulse" :class="{ 'hidden md:block': i === 1, 'hidden lg:block': i === 3 }">
                                <div class="h-4 w-24 rounded bg-gray-100 mx-auto" />
                                <div class="grid grid-cols-7 gap-1">
                                    <div v-for="j in 35" :key="j" class="aspect-square rounded-lg bg-gray-50" />
                                </div>
                            </div>
                        </div>

                        <div v-else class="flex-1 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 px-4">
                            <CalendarGrid
                                v-for="(m, idx) in monthsToShow"
                                :key="m"
                                :month="m"
                                :sessions-by-day="sessionsByDay"
                                :class="{
                                    'hidden md:block': idx === 0,
                                    'hidden lg:block': idx === 2,
                                }"
                                @select-day="selectDay"
                            />
                        </div>

                        <button @click="navigate(nextMonth)" :disabled="loading" class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-gray-400 shadow-sm border border-gray-100 hover:text-gray-600 transition-all disabled:opacity-40">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>
                    </div>

                    <!-- Empty state when no sessions exist at all -->
                    <div v-if="!loading && Object.keys(sessionsByDay).length === 0" class="flex flex-col items-center justify-center py-12 text-center">
                        <div class="h-16 w-16 rounded-full bg-gray-50 flex items-center justify-center mb-4 text-3xl">📅</div>
                        <p class="text-sm font-bold text-gray-500 mb-1">Nenhuma sessão este mês</p>
                        <p class="text-xs text-gray-400 mb-6">Comece a estudar um conceito para ver o seu histórico aqui.</p>
                        <Link :href="route('domains.index')" class="inline-flex items-center gap-2 rounded-xl bg-primary px-5 py-2.5 text-sm font-bold text-white hover:bg-blue-600 shadow-md transition-all">
                            Ver Mapa do Conhecimento
                        </Link>
                    </div>

                    <!-- Manual session link -->
                    <div v-if="!loading" class="pt-2 text-center">
                        <Link :href="route('study-sessions.create')" class="text-xs text-gray-400 hover:text-primary transition-colors">
                            + Registrar sessão manualmente
                        </Link>
                    </div>
                </div>

                <!-- Detail Panel -->
                <div v-if="selectedDay" class="rounded-2xl bg-white shadow-card border border-gray-100 overflow-hidden animate-in fade-in slide-in-from-bottom-4 duration-300">
                    <div class="bg-gray-50/50 px-6 py-4 flex items-center justify-between border-b border-gray-100">
                        <h3 class="font-bold text-gray-900">
                            Detalhes: {{ selectedDay.day }} de {{ new Date(selectedDay.date).toLocaleString('pt-PT', { month: 'long', year: 'numeric' }) }}
                        </h3>
                        <span class="rounded-full bg-primary/10 px-3 py-1 text-xs font-bold text-primary">
                            {{ selectedDay.sessions.length }} sessões · {{ totalMinutes(selectedDay.sessions) }} min
                        </span>
                    </div>
                    
                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div v-for="s in selectedDay.sessions" :key="s.id"
                             class="flex items-start gap-4 rounded-xl border border-gray-50 p-4 hover:border-gray-200 transition-all">
                            <!-- Book Thumbnail -->
                            <div class="h-20 w-14 flex-shrink-0 overflow-hidden rounded-lg bg-gray-100 shadow-sm">
                                <img v-if="s.book?.cover_url" :src="s.book.cover_url" class="h-full w-full object-cover" />
                                <div v-else class="flex h-full w-full items-center justify-center text-2xl opacity-20">📖</div>
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2">
                                    <h4 class="font-bold text-gray-900 truncate">{{ s.concept?.name }}</h4>
                                    <div class="flex gap-1 flex-shrink-0">
                                        <Link :href="route('study-sessions.edit', s.id)" class="p-1 text-gray-400 hover:text-primary transition-colors">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" /></svg>
                                        </Link>
                                        <button @click="confirm('Remover esta sessão?') && router.delete(route('study-sessions.destroy', s.id))" class="p-1 text-gray-400 hover:text-red-500 transition-colors">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                                        </button>
                                    </div>
                                </div>
                                <p class="text-xs text-gray-500">{{ s.concept?.topic?.subdomain?.name }}</p>
                                <div class="mt-2 flex items-center gap-2">
                                    <span class="text-xs font-bold text-primary">{{ s.duration_minutes }} min</span>
                                    <span v-if="s.book" class="rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-bold text-primary">📚 {{ s.book.title }}</span>
                                </div>
                                <p v-if="s.notes" class="mt-2 text-xs text-gray-400 line-clamp-2 italic">"{{ s.notes }}"</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Streak Info -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="md:col-span-2 rounded-2xl bg-white p-6 shadow-card border border-gray-100">
                        <h3 class="mb-6 text-xs font-black uppercase tracking-widest text-gray-400">Sequência Semanal</h3>
                        <WeekBar :active-days="activeDays" />
                    </div>
                    
                    <div class="flex flex-col gap-4">
                        <div class="flex-1 rounded-2xl bg-white p-6 shadow-card border border-gray-100 flex items-center gap-4">
                            <span class="text-4xl">🔥</span>
                            <div>
                                <p class="text-2xl font-black text-gray-900">{{ currentStreak }}</p>
                                <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Dias Seguidos</p>
                            </div>
                        </div>
                        <div class="flex-1 rounded-2xl bg-white p-6 shadow-card border border-gray-100 flex items-center gap-4">
                            <span class="text-4xl">🏆</span>
                            <div>
                                <p class="text-2xl font-black text-gray-900">{{ bestStreak }}</p>
                                <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Melhor Marca</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
