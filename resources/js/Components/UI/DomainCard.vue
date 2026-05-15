<script setup>
import { Link } from '@inertiajs/vue3';
import ProgressBar from '@/Components/UI/ProgressBar.vue';

defineProps({
    domain: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Link
        :href="route('learning-paths.index')"
        class="group relative flex flex-col gap-4 rounded-2xl bg-white p-5 shadow-sm hover:shadow-md transition-all border border-gray-100 hover:border-gray-200 overflow-hidden"
    >
        <!-- Subtle color wash in background -->
        <div
            class="pointer-events-none absolute inset-0 opacity-[0.035] rounded-2xl"
            :style="{ background: `radial-gradient(ellipse at top right, ${domain.color || '#2D7DF6'} 0%, transparent 70%)` }"
        />

        <!-- Left color accent line -->
        <div
            class="absolute left-0 top-4 bottom-4 w-0.5 rounded-full opacity-60"
            :style="{ backgroundColor: domain.color || '#2D7DF6' }"
        />

        <div class="flex items-start justify-between pl-2">
            <div class="flex items-center gap-3">
                <span v-if="domain.icon" class="text-2xl">{{ domain.icon }}</span>
                <div
                    v-else
                    class="flex h-9 w-9 items-center justify-center rounded-xl text-white text-sm font-bold"
                    :style="{ backgroundColor: domain.color || '#2D7DF6' }"
                >
                    {{ domain.name.charAt(0) }}
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 group-hover:text-gray-900 transition-colors text-sm">
                        {{ domain.name }}
                    </h3>
                    <p class="text-[11px] text-gray-400 mt-0.5">
                        {{ domain.completed }}/{{ domain.concept_count }} conceitos
                    </p>
                </div>
            </div>
        </div>

        <div class="pl-2">
            <ProgressBar
                :progress="domain.progress"
                :color="domain.color || '#2D7DF6'"
                height="h-1"
                class="mb-1"
            />
            <div class="flex justify-between items-center text-[10px] font-medium uppercase tracking-wider text-gray-300">
                <span>Progresso</span>
                <span :style="{ color: domain.color || '#2D7DF6' }">{{ Math.round(domain.progress * 100) }}%</span>
            </div>
        </div>

        <div class="pl-2 mt-auto flex items-center justify-between text-xs pt-2 border-t border-gray-50">
            <div class="flex gap-0.5">
                <span v-for="n in 5" :key="n" :class="n <= domain.priority ? 'text-amber-400' : 'text-gray-100'">★</span>
            </div>
            <span v-if="domain.last_studied_at" class="text-gray-300 text-[11px]">
                {{ domain.last_studied_at_human }}
            </span>
            <span v-else class="text-gray-200 italic text-[11px]">Não iniciado</span>
        </div>
    </Link>
</template>
