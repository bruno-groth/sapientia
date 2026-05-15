<script setup>
import { computed } from 'vue';

const props = defineProps({
    activeDays: {
        type: Array, // Array of dates 'YYYY-MM-DD'
        default: () => [],
    },
});

const weekDays = ['D', 'S', 'T', 'Q', 'Q', 'S', 'S'];

const days = computed(() => {
    const today = new Date();
    const currentDay = today.getDay(); // 0 (Sun) to 6 (Sat)
    
    // Get the start of the current week (Sunday)
    const startOfWeek = new Date(today);
    startOfWeek.setDate(today.getDate() - currentDay);
    startOfWeek.setHours(0, 0, 0, 0);

    return weekDays.map((label, index) => {
        const date = new Date(startOfWeek);
        date.setDate(startOfWeek.getDate() + index);
        const dateStr = date.toISOString().slice(0, 10);
        
        return {
            label,
            dateStr,
            isActive: props.activeDays.includes(dateStr),
            isToday: dateStr === today.toISOString().slice(0, 10),
            isFuture: date > today
        };
    });
});
</script>

<template>
    <div class="flex items-center justify-between gap-1">
        <div
            v-for="day in days"
            :key="day.dateStr"
            class="flex flex-col items-center gap-1.5"
        >
            <span class="text-[10px] font-bold text-gray-400">{{ day.label }}</span>
            <div
                class="h-7 w-7 rounded-full flex items-center justify-center text-xs font-bold transition-all"
                :class="[
                    day.isActive 
                        ? 'bg-amber-400 text-white shadow-sm' 
                        : (day.isFuture ? 'bg-gray-50 text-gray-200' : 'bg-gray-100 text-gray-300'),
                    day.isToday && !day.isActive ? 'ring-2 ring-amber-200 ring-offset-1' : ''
                ]"
            >
                <svg v-if="day.isActive" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C7.03 2 3 6.03 3 11c0 4.97 4.03 9 9 9s9-4.03 9-9c0-4.97-4.03-9-9-9zm-1 14h-2v-2h2v2zm0-4h-2V7h2v5z"/>
                </svg>
                <span v-else>{{ day.label }}</span>
            </div>
        </div>
    </div>
</template>
