<?php

namespace App\Traits;

use App\Models\Company;
use App\Models\Personne;
use App\Models\Signalement;
use Illuminate\Support\Facades\Auth;

trait ResolvesCurrentUser
{
    protected function currentPersonne(): Personne
    {
        $user = Auth::user();

        return Personne::firstOrCreate(
            ['email' => $user->email],
            ['nom' => $user->name, 'telephone' => null]
        );
    }

    protected function currentCompany(): Company
    {
        $user = Auth::user();

        abort_if(! $user, 403);

        $company = Company::where('user_id', $user->id)->first();

        if ($company) {
            $hasAssignedSignalements = Signalement::where('company_id', $company->id)->exists();

            if (! $hasAssignedSignalements) {
                $betterMatch = $this->findBestMatchingCompany($user->name);

                if ($betterMatch && (int) $betterMatch->id !== (int) $company->id) {
                    $company->update(['user_id' => null]);
                    $betterMatch->update(['user_id' => $user->id]);
                    return $betterMatch;
                }
            }

            return $company;
        }

        $namedCompany = Company::where('nom', $user->name)->whereNull('user_id')->first();

        if ($namedCompany) {
            $namedCompany->update(['user_id' => $user->id]);
            return $namedCompany;
        }

        $matchedCompany = $this->findBestMatchingCompany($user->name);

        if ($matchedCompany) {
            $matchedCompany->update(['user_id' => $user->id]);
            return $matchedCompany;
        }

        return Company::create([
            'user_id' => $user->id,
            'nom' => $user->name,
            'adresse' => null,
            'telephone' => null,
        ]);
    }

    private function normalizeCompanyName(string $name): string
    {
        $normalized = preg_replace('/[^a-z0-9]/i', '', strtolower($name));

        return $normalized ?? '';
    }

    private function findBestMatchingCompany(string $userName): ?Company
    {
        $normalizedUserName = $this->normalizeCompanyName($userName);

        if ($normalizedUserName === '') {
            return null;
        }

        $similarCompanies = Company::whereNull('user_id')
            ->get()
            ->filter(function (Company $company) use ($normalizedUserName) {
                $normalizedCompanyName = $this->normalizeCompanyName($company->nom);

                if ($normalizedCompanyName === '') {
                    return false;
                }

                return str_contains($normalizedUserName, $normalizedCompanyName)
                    || str_contains($normalizedCompanyName, $normalizedUserName);
            })
            ->values();

        if ($similarCompanies->isEmpty()) {
            return null;
        }

        if ($similarCompanies->count() === 1) {
            return $similarCompanies->first();
        }

        return $similarCompanies
            ->sortByDesc(function (Company $company) {
                return Signalement::where('company_id', $company->id)->count();
            })
            ->first();
    }
}
