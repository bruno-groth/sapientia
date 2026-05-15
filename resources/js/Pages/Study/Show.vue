<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import StudyTimer from '@/Components/Knowledge/StudyTimer.vue';
import BookCard from '@/Components/Books/BookCard.vue';

const props = defineProps({
    concept:         { type: Object, required: true },
    books:           { type: Array, default: () => [] },
    previousNotes:   { type: Array, default: () => [] },
    existingSession: { type: Object, default: null },
});

const seconds = ref(
    props.existingSession?.duration_minutes
        ? props.existingSession.duration_minutes * 60
        : 0
);
const durationMinutes = computed(() => Math.max(1, Math.round(seconds.value / 60)));
const manualDuration = ref(props.existingSession?.duration_minutes ?? null);
const finalDuration = computed(() => manualDuration.value ? parseInt(manualDuration.value) : durationMinutes.value);

const isEditing = computed(() => !!props.existingSession?.id);

const form = useForm({
    concept_id:       props.concept.id,
    book_id:          props.existingSession?.book_id ?? null,
    date:             new Date().toISOString().slice(0, 10),
    duration_minutes: props.existingSession?.duration_minutes ?? 1,
    notes:            props.existingSession?.notes ?? '',
    status:           props.existingSession?.status ?? (props.concept.status === 'completed' ? 'completed' : 'in_progress'),
});

const selectBook = (book) => {
    form.book_id = form.book_id === book.id ? null : book.id;
};

const submit = () => {
    const data = { ...form.data(), duration_minutes: finalDuration.value };
    if (isEditing.value) {
        form.transform(() => data).put(route('study-sessions.update', props.existingSession.id));
    } else {
        form.transform(() => data).post(route('concepts.store-session', props.concept.id));
    }
};

const showPreviousNotes = ref(false);
</script>

