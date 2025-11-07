<?php

namespace App\Http\Controllers;

use App\Models\Poste;
use App\Models\Entreprise;
use Illuminate\Http\Request;

class PosteController extends Controller
{
    // 🟢 Liste des postes
    public function index()
    {
        $postes = Poste::with('entreprise')->get();
        return view('postes.index', compact('postes'));
    }

    // 🟢 Formulaire de création
    public function create()
    {
        $entreprises = Entreprise::all();
        return view('postes.create', compact('entreprises'));
    }

    // 🟢 Enregistrement d’un nouveau poste
    public function store(Request $request)
    {
        $request->validate([
            'intitule' => 'required|string|max:255',
            'entreprise_id' => 'required|exists:entreprises,id',
            'description' => 'nullable|string',
        ]);

        Poste::create($request->all());

        return redirect()->route('postes.index')->with('success', 'Poste ajouté avec succès.');
    }

    // 🟢 Formulaire d’édition
    public function edit(Poste $poste)
    {
        $entreprises = Entreprise::all();
        return view('postes.edit', compact('poste', 'entreprises'));
    }

    // 🟢 Mise à jour
    public function update(Request $request, Poste $poste)
    {
        $request->validate([
            'intitule' => 'required|string|max:255',
            'entreprise_id' => 'required|exists:entreprises,id',
            'description' => 'nullable|string',
        ]);

        $poste->update($request->all());

        return redirect()->route('postes.index')->with('success', 'Poste modifié avec succès.');
    }

    // 🟢 Suppression
    public function destroy(Poste $poste)
    {
        $poste->delete();
        return redirect()->route('postes.index')->with('success', 'Poste supprimé avec succès.');
    }
}