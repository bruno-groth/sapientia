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
        <h4 class="mb-4 text-center text-sm font-bold uppercase tracking-widest text-gray-400 capitalize">
            {{ monthLabel }}
        </h4>

        <div class="grid grid-cols-7 mb-2">
            <div v-for="d in ['S','T','Q','Q','S','S','D']" :key="d"
                 class="text-center text-[10px] font-black text-gray-300 py-1">
                {{ d }}
            </div>
        </div>

        <div class="grid grid-cols-7 gap-1">
            <!-- Empty cells -->
            <div v-for="i in firstWeekday" :key="'e' + i" class="aspect-square" />

            <!-- Day cells -->
            <div
                v-for="day in daysInMonth"
                :key="day"
                class="group relative aspect-square flex items-center justify-center rounded-lg border border-gray-50 bg-white transition-all overflow-hidden"
                :class="[
                    getDaySessions(day).length > 0 ? 'cursor-pointer hover:shadow-md hover:z-10' : 'text-gray-300',
                    dateKey(day) === today ? 'ring-2 ring-primary/40 ring-inset' : ''
                ]"
                @click="getDaySessions(day).length > 0 && emit('selectDay', { day, sessions: getDaySessions(day), date: dateKey(day) })"
            >
                <!-- Thumbnail background -->
                <div v-if="getDaySessions(day).length > 0" class="absolute inset-0 z-0">
                    <img
                        v-if="getThumbnail(getDaySessions(day))"
                        :src="getThumbnail(getDaySessions(day))"
                        class="h-full w-full object-cover opacity-40 group-hover:opacity-60 transition-opacity"
                    />
                    <div v-else class="h-full w-full bg-amber-50 group-hover:bg-amber-100 transition-colors" />
                </div>

                <!-- Day number -->
                <span 
                    class="relative z-10 text-[11px] font-bold"
                    :class="[
                        getDaySessions(day).length > 0 ? 'text-gray-900 group-hover:scale-125 transition-transform' : 'text-gray-200'
                    ]"
                >
                    {{ day }}
                </span>

                <!-- Indicator dots -->
                <div v-if="getDaySessions(day).length > 1" class="absolute bottom-1 right-1 z-10 flex gap-0.5">
                    <div v-for="n in Math.min(getDaySessions(day).length, 3)" :key="n" class="h-1 w-1 rounded-full bg-primary" />
                </div>
            </div>
        </div>
    </div>
</template>
