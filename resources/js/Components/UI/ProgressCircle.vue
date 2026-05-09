<script setup>
import { computed } from 'vue'

const props = defineProps({
    progress:    { type: Number, default: 0 },   // 0.0 – 1.0
    size:        { type: Number, default: 120 },
    strokeWidth: { type: Number, default: 10 },
    color:       { type: String, default: '#2D7DF6' },
})

const r             = computed(() => props.size / 2 - props.strokeWidth / 2)
const circumference = computed(() => 2 * Math.PI * r.value)
const offset        = computed(() => circumference.value * (1 - Math.min(1, Math.max(0, props.progress))))
const pct           = computed(() => Math.round(props.progress * 100))
const fontSize      = computed(() => Math.round(props.size / 4.5))
</script>

<template>
    <div class="relative inline-flex items-center justify-center"
         :style="{ width: size + 'px', height: size + 'px' }">
        <svg :width="size" :height="size" :viewBox="`0 0 ${size} ${size}`" class="-rotate-90">
            <!-- Track -->
            <circle
                :cx="size / 2" :cy="size / 2" :r="r"
                fill="none" stroke="#E5E7EB" :stroke-width="strokeWidth"
            />
            <!-- Progress arc -->
            <circle
                :cx="size / 2" :cy="size / 2" :r="r"
                fill="none" :stroke="color" :stroke-width="strokeWidth"
                stroke-linecap="round"
                :stroke-dasharray="circumference"
                :stroke-dashoffset="offset"
                style="transition: stroke-dashoffset 0.6s ease"
            />
        </svg>
        <div class="absolute inset-0 flex items-center justify-center">
            <span class="font-bold text-gray-900" :style="{ fontSize: fontSize + 'px' }">{{ pct }}%</span>
        </div>
    </div>
</template>
