<?php

namespace App\Http\Controllers;

use App\Models\Gestionnaire;
use Illuminate\Http\Request;

class GestionnaireController extends Controller
{
    public function index()
    {
        $gestionnaires = Gestionnaire::all();
        return view('gestionnaires.index', compact('gestionnaires'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'prenom' => 'required',
            'nom' => 'required',
            'email' => 'required|email|unique:gestionnaires',
            'date_embauche' => 'required|date'
        ]);

        Gestionnaire::create($request->all());

        return redirect()->back()->with('success', 'Gestionnaire ajouté avec succès !');
    }
}
