<script setup>
import { computed, watch, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
const visible = ref(false);
const message = ref('');
const type = ref('success');
let timer = null;

const flash = computed(() => page.props.flash);

watch(flash, (f) => {
    if (f?.success) {
        show(f.success, 'success');
    } else if (f?.error) {
        show(f.error, 'error');
    }
}, { deep: true, immediate: true });

function show(msg, t) {
    clearTimeout(timer);
    message.value = msg;
    type.value = t;
    visible.value = true;
    timer = setTimeout(() => { visible.value = false; }, 3500);
}
</script>

<template>
    <Transition
        enter-active-class="transition-all duration-300 ease-out"
        enter-from-class="opacity-0 translate-y-4"
        enter-to-class="opacity-100 translate-y-0"
        leave-active-class="transition-all duration-200 ease-in"
        leave-from-class="opacity-100 translate-y-0"
        leave-to-class="opacity-0 translate-y-4"
    >
        <div
            v-if="visible"
            class="fixed bottom-6 right-6 z-[100] flex items-center gap-3 rounded-2xl px-5 py-4 shadow-xl text-sm font-medium max-w-sm"
            :class="type === 'success'
                ? 'bg-gray-900 text-white'
                : 'bg-red-600 text-white'"
        >
            <svg v-if="type === 'success'" class="h-5 w-5 text-green-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <svg v-else class="h-5 w-5 text-red-200 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
            </svg>
            <span>{{ message }}</span>
            <button @click="visible = false" class="ml-2 opacity-60 hover:opacity-100 transition-opacity">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </Transition>
</template>
