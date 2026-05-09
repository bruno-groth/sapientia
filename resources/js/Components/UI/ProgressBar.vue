<script setup>
defineProps({
    progress: { type: Number, default: 0 },    // 0.0 – 1.0
    label:    { type: String, default: null },
    color:    { type: String, default: '#2D7DF6' },
    showPct:  { type: Boolean, default: true },
    height:   { type: String, default: 'h-2' },
})
</script>

<template>
    <div class="w-full">
        <div v-if="label || showPct" class="flex items-center justify-between mb-1.5">
            <span v-if="label" class="text-sm text-gray-600 truncate mr-2">{{ label }}</span>
            <span v-if="showPct" class="text-xs font-medium text-gray-500 flex-shrink-0">
                {{ Math.round(Math.min(1, progress) * 100) }}%
            </span>
        </div>
        <div class="w-full rounded-full bg-gray-100 overflow-hidden" :class="height">
            <div
                class="h-full rounded-full transition-all duration-500"
                :style="{
                    width: Math.min(100, Math.round(progress * 100)) + '%',
                    backgroundColor: color,
                }"
            />
        </div>
    </div>
</template>
