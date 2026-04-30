<?php

namespace App\Http\Controllers;

use App\Enums\StatutSignalement;
use App\Models\Company;
use App\Models\Signalement;
use App\Traits\ResolvesCurrentUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanyController extends Controller
{
    use ResolvesCurrentUser;

    public function index()
    {
        $companies = Company::whereNotNull('user_id')
            ->whereHas('user', function ($query) {
                $query->where('role', 'company');
            })
            ->orderBy('nom')
            ->get();

        return view('companies.index', compact('companies'));
    }

    public function create()
    {
        return view('companies.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|min:2|max:100',
            'adresse' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:20',
        ]);

        Company::create($request->all());

        return redirect()->route('companies.index')->with('success', 'Entreprise ajoutée avec succès.');
    }

    public function edit(Company $company)
    {
        return view('companies.edit', compact('company'));
    }

    public function update(Request $request, Company $company)
    {
        $request->validate([
            'nom' => 'required|string|min:2|max:100',
            'adresse' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:20',
        ]);

        $company->update($request->all());

        return redirect()->route('companies.index')->with('success', 'Entreprise mise à jour avec succès.');
    }

    public function destroy(Company $company)
    {
        $company->delete();

        return redirect()->route('companies.index')->with('success', 'Entreprise supprimée avec succès.');
    }

    public function signalements(Company $company)
    {
        $currentCompany = $this->currentCompany();
        abort_unless($company->id === $currentCompany->id, 403);

        $signalements = $company->signalements()->with('personne')->latest()->get();
        return view('companies.signalements', compact('company', 'signalements'));
    }

    public function changerStatut(Request $request, Signalement $signalement)
    {
        $request->validate([
            'statut' => 'required|in:en cours,terminé',
        ]);

        $company = $this->currentCompany();
        abort_unless((int) $signalement->company_id === (int) $company->id, 403);

        $signalement->update(['statut' => $request->statut]);

        return redirect()->route('companies.signalements', $company->id)->with('success', 'Statut mis à jour avec succès.');
    }
}