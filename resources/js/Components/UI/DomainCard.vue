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
        class="group relative flex flex-col gap-5 rounded-2xl bg-white p-6 shadow-sm hover:shadow-lg transition-all duration-300 border overflow-hidden cursor-pointer"
        :style="{ borderColor: (domain.color || '#2D7DF6') + '30' }"
    >
        <!-- Decorative curved strokes (SVG) -->
        <svg
            class="pointer-events-none absolute inset-0 w-full h-full opacity-[0.07]"
            viewBox="0 0 320 200" preserveAspectRatio="xMidYMid slice"
            xmlns="http://www.w3.org/2000/svg"
        >
            <path d="M 60 -30 Q 80 100 60 230" stroke-width="28" stroke-linecap="round" fill="none" :stroke="domain.color || '#2D7DF6'" />
            <path d="M 110 -50 Q 140 100 110 250" stroke-width="18" stroke-linecap="round" fill="none" :stroke="domain.color || '#2D7DF6'" />
            <path d="M 150 -20 Q 170 100 150 220" stroke-width="10" stroke-linecap="round" fill="none" :stroke="domain.color || '#2D7DF6'" />
        </svg>

        <!-- Left accent border -->
        <div
            class="absolute left-0 top-4 bottom-4 w-[3px] rounded-full"
            :style="{ backgroundColor: domain.color || '#2D7DF6' }"
        />

        <!-- Header -->
        <div class="flex items-start gap-3 pl-2 relative">
            <div
                class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl text-2xl shadow-sm"
                :style="{ backgroundColor: (domain.color || '#2D7DF6') + '15' }"
            >
                <span v-if="domain.icon">{{ domain.icon }}</span>
                <span v-else class="text-lg font-black" :style="{ color: domain.color || '#2D7DF6' }">
                    {{ domain.name.charAt(0) }}
                </span>
            </div>
            <div class="min-w-0">
                <h3 class="font-black text-gray-900 group-hover:text-primary transition-colors leading-tight">
                    {{ domain.name }}
                </h3>
                <p class="text-xs text-gray-400 mt-0.5">
                    {{ domain.completed ?? 0 }}/{{ domain.concept_count ?? 0 }} conceitos
                </p>
            </div>
        </div>

        <!-- Progress -->
        <div class="pl-2 relative">
            <ProgressBar
                :progress="domain.progress ?? 0"
                :color="domain.color || '#2D7DF6'"
                height="h-1.5"
                class="mb-1.5"
            />
            <div class="flex justify-between items-center text-[10px] font-bold uppercase tracking-wider">
                <span class="text-gray-300">Progresso</span>
                <span :style="{ color: domain.color || '#2D7DF6' }">
                    {{ Math.round((domain.progress ?? 0) * 100) }}%
                </span>
            </div>
        </div>

        <!-- Footer -->
        <div class="pl-2 relative mt-auto flex items-center justify-between pt-3 border-t" :style="{ borderColor: (domain.color || '#2D7DF6') + '15' }">
            <div class="flex gap-0.5">
                <span v-for="n in 5" :key="n" class="text-[11px]"
                      :class="n <= (domain.priority || 1) ? 'text-amber-400' : 'text-gray-100'">★</span>
            </div>
            <span v-if="domain.last_studied_at" class="text-[11px] text-gray-300">
                {{ domain.last_studied_at_human }}
            </span>
            <span v-else class="text-[11px] text-gray-200 italic">Não iniciado</span>
        </div>
    </Link>
</template>
