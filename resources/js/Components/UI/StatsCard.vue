<script setup>
defineProps({
    label:    { type: String, required: true },
    value:    { type: [String, Number], required: true },
    icon:     { type: String, default: null },
    color:    { type: String, default: '#2D7DF6' },
    subtitle: { type: String, default: null },
})
</script>

<template>
    <div class="rounded-xl bg-white shadow-card p-5 flex items-center gap-4">
        <div
            v-if="icon"
            class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl text-xl"
            :style="{ backgroundColor: color + '18' }"
        >
            {{ icon }}
        </div>
        <div class="min-w-0">
            <p class="text-2xl font-bold text-gray-900 truncate">{{ value }}</p>
            <p class="text-sm text-gray-500 truncate">{{ label }}</p>
            <p v-if="subtitle" class="text-xs text-gray-400 truncate mt-0.5">{{ subtitle }}</p>
        </div>
    </div>
</template>
