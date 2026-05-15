<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    concept: {
        type: Object,
        required: true,
    },
    showTopic: {
        type: Boolean,
        default: false,
    },
    showDomain: {
        type: Boolean,
        default: false,
    },
});

defineEmits(['toggleSkip', 'delete', 'startStudy']);
</script>

<template>
    <div
        class="flex items-center justify-between rounded-xl bg-white p-4 shadow-sm border border-gray-100 hover:border-primary/20 transition-all group"
        :class="{ 'opacity-60': concept.is_skipped }"
    >
        <div class="flex items-center gap-4 min-w-0">
            <!-- Status icon -->
            <div 
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border-2"
                :class="[
                    concept.status === 'completed' ? 'border-green-500 bg-green-50 text-green-500' : 
                    concept.status === 'in_progress' ? 'border-primary bg-blue-50 text-primary animate-pulse' : 
                    'border-gray-200 text-gray-300'
                ]"
            >
                <svg v-if="concept.status === 'completed'" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
                <span v-else-if="concept.status === 'in_progress'" class="h-2.5 w-2.5 rounded-full bg-primary" />
                <span v-else class="h-2.5 w-2.5 rounded-full bg-gray-200" />
            </div>

            <div class="min-w-0">
                <div class="flex items-center gap-2">
                    <h4 :class="['font-semibold text-gray-900 truncate', concept.is_skipped ? 'line-through text-gray-400' : '']">
                        {{ concept.name }}
                    </h4>
                    <div class="flex gap-0.5">
                        <span v-for="n in 5" :key="n" :class="['text-[10px]', n <= concept.difficulty ? 'text-amber-400' : 'text-gray-200']">★</span>
                    </div>
                </div>
                
                <div class="flex items-center gap-2 mt-0.5 text-xs text-gray-500">
                    <span v-if="showDomain" class="flex items-center gap-1">
                        <span class="w-2 h-2 rounded-full" :style="{ backgroundColor: concept.topic?.subdomain?.domain?.color || '#2D7DF6' }" />
                        {{ concept.topic?.subdomain?.domain?.name }}
                    </span>
                    <span v-if="showDomain && showTopic" class="text-gray-300">/</span>
                    <span v-if="showTopic">{{ concept.topic?.name }}</span>
                    <span v-if="concept.last_studied_at" class="text-gray-400">· estudado {{ concept.last_studied_at_human }}</span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2 ml-4">
            <button
                v-if="concept.status !== 'completed' && !concept.is_skipped"
                @click="$emit('startStudy', concept)"
                class="inline-flex items-center gap-1.5 rounded-lg bg-primary px-3 py-1.5 text-xs font-bold text-white hover:bg-blue-600 shadow-sm transition-all"
            >
                {{ concept.status === 'in_progress' ? 'Continuar' : 'Iniciar' }}
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>
            </button>
            
            <button
                v-else-if="concept.status === 'completed'"
                @click="$emit('startStudy', concept)"
                class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-bold text-gray-600 hover:bg-gray-50 transition-all"
            >
                Rever
            </button>

            <!-- Actions menu (visible on hover) -->
            <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                <button
                    @click="$emit('toggleSkip', concept)"
                    class="p-1.5 rounded-lg text-gray-400 hover:bg-amber-50 hover:text-amber-500 transition-colors"
                    title="Pular/reativar"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8.689c0-.864.933-1.406 1.683-.977l7.108 4.061a1.125 1.125 0 0 1 0 1.954l-7.108 4.061A1.125 1.125 0 0 1 3 16.811V8.69ZM12.75 8.689c0-.864.933-1.406 1.683-.977l7.108 4.061a1.125 1.125 0 0 1 0 1.954l-7.108 4.061a1.125 1.125 0 0 1-1.683-.977V8.69Z" />
                    </svg>
                </button>
                <button
                    @click="$emit('delete', concept)"
                    class="p-1.5 rounded-lg text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors"
                    title="Remover"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</template>
