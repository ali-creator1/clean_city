<?php

namespace App\Http\Controllers;

use App\Enums\StatutSignalement;
use App\Models\Company;
use App\Models\Personne;
use App\Models\Signalement;
use App\Traits\ResolvesCurrentUser;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    use ResolvesCurrentUser;

    public function index()
    {
        $user = Auth::user();
        $role = $user->role;

        if ($role === 'personne') {
            return $this->personneDashboard();
        }

        if ($role === 'baladiya') {
            return $this->baladiyaDashboard();
        }

        if ($role === 'company') {
            return $this->companyDashboard();
        }

        return redirect('/');
    }

    private function personneDashboard()
    {
        $personne = $this->currentPersonne();
        $baseQuery = Signalement::with('company')->where('personne_id', $personne->id);

        $totalSignalements = (clone $baseQuery)->count();
        $enAttente = (clone $baseQuery)->where('statut', StatutSignalement::EN_ATTENTE)->count();
        $enCours = (clone $baseQuery)->where('statut', StatutSignalement::EN_COURS)->count();
        $termines = (clone $baseQuery)->where('statut', StatutSignalement::TERMINE)->count();
        $assignes = (clone $baseQuery)->where('statut', StatutSignalement::ASSIGNE)->count();
        $recentSignalements = (clone $baseQuery)->latest()->take(5)->get();

        // Chart data
        $chartData = [
            'labels' => ['En attente', 'Assigné', 'En cours', 'Terminé'],
            'data' => [$enAttente, $assignes, $enCours, $termines],
            'colors' => ['#6c757d', '#0dcaf0', '#ffc107', '#198754'],
        ];

        return view('dashboards.personne', compact(
            'totalSignalements', 'enAttente', 'enCours', 'termines', 'assignes',
            'recentSignalements', 'chartData'
        ));
    }

    private function baladiyaDashboard()
    {
        $totalSignalements = Signalement::count();
        $enAttente = Signalement::where('statut', StatutSignalement::EN_ATTENTE)->count();
        $assignes = Signalement::where('statut', StatutSignalement::ASSIGNE)->count();
        $enCours = Signalement::where('statut', StatutSignalement::EN_COURS)->count();
        $termines = Signalement::where('statut', StatutSignalement::TERMINE)->count();
        $recentSignalements = Signalement::with(['personne', 'company'])->latest()->take(5)->get();

        // Chart data - statuts
        $statutChartData = [
            'labels' => ['En attente', 'Assigné', 'En cours', 'Terminé'],
            'data' => [$enAttente, $assignes, $enCours, $termines],
            'colors' => ['#6c757d', '#0dcaf0', '#ffc107', '#198754'],
        ];

        // Chart data - par mois (6 derniers mois)
        $monthlyData = [];
        $monthLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthLabels[] = $date->translatedFormat('M Y');
            $monthlyData[] = Signalement::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
        }

        $monthlyChartData = [
            'labels' => $monthLabels,
            'data' => $monthlyData,
        ];

        // Chart data - par catégorie
        $categories = ['dechets', 'graffiti', 'eclairage', 'voirie', 'autre'];
        $categoryLabels = ['Déchets', 'Graffiti', 'Éclairage', 'Voirie', 'Autre'];
        $categoryData = [];
        foreach ($categories as $cat) {
            $categoryData[] = Signalement::where('categorie', $cat)->count();
        }

        $categoryChartData = [
            'labels' => $categoryLabels,
            'data' => $categoryData,
            'colors' => ['#e74c3c', '#9b59b6', '#f39c12', '#3498db', '#95a5a6'],
        ];

        return view('dashboards.baladiya', compact(
            'totalSignalements', 'enAttente', 'assignes', 'enCours', 'termines',
            'recentSignalements', 'statutChartData', 'monthlyChartData', 'categoryChartData'
        ));
    }

    private function companyDashboard()
    {
        $company = $this->currentCompany();
        $baseQuery = Signalement::with('personne')->where('company_id', $company->id);

        $totalAssignes = (clone $baseQuery)->count();
        $enCours = (clone $baseQuery)->where('statut', StatutSignalement::EN_COURS)->count();
        $termines = (clone $baseQuery)->where('statut', StatutSignalement::TERMINE)->count();
        $assignes = (clone $baseQuery)->where('statut', StatutSignalement::ASSIGNE)->count();
        $recentSignalements = (clone $baseQuery)->latest()->take(5)->get();

        // Chart data
        $chartData = [
            'labels' => ['Assigné', 'En cours', 'Terminé'],
            'data' => [$assignes, $enCours, $termines],
            'colors' => ['#0dcaf0', '#ffc107', '#198754'],
        ];

        return view('dashboards.company', compact(
            'company', 'totalAssignes', 'enCours', 'termines', 'assignes',
            'recentSignalements', 'chartData'
        ));
    }
}