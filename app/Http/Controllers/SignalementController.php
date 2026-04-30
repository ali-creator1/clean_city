<?php

namespace App\Http\Controllers;

use App\Enums\StatutSignalement;
use App\Http\Requests\StoreSignalementRequest;
use App\Http\Requests\UpdateSignalementRequest;
use App\Models\Signalement;
use App\Traits\ResolvesCurrentUser;
use Illuminate\Support\Facades\Storage;

class SignalementController extends Controller
{
    use ResolvesCurrentUser;

    public function index()
    {
        $personne = $this->currentPersonne();
        $signalements = Signalement::with(['personne', 'company'])
            ->where('personne_id', $personne->id)
            ->latest()
            ->paginate(10);

        return view('signalements.index', compact('signalements'));
    }

    public function create()
    {
        return view('signalements.create');
    }

    public function store(StoreSignalementRequest $request)
    {
        $personne = $this->currentPersonne();
        $data = $request->only(['description', 'location', 'categorie', 'priorite']);
        $data['personne_id'] = $personne->id;
        $data['statut'] = StatutSignalement::EN_ATTENTE->value;

        if ($request->hasFile('photo')) {
            $image = $request->file('photo');
            $filename = time() . '_' . $image->getClientOriginalName();
            $image->storeAs('signalements', $filename, 'public');
            $data['photo'] = $filename;
        }

        Signalement::create($data);

        return redirect()->route('signalements.index')->with('success', 'Signalement ajouté avec succès.');
    }

    public function edit(Signalement $signalement)
    {
        $personne = $this->currentPersonne();
        abort_unless((int) $signalement->personne_id === (int) $personne->id, 403);

        return view('signalements.edit', compact('signalement'));
    }

    public function update(UpdateSignalementRequest $request, Signalement $signalement)
    {
        $personne = $this->currentPersonne();
        abort_unless((int) $signalement->personne_id === (int) $personne->id, 403);

        $data = $request->only(['description', 'location', 'categorie', 'priorite']);

        if ($request->hasFile('photo')) {
            if ($signalement->photo) {
                Storage::delete('public/signalements/' . $signalement->photo);
            }
            $image = $request->file('photo');
            $filename = time() . '_' . $image->getClientOriginalName();
            $image->storeAs('signalements', $filename, 'public');
            $data['photo'] = $filename;
        }

        $signalement->update($data);

        return redirect()->route('signalements.index')->with('success', 'Signalement mis à jour avec succès.');
    }

    public function destroy(Signalement $signalement)
    {
        $personne = $this->currentPersonne();
        abort_unless((int) $signalement->personne_id === (int) $personne->id, 403);

        if ($signalement->photo) {
            Storage::delete('public/signalements/' . $signalement->photo);
        }

        $signalement->delete();

        return redirect()->route('signalements.index')->with('success', 'Signalement supprimé avec succès.');
    }
}
