<?php

namespace Database\Factories;

use App\Models\Signalement;
use App\Models\Personne;
use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

class SignalementFactory extends Factory
{
    protected $model = Signalement::class;

    private static array $descriptions = [
        'Déchets accumulés au coin de la rue',
        'Poubelle débordante depuis plusieurs jours',
        'Dépôt sauvage de gravats sur le trottoir',
        'Sacs poubelles éventrés par des animaux',
        'Conteneur cassé nécessitant remplacement',
        'Déchets de construction abandonnés',
        'Ordures ménagères jetées dans un terrain vague',
        'Encombrants abandonnés devant un immeuble',
        'Pollution dans le canal d\'évacuation',
        'Déchets plastiques dans le parc public',
    ];

    private static array $locations = [
        'Rue Didouche Mourad, Alger',
        'Boulevard de l\'ALN, Oran',
        'Avenue Ben Boulaid, Constantine',
        'Rue Larbi Ben M\'hidi, Annaba',
        'Place du 1er Novembre, Blida',
        'Cité 1000 logements, Batna',
        'Quartier El Hidhab, Sétif',
        'Rue de la Liberté, Tlemcen',
        'Boulevard Amirouche, Béjaïa',
        'Avenue Abane Ramdane, Tizi Ouzou',
    ];

    public function definition(): array
    {
        return [
            'description' => fake()->randomElement(self::$descriptions),
            'photo' => null,
            'location' => fake()->randomElement(self::$locations),
            'statut' => fake()->randomElement(['en attente', 'assigné', 'en cours', 'terminé']),
            'personne_id' => Personne::factory(),
            'company_id' => null,
        ];
    }

    public function enAttente(): static
    {
        return $this->state(['statut' => 'en attente', 'company_id' => null]);
    }

    public function assigne(Company $company): static
    {
        return $this->state(['statut' => 'assigné', 'company_id' => $company->id]);
    }

    public function enCours(Company $company): static
    {
        return $this->state(['statut' => 'en cours', 'company_id' => $company->id]);
    }

    public function termine(Company $company): static
    {
        return $this->state(['statut' => 'terminé', 'company_id' => $company->id]);
    }
}
