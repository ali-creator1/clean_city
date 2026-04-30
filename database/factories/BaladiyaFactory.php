<?php

namespace Database\Factories;

use App\Models\Baladiya;
use Illuminate\Database\Eloquent\Factories\Factory;

class BaladiyaFactory extends Factory
{
    protected $model = Baladiya::class;

    private static array $wilayas = [
        'Alger', 'Oran', 'Constantine', 'Annaba', 'Blida',
        'Batna', 'Sétif', 'Tlemcen', 'Béjaïa', 'Tizi Ouzou',
    ];

    public function definition(): array
    {
        return [
            'nom' => 'Baladiya ' . fake()->city(),
            'wilaya' => fake()->randomElement(self::$wilayas),
        ];
    }
}
