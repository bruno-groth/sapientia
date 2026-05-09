<?php

namespace Database\Seeders;

use App\Models\Concept;
use App\Models\Domain;
use App\Models\Subdomain;
use App\Models\Tenant;
use App\Models\Topic;
use Illuminate\Database\Seeder;

class KnowledgeSeeder extends Seeder
{
    public function run(): void
    {
        $tenant = Tenant::where('slug', 'sapientia')->firstOrFail();
        $tenant->makeCurrent();

        $structure = [
            'Filosofia' => [
                'color' => '#8B5CF6',
                'priority' => 5,
                'subdomains' => [
                    'Filosofia Antiga' => [
                        ['Pré-Socráticos', ['Tales de Mileto', 'Heráclito e o devir', 'Parmênides e o ser', 'Pitágoras e o número']],
                        ['Sócrates', ['Método socrático', 'Ironia e maiêutica', 'Conhece-te a ti mesmo']],
                        ['Platão', ['Teoria das Ideias', 'A República', 'O mito da caverna', 'Alma e imortalidade']],
                        ['Aristóteles', ['Lógica aristotélica', 'Ética a Nicômaco', 'Metafísica', 'Política']],
                    ],
                    'Filosofia Medieval' => [
                        ['Patrística', ['Agostinho de Hipona', 'Neoplatonismo cristão']],
                        ['Escolástica', ['Tomás de Aquino', 'As cinco vias', 'Anselmo e o argumento ontológico']],
                    ],
                    'Filosofia Moderna' => [
                        ['Racionalismo', ['Descartes e o cogito', 'Espinosa', 'Leibniz']],
                        ['Empirismo', ['Locke e o conhecimento', 'Hume e a causalidade', 'Berkeley']],
                        ['Iluminismo', ['Kant e a crítica da razão pura', 'Rousseau', 'Voltaire']],
                    ],
                    'Filosofia Contemporânea' => [
                        ['Existencialismo', ['Kierkegaard', 'Nietzsche e a vontade de potência', 'Sartre', 'Heidegger']],
                        ['Fenomenologia', ['Husserl', 'Merleau-Ponty']],
                        ['Filosofia Analítica', ['Wittgenstein', 'Russell', 'Frege']],
                    ],
                ],
            ],
            'Economia' => [
                'color' => '#10B981',
                'priority' => 4,
                'subdomains' => [
                    'Microeconomia' => [
                        ['Oferta e Demanda', ['Lei da oferta', 'Lei da demanda', 'Equilíbrio de mercado']],
                        ['Teoria do Consumidor', ['Utilidade marginal', 'Restrição orçamentária', 'Curvas de indiferença']],
                    ],
                    'Macroeconomia' => [
                        ['Fundamentos', ['PIB e medidas de produção', 'Inflação', 'Desemprego']],
                        ['Políticas Econômicas', ['Política fiscal', 'Política monetária', 'Banco Central']],
                    ],
                ],
            ],
        ];

        foreach ($structure as $domainName => $domainData) {
            $domain = Domain::firstOrCreate(
                ['name' => $domainName, 'tenant_id' => $tenant->id],
                [
                    'color'    => $domainData['color'],
                    'priority' => $domainData['priority'],
                    'is_active' => true,
                ]
            );

            $subOrder = 0;
            foreach ($domainData['subdomains'] as $subName => $topics) {
                $subdomain = Subdomain::firstOrCreate(
                    ['name' => $subName, 'domain_id' => $domain->id, 'tenant_id' => $tenant->id],
                    ['order' => $subOrder++]
                );

                $topicOrder = 0;
                foreach ($topics as [$topicName, $concepts]) {
                    $topic = Topic::firstOrCreate(
                        ['name' => $topicName, 'subdomain_id' => $subdomain->id, 'tenant_id' => $tenant->id],
                        ['order' => $topicOrder++]
                    );

                    $conceptOrder = 0;
                    foreach ($concepts as $conceptName) {
                        Concept::firstOrCreate(
                            ['name' => $conceptName, 'topic_id' => $topic->id, 'tenant_id' => $tenant->id],
                            [
                                'difficulty' => rand(2, 4),
                                'weight'     => 1.00,
                                'order'      => $conceptOrder++,
                            ]
                        );
                    }
                }
            }
        }
    }
}
