<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link } from '@inertiajs/vue3';
import { Head } from '@inertiajs/vue3';
import Pagination from '@/Components/UI/Pagination.vue';

defineProps({
    domains: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head title="Domínios do Conhecimento" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-semibold text-gray-900">Domínios do Conhecimento</h1>
                <Link
                    :href="route('domains.create')"
                    class="inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-primary/90 transition-colors"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Novo Domínio
                </Link>
            </div>
        </template>

        <div class="p-6">
            <!-- Empty state -->
            <div v-if="!domains.data.length" class="flex flex-col items-center justify-center py-20 text-center">
                <svg class="h-16 w-16 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z" />
                </svg>
                <p class="text-lg font-medium text-gray-500 mb-1">Nenhum domínio cadastrado</p>
                <p class="text-sm text-gray-400 mb-6">Comece criando seu primeiro domínio do conhecimento</p>
                <Link
                    :href="route('domains.create')"
                    class="inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-white hover:bg-primary/90 transition-colors"
                >
                    Criar Domínio
                </Link>
            </div>

            <!-- Domain grid -->
            <div v-else class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                <Link
                    v-for="domain in domains.data"
                    :key="domain.id"
                    :href="route('domains.show', domain.id)"
                    class="group relative flex flex-col gap-3 rounded-xl bg-white p-5 shadow-card hover:shadow-md transition-shadow border border-gray-100 hover:border-primary/30"
                >
                    <!-- Color bar -->
                    <div
                        class="absolute top-0 left-0 right-0 h-1 rounded-t-xl"
                        :style="{ backgroundColor: domain.color || '#2D7DF6' }"
                    />

                    <div class="flex items-start justify-between pt-1">
                        <div class="flex items-center gap-2">
                            <span v-if="domain.icon" class="text-2xl">{{ domain.icon }}</span>
                            <div
                                v-else
                                class="flex h-9 w-9 items-center justify-center rounded-lg text-white text-sm font-bold"
                                :style="{ backgroundColor: domain.color || '#2D7DF6' }"
                            >
                                {{ domain.name.charAt(0) }}
                            </div>
                        </div>

                        <span
                            :class="[
                                'rounded-full px-2 py-0.5 text-xs font-medium',
                                domain.is_active
                                    ? 'bg-green-50 text-green-700'
                                    : 'bg-gray-100 text-gray-500'
                            ]"
                        >
                            {{ domain.is_active ? 'Ativo' : 'Inativo' }}
                        </span>
                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-900 group-hover:text-primary transition-colors">
                            {{ domain.name }}
                        </h3>
                        <p v-if="domain.description" class="mt-1 text-sm text-gray-500 line-clamp-2">
                            {{ domain.description }}
                        </p>
                    </div>

                    <div class="mt-auto flex items-center justify-between text-xs text-gray-400">
                        <span>{{ domain.subdomains_count }} subdomínio{{ domain.subdomains_count !== 1 ? 's' : '' }}</span>
                        <div class="flex gap-1">
                            <span v-for="n in 5" :key="n" :class="n <= domain.priority ? 'text-amber-400' : 'text-gray-200'">★</span>
                        </div>
                    </div>
                </Link>
            </div>

            <Pagination v-if="domains.last_page > 1" :links="domains.links" class="mt-6" />
        </div>
    </AuthenticatedLayout>
</template>
