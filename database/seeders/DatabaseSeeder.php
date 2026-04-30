<?php

namespace Database\Seeders;

use App\Models\Baladiya;
use App\Models\Company;
use App\Models\Personne;
use App\Models\Signalement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $personneUser = User::updateOrCreate(
            ['email' => 'personne@test.com'],
            [
                'name' => 'Ahmed Citoyen',
                'password' => Hash::make('password'),
                'role' => 'personne',
            ]
        );

        User::updateOrCreate(
            ['email' => 'baladiya@test.com'],
            [
                'name' => 'Fatima Baladiya',
                'password' => Hash::make('password'),
                'role' => 'baladiya',
            ]
        );

        $companyUser = User::updateOrCreate(
            ['email' => 'company@test.com'],
            [
                'name' => 'CleanPro Services',
                'password' => Hash::make('password'),
                'role' => 'company',
            ]
        );

        Personne::updateOrCreate(
            ['email' => $personneUser->email],
            ['nom' => $personneUser->name, 'telephone' => null]
        );

        Company::updateOrCreate(
            ['nom' => 'CleanPro Services'],
            [
                'user_id' => $companyUser->id,
                'adresse' => 'Zone Industrielle, Alger',
                'telephone' => '0555 123 456',
            ]
        );

        if (Personne::count() <= 1) {
            Personne::factory(8)->create();
        }

        if (Baladiya::count() === 0) {
            Baladiya::factory(5)->create();
        }

        if (Company::count() <= 1) {
            Company::factory(4)->create();
        }

        if (Signalement::count() === 0) {
            $personnes = Personne::all();
            $companies = Company::whereNotNull('id')->get();
            $cleanPro = Company::where('user_id', $companyUser->id)->first();

            Signalement::factory(5)->enAttente()->create([
                'personne_id' => $personnes->random()->id,
            ]);

            foreach ($companies->where('id', '!=', optional($cleanPro)->id)->take(4) as $company) {
                Signalement::factory(2)->assigne($company)->create([
                    'personne_id' => $personnes->random()->id,
                ]);
            }

            if ($cleanPro) {
                Signalement::factory(3)->enCours($cleanPro)->create([
                    'personne_id' => $personnes->random()->id,
                ]);

                Signalement::factory(4)->termine($cleanPro)->create([
                    'personne_id' => $personnes->random()->id,
                ]);
            }
        }
    }
}