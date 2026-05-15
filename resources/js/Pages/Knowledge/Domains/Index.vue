<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, Head, router } from '@inertiajs/vue3';
import Pagination from '@/Components/UI/Pagination.vue';
import DomainCard from '@/Components/UI/DomainCard.vue';
import { computed, ref, onUnmounted } from 'vue';

const props = defineProps({
    domains: { type: Object, required: true },
});

const loading = ref(false)
const stopStart = router.on('start', () => { loading.value = true })
const stopFinish = router.on('finish', () => { loading.value = false })
onUnmounted(() => { stopStart(); stopFinish() })

const gridClass = computed(() => {
    const n = props.domains.data.length;
    if (n === 1) return 'grid-cols-1 max-w-sm mx-auto';
    if (n === 2) return 'grid-cols-1 sm:grid-cols-2 max-w-2xl mx-auto';
    if (n === 3) return 'grid-cols-1 sm:grid-cols-3 max-w-4xl mx-auto';
    return 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4';
});
</script>

<template>
    <Head title="Domínios do Conhecimento" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h1 class="text-xl font-bold text-gray-900">Mapa do Conhecimento</h1>
                <p class="text-xs text-gray-500">Explore e gerencie as suas áreas de estudo</p>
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

            <!-- Loading skeleton -->
            <div v-else-if="loading" class="grid gap-6 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
                <div v-for="i in 3" :key="i" class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100 animate-pulse space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="h-11 w-11 rounded-xl bg-gray-100 flex-shrink-0" />
                        <div class="space-y-2 flex-1">
                            <div class="h-4 w-3/4 rounded bg-gray-100" />
                            <div class="h-3 w-1/2 rounded bg-gray-50" />
                        </div>
                    </div>
                    <div class="h-1.5 w-full rounded-full bg-gray-100" />
                    <div class="flex justify-between">
                        <div class="h-3 w-16 rounded bg-gray-50" />
                        <div class="h-3 w-8 rounded bg-gray-50" />
                    </div>
                </div>
            </div>

            <!-- Domain grid -->
            <div v-else class="grid gap-6 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                <DomainCard
                    v-for="domain in domains.data"
                    :key="domain.id"
                    :domain="domain"
                />
                <!-- Add domain card -->
                <Link
                    :href="route('domains.create')"
                    class="group flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-gray-200 p-8 text-center transition-all hover:border-primary/40 hover:bg-primary/5 min-h-[160px]"
                >
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl border-2 border-dashed border-gray-200 group-hover:border-primary/40 transition-colors mb-3">
                        <svg class="h-6 w-6 text-gray-300 group-hover:text-primary transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-gray-400 group-hover:text-primary transition-colors">Novo Domínio</p>
                </Link>
            </div>

            <Pagination v-if="domains.last_page > 1" :links="domains.links" class="mt-8" />
        </div>
    </AuthenticatedLayout>
</template>
