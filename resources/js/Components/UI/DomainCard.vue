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
        :href="route('domains.show', domain.id)"
        class="group relative flex flex-col gap-4 rounded-xl bg-white p-5 shadow-card hover:shadow-md transition-all border border-gray-100 hover:border-primary/30"
    >
        <!-- Color bar -->
        <div
            class="absolute top-0 left-0 right-0 h-1 rounded-t-xl"
            :style="{ backgroundColor: domain.color || '#2D7DF6' }"
        />

        <div class="flex items-start justify-between">
            <div class="flex items-center gap-3">
                <span v-if="domain.icon" class="text-3xl">{{ domain.icon }}</span>
                <div
                    v-else
                    class="flex h-10 w-10 items-center justify-center rounded-lg text-white text-lg font-bold"
                    :style="{ backgroundColor: domain.color || '#2D7DF6' }"
                >
                    {{ domain.name.charAt(0) }}
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 group-hover:text-primary transition-colors">
                        {{ domain.name }}
                    </h3>
                    <p class="text-xs text-gray-400">
                        {{ domain.completed }}/{{ domain.concept_count }} conceitos
                    </p>
                </div>
            </div>
        </div>

        <div>
            <ProgressBar
                :progress="domain.progress"
                :color="domain.color || '#2D7DF6'"
                height="h-1.5"
                class="mb-1"
            />
            <div class="flex justify-between items-center text-[10px] font-medium uppercase tracking-wider text-gray-400">
                <span>Progresso</span>
                <span>{{ Math.round(domain.progress * 100) }}%</span>
            </div>
        </div>

        <div class="mt-auto flex items-center justify-between text-xs pt-2 border-t border-gray-50">
            <div class="flex gap-1">
                <span v-for="n in 5" :key="n" :class="n <= domain.priority ? 'text-amber-400' : 'text-gray-200'">★</span>
            </div>
            <span v-if="domain.last_studied_at" class="text-gray-400">
                Estudado {{ domain.last_studied_at_human }}
            </span>
            <span v-else class="text-gray-300 italic">Não iniciado</span>
        </div>
    </Link>
</template>
