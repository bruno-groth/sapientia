<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Concept;
use App\Models\StudySession;
use App\Models\Tenant;
use App\Models\User;
use App\Models\UserConceptProgress;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class StudySeeder extends Seeder
{
    public function run(): void
    {
        $tenant = Tenant::where('slug', 'sapientia')->first();

        if (! $tenant) {
            return;
        }

        $tenant->makeCurrent();

        $admin = User::where('email', 'admin@sapientia.com')->first();

        if (! $admin) {
            return;
        }

        // ─── Books ────────────────────────────────────────────────────────
        $books = [
            ['title' => 'A República', 'author' => 'Platão', 'year' => -380,
             'cover_url' => '/images/books/platao.jpg'],
            ['title' => 'Ética a Nicômaco', 'author' => 'Aristóteles', 'year' => -350,
             'cover_url' => '/images/books/aristoteles.jpg'],
            ['title' => 'Assim Falou Zaratustra', 'author' => 'Friedrich Nietzsche', 'year' => 1883,
             'cover_url' => '/images/books/nietzsche.jpg'],
            ['title' => 'Meditações', 'author' => 'Marco Aurélio', 'year' => 180,
             'cover_url' => '/images/books/marco_aurelio.jpg'],
            ['title' => 'A Riqueza das Nações', 'author' => 'Adam Smith', 'year' => 1776,
             'cover_url' => '/images/books/adam_smith.jpg'],
            ['title' => 'O Capital', 'author' => 'Karl Marx', 'year' => 1867,
             'cover_url' => '/images/books/karl_marx.jpg'],
        ];

        $bookModels = [];
        foreach ($books as $b) {
            $bookModels[] = Book::updateOrCreate(
                ['tenant_id' => $tenant->id, 'title' => $b['title']],
                array_merge($b, ['tenant_id' => $tenant->id])
            );
        }

        // ─── Concepts (first 12, for variety) ────────────────────────────
        $concepts = Concept::where('tenant_id', $tenant->id)
            ->inRandomOrder()
            ->limit(12)
            ->get();

        if ($concepts->isEmpty()) {
            return;
        }

        // ─── Associate books to concepts ─────────────────────────────────
        foreach ($concepts->take(6) as $i => $concept) {
            $concept->books()->syncWithoutDetaching([$bookModels[$i % count($bookModels)]->id]);
        }

        // ─── Study sessions (last 35 days, ~20 sessions) ─────────────────
        $studyDays = $this->generateStudyDays(35, 22);

        foreach ($studyDays as $day) {
            $concept = $concepts->random();
            $book    = rand(0, 1) ? $bookModels[array_rand($bookModels)] : null;

            StudySession::firstOrCreate(
                [
                    'tenant_id'  => $tenant->id,
                    'user_id'    => $admin->id,
                    'concept_id' => $concept->id,
                    'date'       => $day,
                ],
                [
                    'book_id'          => $book?->id,
                    'duration_minutes' => rand(20, 90),
                    'notes'            => rand(0, 1) ? "Estudei {$concept->name} hoje." : null,
                ]
            );

            // Update progress
            $status = match (true) {
                rand(0, 10) >= 8 => 'completed',
                rand(0, 10) >= 4 => 'in_progress',
                default          => 'not_started',
            };

            UserConceptProgress::updateOrCreate(
                [
                    'tenant_id'  => $tenant->id,
                    'user_id'    => $admin->id,
                    'concept_id' => $concept->id,
                ],
                [
                    'status'           => $status,
                    'mastery_score'    => $status === 'completed' ? 1.00 : ($status === 'in_progress' ? round(rand(20, 75) / 100, 2) : 0.00),
                    'last_reviewed_at' => Carbon::parse($day),
                ]
            );
        }
    }

    /** Generate ~$count random dates within the last $days days, at most one per day */
    private function generateStudyDays(int $days, int $count): array
    {
        $dates = [];
        for ($i = 0; $i < $days; $i++) {
            if (rand(0, 10) <= ($count / $days * 10)) {
                $dates[] = Carbon::now()->subDays($i)->toDateString();
            }
        }

        return array_unique($dates);
    }
}
