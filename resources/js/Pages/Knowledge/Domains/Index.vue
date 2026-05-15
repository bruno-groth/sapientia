<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link } from '@inertiajs/vue3';
import { Head } from '@inertiajs/vue3';
import Pagination from '@/Components/UI/Pagination.vue';
import DomainCard from '@/Components/UI/DomainCard.vue';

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
                <div>
                    <h1 class="text-xl font-bold text-gray-900">Mapa do Conhecimento</h1>
                    <p class="text-xs text-gray-500">Explore e gerencie as suas áreas de estudo</p>
                </div>
                <Link
                    :href="route('domains.create')"
                    class="inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-bold text-white shadow-sm hover:bg-blue-600 transition-all"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Novo Domínio
                </Link>
            </div>
        </template>

        <div class="p-6">
            <!-- Empty state -->
            <div v-if="!domains.data.length" class="flex flex-col items-center justify-center py-20 text-center">
                <div class="h-20 w-20 rounded-full bg-gray-50 flex items-center justify-center mb-6">
                    <span class="text-4xl">🧠</span>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-1">Nenhum domínio cadastrado</h3>
                <p class="text-sm text-gray-400 mb-8 max-w-xs">Comece criando o seu primeiro domínio para estruturar o seu aprendizado.</p>
                <Link
                    :href="route('domains.create')"
                    class="inline-flex items-center gap-2 rounded-lg bg-primary px-6 py-2.5 text-sm font-bold text-white hover:bg-blue-600 shadow-sm transition-all"
                >
                    Criar Domínio
                </Link>
            </div>

            <!-- Domain grid -->
            <div v-else class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                <DomainCard
                    v-for="domain in domains.data"
                    :key="domain.id"
                    :domain="domain"
                />
            </div>

            <Pagination v-if="domains.last_page > 1" :links="domains.links" class="mt-8" />
        </div>
    </AuthenticatedLayout>
</template>
