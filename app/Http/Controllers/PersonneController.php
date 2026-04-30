<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personne;

class PersonneController extends Controller
{
    public function index()
    {
        $personnes = Personne::all();
        return view('personnes.index', compact('personnes'));
    }

    public function create()
    {
        return view('personnes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|min:2|max:100',
            'email' => 'required|email|unique:personnes,email',
            'telephone' => 'nullable|string|max:20',
        ]);

        Personne::create($request->all());

        return redirect()->route('personnes.index');
    }

    public function edit(Personne $personne)
    {
        return view('personnes.edit', compact('personne'));
    }

    public function update(Request $request, Personne $personne)
    {
        $request->validate([
            'nom' => 'required|string|min:2|max:100',
            'email' => 'required|email|unique:personnes,email,' . $personne->id,
            'telephone' => 'nullable|string|max:20',
        ]);

        $personne->update($request->all());

        return redirect()->route('personnes.index');
    }

    public function destroy(Personne $personne)
    {
        $personne->delete();

        return redirect()->route('personnes.index');
    }
}
