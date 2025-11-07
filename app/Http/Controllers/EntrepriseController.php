<?php

namespace App\Http\Controllers;

use App\Models\Entreprise;
use Illuminate\Http\Request;

class EntrepriseController extends Controller
{
    public function index()
    {
        $entreprises = Entreprise::all();
        return view('entreprises.index', compact('entreprises'));
    }

    public function create()
    {
        return view('entreprises.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required',
            'email' => 'nullable|email',
            'telephone' => 'nullable',
            'adresse' => 'nullable',
        ]);

        Entreprise::create($validated);

        return redirect()->route('entreprises.index')->with('success', 'Entreprise ajoutée avec succès.');
    }
    public function edit(Entreprise $entreprise)
{
    return view('entreprises.edit', compact('entreprise'));
}

public function update(Request $request, Entreprise $entreprise)
{
    $validated = $request->validate([
        'nom' => 'required',
        'email' => 'nullable|email',
        'telephone' => 'nullable',
        'adresse' => 'nullable',
    ]);

    $entreprise->update($validated);

    return redirect()->route('entreprises.index')->with('success', 'Entreprise mise à jour avec succès.');
}

public function destroy(Entreprise $entreprise)
{
    $entreprise->delete();
    return redirect()->route('entreprises.index')->with('success', 'Entreprise supprimée avec succès.');
}
}