<template>
    <Head :title="'Estudando: ' + concept.name" />

    <div class="min-h-screen bg-[#F9FAFB] flex flex-col">
        <!-- Minimal Header -->
        <header class="bg-white border-b border-gray-100 px-6 py-4 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center gap-4">
                <button @click="() => history.back()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
                <div class="flex flex-col">
                    <div class="flex items-center gap-1 text-[10px] font-bold uppercase tracking-widest text-gray-400">
                        <span>{{ concept.topic.subdomain.domain.name }}</span>
                        <span>/</span>
                        <span>{{ concept.topic.subdomain.name }}</span>
                        <span>/</span>
                        <span>{{ concept.topic.name }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-lg font-black text-gray-900 leading-tight">{{ concept.name }}</h1>
                        <span v-if="isEditing" class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-700">a editar</span>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 lg:p-12">
            <div class="mx-auto max-w-4xl grid grid-cols-1 lg:grid-cols-5 gap-12">

                <!-- Left: Timer & Notes -->
                <div class="lg:col-span-3 space-y-10">
                    <!-- Timer Section -->
                    <div class="flex flex-col items-center">
                        <StudyTimer
                            v-model:seconds="seconds"
                            :initial-seconds="props.existingSession?.duration_minutes
                                ? props.existingSession.duration_minutes * 60 : 0"
                            :auto-start="!props.existingSession?.id"
                        />
                    </div>

                    <!-- Description (if any) -->
                    <div v-if="concept.description" class="prose prose-sm max-w-none text-gray-600 italic border-l-4 border-amber-200 pl-4 py-1">
                        {{ concept.description }}
                    </div>

                    <!-- Note Area -->
                    <div class="space-y-4">
                        <h3 class="text-xs font-black uppercase tracking-widest text-gray-400">A Minha Nota</h3>
                        <textarea
                            v-model="form.notes"
                            rows="10"
                            placeholder="O que aprendi nesta sessão? (suporta markdown)"
                            class="w-full rounded-2xl border-gray-100 bg-white p-6 shadow-sm focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all resize-none text-gray-700 leading-relaxed"
                        ></textarea>
                    </div>

                    <!-- Status + Duration + Submit -->
                    <div class="rounded-2xl bg-white border border-gray-100 shadow-sm p-6 space-y-5">
                        <h3 class="text-xs font-black uppercase tracking-widest text-gray-400">Registar Sessão</h3>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="text-xs font-bold text-gray-500 uppercase tracking-wide">Status</label>
                                <select
                                    v-model="form.status"
                                    class="w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm font-bold text-gray-700 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                                >
                                    <option value="not_started">Não iniciado</option>
                                    <option value="in_progress">Em progresso</option>
                                    <option value="completed">Concluído</option>
                                </select>
                            </div>

                            <div class="space-y-1.5">
                                <label class="text-xs font-bold text-gray-500 uppercase tracking-wide">
                                    Duração <span class="normal-case font-normal text-gray-300">(timer: {{ durationMinutes }}min)</span>
                                </label>
                                <div class="flex items-center gap-2">
                                    <input
                                        v-model="manualDuration"
                                        type="number"
                                        min="1"
                                        :placeholder="durationMinutes"
                                        class="w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm font-bold text-gray-700 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                                    />
                                    <span class="text-xs text-gray-400 flex-shrink-0">min</span>
                                </div>
                            </div>
                        </div>

                        <button
                            @click="submit"
                            :disabled="form.processing"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-primary px-6 py-3 text-sm font-bold text-white hover:bg-blue-600 shadow-md transition-all disabled:opacity-60"
                        >
                            <svg v-if="form.processing" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                            </svg>
                            {{ isEditing ? 'Guardar alterações' : 'Finalizar sessão de estudo' }}
                        </button>
                    </div>

                    <!-- Previous Notes -->
                    <div v-if="previousNotes.length > 0" class="space-y-4">
                        <button
                            @click="showPreviousNotes = !showPreviousNotes"
                            class="flex items-center gap-2 text-xs font-black uppercase tracking-widest text-gray-400 hover:text-primary transition-colors"
                        >
                            <span>Notas Anteriores ({{ previousNotes.length }})</span>
                            <svg :class="['h-4 w-4 transition-transform', showPreviousNotes ? 'rotate-90' : '']" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>

                        <div v-if="showPreviousNotes" class="space-y-3 animate-in fade-in slide-in-from-top-2 duration-300">
                            <div v-for="note in previousNotes" :key="note.id" class="rounded-xl bg-gray-50 p-4 border border-gray-100">
                                <p class="text-[10px] font-bold text-gray-400 uppercase mb-2">{{ note.date }}</p>
                                <div class="text-sm text-gray-600 line-clamp-3">{{ note.notes }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: References -->
                <div class="lg:col-span-2 space-y-8">
                    <div class="space-y-4">
                        <h3 class="text-xs font-black uppercase tracking-widest text-gray-400">Referência / Obra</h3>

                        <div v-if="books.length === 0" class="rounded-2xl border-2 border-dashed border-gray-100 p-8 text-center">
                            <p class="text-xs text-gray-400 italic mb-4">Nenhum livro vinculado a este conceito.</p>
                            <Link :href="route('books.create')" class="text-xs font-bold text-primary hover:underline">+ Adicionar Livro</Link>
                        </div>

                        <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-4">
                            <BookCard
                                v-for="book in books"
                                :key="book.id"
                                :book="book"
                                selectable
                                :selected="form.book_id === book.id"
                                @select="selectBook"
                            />
                        </div>
                    </div>

                    <div class="rounded-2xl bg-amber-50 p-6 border border-amber-100">
                        <h4 class="text-xs font-black uppercase tracking-widest text-amber-700 mb-2">Dica de Estudo</h4>
                        <p class="text-xs text-amber-800 leading-relaxed">
                            Procure conectar este conceito com outros que já conhece.
                            A virtude da sapientia nasce da relação entre as partes.
                        </p>
                    </div>
                </div>

            </div>
        </main>
    </div>
</template>
