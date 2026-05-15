<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    book: {
        type: Object,
        required: true,
    },
    selectable: {
        type: Boolean,
        default: false,
    },
    selected: {
        type: Boolean,
        default: false,
    },
});

defineEmits(['select']);
</script>

<template>
    <div
        class="group relative flex flex-col gap-3 rounded-xl bg-white p-3 shadow-sm border transition-all"
        :class="[
            selected ? 'border-primary ring-2 ring-primary/20 bg-blue-50/10' : 'border-gray-100',
            selectable ? 'cursor-pointer hover:shadow-md hover:border-primary/30' : ''
        ]"
        @click="selectable && $emit('select', book)"
    >
        <div class="relative aspect-[3/4] overflow-hidden rounded-lg bg-gray-100 shadow-inner">
            <img
                v-if="book.cover_url"
                :src="book.cover_url"
                :alt="book.title"
                class="h-full w-full object-cover transition-transform group-hover:scale-105"
            />
            <div v-else class="flex h-full w-full flex-col items-center justify-center p-4 text-center">
                <span class="text-4xl opacity-20 mb-2">📖</span>
                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">{{ book.title }}</span>
            </div>
            
            <!-- Selected checkmark -->
            <div
                v-if="selected"
                class="absolute top-2 right-2 flex h-6 w-6 items-center justify-center rounded-full bg-primary text-white shadow-md"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
            </div>
        </div>

        <div class="min-w-0">
            <h4 class="truncate text-sm font-bold text-gray-900 group-hover:text-primary transition-colors" :title="book.title">
                {{ book.title }}
            </h4>
            <p class="truncate text-xs text-gray-500" :title="book.author">
                {{ book.author }}
            </p>
        </div>

        <div v-if="!selectable" class="mt-auto flex items-center justify-between pt-2 border-t border-gray-50">
            <Link
                :href="route('books.show', book.id)"
                class="text-[10px] font-bold uppercase tracking-wider text-primary hover:underline"
            >
                Detalhes
            </Link>
            <span class="text-[10px] text-gray-400">
                {{ book.concepts_count || 0 }} conceitos
            </span>
        </div>
        
        <div v-else class="mt-auto">
            <button
                type="button"
                class="w-full rounded-lg py-1.5 text-[10px] font-bold uppercase tracking-wider transition-colors"
                :class="selected ? 'bg-primary text-white' : 'bg-gray-100 text-gray-500 hover:bg-gray-200'"
            >
                {{ selected ? 'Selecionado' : 'Usar este' }}
            </button>
        </div>
    </div>
</template>
