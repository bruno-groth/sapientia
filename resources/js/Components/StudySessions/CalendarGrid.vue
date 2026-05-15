<script setup>
import { computed } from 'vue';

const props = defineProps({
    month: {
        type: String, // 'YYYY-MM'
        required: true,
    },
    sessionsByDay: {
        type: Object, // { 'YYYY-MM-DD': [session, ...] }
        default: () => ({}),
    },
});

const emit = defineEmits(['selectDay']);

const currentDate = computed(() => {
    const [year, mon] = props.month.split('-').map(Number);
    return new Date(year, mon - 1, 1);
});

const daysInMonth = computed(() => {
    const d = currentDate.value;
    return new Date(d.getFullYear(), d.getMonth() + 1, 0).getDate();
});

const firstWeekday = computed(() => {
    const day = currentDate.value.getDay();
    return day === 0 ? 6 : day - 1; // 0=Mon ... 6=Sun
});

const monthLabel = computed(() =>
    currentDate.value.toLocaleString('pt-PT', { month: 'long', year: 'numeric' })
);

const today = computed(() => new Date().toISOString().slice(0, 10));

const dateKey = (day) => {
    const [year, mon] = props.month.split('-');
    return `${year}-${mon}-${String(day).padStart(2, '0')}`;
};

const getDaySessions = (day) => {
    return props.sessionsByDay[dateKey(day)] || [];
};

const getThumbnail = (sessions) => {
    // Find first session with a book that has a cover
    const sessionWithCover = sessions.find(s => s.book?.cover_url);
    return sessionWithCover?.book?.cover_url || null;
};
</script>

<template>
    <div class="calendar-grid">
        <h4 class="mb-4 text-center text-sm font-bold uppercase tracking-widest text-primary capitalize">
            {{ monthLabel }}
        </h4>

        <div class="grid grid-cols-7 mb-2">
            <div v-for="(d, i) in ['S','T','Q','Q','S','S','D']" :key="i"
                 class="text-center text-[10px] font-black text-gray-400 py-1">
                {{ d }}
            </div>
        </div>

        <div class="grid grid-cols-7 gap-1">
            <!-- Empty cells -->
            <div v-for="i in firstWeekday" :key="'e' + i" class="aspect-square" />

            <!-- Day cells with sessions — cultural portrait style -->
            <template v-for="day in daysInMonth" :key="day">
                <!-- Cell WITH sessions -->
                <div
                    v-if="getDaySessions(day).length > 0"
                    class="group relative aspect-square rounded-lg overflow-hidden border-b-2 border-primary cursor-pointer hover:shadow-lg hover:z-10 transition-all"
                    :class="dateKey(day) === today ? 'ring-2 ring-primary ring-inset' : ''"
                    @click="emit('selectDay', { day, sessions: getDaySessions(day), date: dateKey(day) })"
                >
                    <!-- Portrait at 100% opacity -->
                    <img
                        v-if="getThumbnail(getDaySessions(day))"
                        :src="getThumbnail(getDaySessions(day))"
                        class="h-full w-full object-cover transition-transform group-hover:scale-105"
                    />
                    <!-- Fallback: amber tint -->
                    <div v-else class="h-full w-full bg-amber-50 group-hover:bg-amber-100 transition-colors" />

                    <!-- Gradient overlay for legibility -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/10 to-transparent" />

                    <!-- Day number — bottom left -->
                    <span class="absolute bottom-1 left-1.5 text-[10px] font-bold text-white/90 z-10 leading-none">{{ day }}</span>

                    <!-- Checkmark badge — top right -->
                    <div class="absolute top-1 right-1 h-4 w-4 rounded-full bg-primary/90 flex items-center justify-center z-10 shadow-sm">
                        <svg class="h-2.5 w-2.5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </div>

                    <!-- Multi-session count badge — bottom right -->
                    <div v-if="getDaySessions(day).length > 1" class="absolute bottom-1 right-1 z-10">
                        <span class="text-[9px] font-black text-white/70">×{{ getDaySessions(day).length }}</span>
                    </div>
                </div>

                <!-- Cell WITHOUT sessions -->
                <div
                    v-else
                    class="group relative aspect-square rounded-lg border border-gray-50 bg-white flex items-center justify-center transition-all"
                    :class="dateKey(day) === today ? 'ring-2 ring-primary/40 ring-inset' : ''"
                >
                    <span class="text-[11px] font-medium text-gray-200">{{ day }}</span>
                </div>
            </template>
        </div>
    </div>
</template>
