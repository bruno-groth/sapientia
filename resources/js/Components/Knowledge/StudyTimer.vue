<script setup>
import { ref, onUnmounted, computed } from 'vue';

const props = defineProps({
    initialSeconds: {
        type: Number,
        default: 0,
    },
    autoStart: {
        type: Boolean,
        default: true,
    },
});

const emit = defineEmits(['update:seconds']);

const seconds = ref(props.initialSeconds);
const isRunning = ref(true);
let interval = null;

const startTimer = () => {
    if (interval) return;
    isRunning.ref = true;
    interval = setInterval(() => {
        seconds.value++;
        emit('update:seconds', seconds.value);
    }, 1000);
};

const stopTimer = () => {
    clearInterval(interval);
    interval = null;
    isRunning.value = false;
};

const toggleTimer = () => {
    if (interval) stopTimer();
    else startTimer();
};

const resetTimer = () => {
    stopTimer();
    seconds.value = 0;
    emit('update:seconds', 0);
};

const formatTime = computed(() => {
    const hrs = Math.floor(seconds.value / 3600);
    const mins = Math.floor((seconds.value % 3600) / 60);
    const secs = seconds.value % 60;
    return [hrs, mins, secs].map(v => v < 10 ? '0' + v : v).filter((v, i) => v !== '00' || i > 0).join(':');
});

// Start on mount (only if autoStart)
if (props.autoStart) {
    interval = setInterval(() => {
        seconds.value++;
        emit('update:seconds', seconds.value);
    }, 1000);
}

onUnmounted(() => {
    stopTimer();
});
</script>

<template>
    <div class="flex flex-col items-center gap-4">
        <div class="text-6xl font-black text-gray-900 tabular-nums tracking-tight">
            {{ formatTime }}
        </div>
        
        <div class="flex items-center gap-3">
            <button
                @click="toggleTimer"
                class="flex h-12 w-12 items-center justify-center rounded-full transition-all shadow-sm"
                :class="interval ? 'bg-amber-50 text-amber-600 border border-amber-200 hover:bg-amber-100' : 'bg-primary text-white hover:bg-blue-600 shadow-md'"
            >
                <svg v-if="interval" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/>
                </svg>
                <svg v-else class="h-6 w-6 ml-1" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M8 5v14l11-7z"/>
                </svg>
            </button>
            
            <button
                @click="resetTimer"
                class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-100 text-gray-400 hover:bg-gray-200 transition-all"
                title="Resetar"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                </svg>
            </button>
        </div>
    </div>
</template>
