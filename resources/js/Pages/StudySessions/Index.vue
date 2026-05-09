<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import FlashMessages from '@/Components/UI/FlashMessages.vue'
import { Head, Link, router } from '@inertiajs/vue3'
import { computed, ref } from 'vue'

const props = defineProps({
    month:         String,   // 'YYYY-MM'
    sessionsByDay: Object,   // { 'YYYY-MM-DD': [session, ...] }
    currentStreak: Number,
    bestStreak:    Number,
})

// ─── Calendar grid helpers ──────────────────────────────────────────────────
const currentDate = computed(() => {
    const [year, mon] = props.month.split('-').map(Number)
    return new Date(year, mon - 1, 1)
})

const daysInMonth = computed(() => {
    const d = currentDate.value
    return new Date(d.getFullYear(), d.getMonth() + 1, 0).getDate()
})

const firstWeekday = computed(() => {
    // 0=Mon … 6=Sun
    const day = currentDate.value.getDay()
    return day === 0 ? 6 : day - 1
})

const monthLabel = computed(() =>
    currentDate.value.toLocaleString('pt-PT', { month: 'long', year: 'numeric' })
)

function prevMonth() {
    const [year, mon] = props.month.split('-').map(Number)
    const d = new Date(year, mon - 2, 1)
    router.get(route('study-sessions.index'), { month: fmt(d) }, { preserveState: true })
}

function nextMonth() {
    const [year, mon] = props.month.split('-').map(Number)
    const d = new Date(year, mon, 1)
    router.get(route('study-sessions.index'), { month: fmt(d) }, { preserveState: true })
}

function fmt(d) {
    return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}`
}

function dateKey(day) {
    const [year, mon] = props.month.split('-')
    return `${year}-${mon}-${String(day).padStart(2, '0')}`
}

function totalMinutes(sessions) {
    return sessions.reduce((s, x) => s + (x.duration_minutes ?? 0), 0)
}

const today = computed(() => new Date().toISOString().slice(0, 10))

// Tooltip state
const tooltip = ref(null)
function showTooltip(day, sessions) { tooltip.value = { day, sessions } }
function hideTooltip() { tooltip.value = null }
</script>

<template>
    <Head title="Calendário de Estudos" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-800">Calendário de Estudos</h2>
                <Link
                    :href="route('study-sessions.create')"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-white hover:bg-blue-600 transition"
                >
                    + Registar sessão
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 space-y-6">
                <FlashMessages />

                <!-- Streak widget -->
                <div class="flex gap-4">
                    <div class="flex-1 rounded-xl bg-white shadow-card px-5 py-4 flex items-center gap-3">
                        <span class="text-3xl">🔥</span>
                        <div>
                            <p class="text-2xl font-bold text-gray-900">{{ currentStreak }}</p>
                            <p class="text-xs text-gray-500">Sequência atual (dias)</p>
                        </div>
                    </div>
                    <div class="flex-1 rounded-xl bg-white shadow-card px-5 py-4 flex items-center gap-3">
                        <span class="text-3xl">🏆</span>
                        <div>
                            <p class="text-2xl font-bold text-gray-900">{{ bestStreak }}</p>
                            <p class="text-xs text-gray-500">Melhor sequência (dias)</p>
                        </div>
                    </div>
                </div>

                <!-- Calendar -->
                <div class="rounded-xl bg-white shadow-card p-6">
                    <!-- Navigation -->
                    <div class="flex items-center justify-between mb-5">
                        <button @click="prevMonth" class="p-1.5 rounded-md hover:bg-gray-100 transition text-gray-500">←</button>
                        <h3 class="text-base font-semibold text-gray-800 capitalize">{{ monthLabel }}</h3>
                        <button @click="nextMonth" class="p-1.5 rounded-md hover:bg-gray-100 transition text-gray-500">→</button>
                    </div>

                    <!-- Weekday headers -->
                    <div class="grid grid-cols-7 mb-2">
                        <div v-for="d in ['Seg','Ter','Qua','Qui','Sex','Sáb','Dom']" :key="d"
                             class="text-center text-xs font-medium text-gray-400 py-1">
                            {{ d }}
                        </div>
                    </div>

                    <!-- Days grid -->
                    <div class="grid grid-cols-7 gap-1">
                        <!-- Empty cells for offset -->
                        <div v-for="i in firstWeekday" :key="'e' + i" />

                        <!-- Day cells -->
                        <div
                            v-for="day in daysInMonth"
                            :key="day"
                            class="relative aspect-square flex flex-col items-center justify-center rounded-lg text-sm cursor-pointer select-none transition"
                            :class="{
                                'bg-primary text-white font-bold': (sessionsByDay[dateKey(day)] ?? []).length > 0,
                                'ring-2 ring-primary ring-offset-1': dateKey(day) === today,
                                'text-gray-700 hover:bg-gray-50': (sessionsByDay[dateKey(day)] ?? []).length === 0,
                            }"
                            @mouseenter="showTooltip(day, sessionsByDay[dateKey(day)] ?? [])"
                            @mouseleave="hideTooltip"
                        >
                            <span>{{ day }}</span>
                            <span
                                v-if="(sessionsByDay[dateKey(day)] ?? []).length > 0"
                                class="absolute bottom-1 text-[9px] opacity-80"
                            >
                                {{ totalMinutes(sessionsByDay[dateKey(day)]) }}min
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Tooltip -->
                <Transition name="fade">
                    <div v-if="tooltip && tooltip.sessions.length > 0"
                         class="rounded-xl bg-white shadow-lg border border-gray-100 p-4 space-y-2">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                            {{ tooltip.day }}/{{ month.slice(5) }}/{{ month.slice(0,4) }} —
                            {{ tooltip.sessions.length }} sessão(ões) · {{ totalMinutes(tooltip.sessions) }} min
                        </p>
                        <div v-for="s in tooltip.sessions" :key="s.id"
                             class="flex items-start justify-between gap-3 border-t pt-2">
                            <div>
                                <p class="text-sm font-medium text-gray-800">{{ s.concept?.name }}</p>
                                <p class="text-xs text-gray-500">{{ s.concept?.topic?.subdomain?.name }}</p>
                                <p v-if="s.book" class="text-xs text-primary mt-0.5">📖 {{ s.book.title }}</p>
                            </div>
                            <div class="flex gap-2 flex-shrink-0">
                                <Link :href="route('study-sessions.edit', s.id)"
                                      class="text-xs text-primary hover:underline">Editar</Link>
                                <button @click="router.delete(route('study-sessions.destroy', s.id))"
                                        class="text-xs text-red-500 hover:underline">Remover</button>
                            </div>
                        </div>
                    </div>
                </Transition>

                <!-- CTA for empty days -->
                <div v-if="Object.keys(sessionsByDay).length === 0"
                     class="text-center py-8 text-gray-400 text-sm">
                    Nenhuma sessão registada neste mês.
                    <Link :href="route('study-sessions.create')" class="text-primary hover:underline ml-1">Registar agora</Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: opacity .15s; }
.fade-enter-from, .fade-leave-to      { opacity: 0; }
</style>
