<?php

namespace App\Http\Controllers;

use App\Enums\StatutSignalement;
use App\Models\Company;
use App\Models\Signalement;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BaladiyaController extends Controller
{
    public function signalements(Request $request)
    {
        $query = Signalement::with(['personne', 'company'])->latest();

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Category filter
        if ($request->filled('categorie')) {
            $query->where('categorie', $request->categorie);
        }

        // Priority filter
        if ($request->filled('priorite')) {
            $query->where('priorite', $request->priorite);
        }

        // Company filter
        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        $signalements = $query->paginate(15)->withQueryString();
        $companies = Company::orderBy('nom')->get();

        return view('baladiyas.signalements', compact('signalements', 'companies'));
    }

    public function assignerCompany(Request $request, Signalement $signalement)
    {
        $request->validate([
            'company_id' => [
                'required',
                Rule::exists('companies', 'id'),
            ],
        ]);

        $company = Company::findOrFail($request->company_id);

        $signalement->update([
            'company_id' => $company->id,
            'statut' => StatutSignalement::ASSIGNE->value,
        ]);

        return redirect()
            ->route('baladiyas.signalements')
            ->with('success', 'Signalement assigné à ' . $company->nom . ' avec succès.');
    }

    public function destroySignalement(Signalement $signalement)
    {
        $signalement->delete();

        return redirect()
            ->route('baladiyas.signalements')
            ->with('success', 'Signalement supprimé avec succès.');
    }
}