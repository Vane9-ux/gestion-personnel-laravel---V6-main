<?php

namespace App\Http\Controllers;

use App\Models\Presence;
use App\Models\Employe;
use Illuminate\Http\Request;

class PresenceController extends Controller
{
    public function index(Request $request)
{
    $query = Presence::with('employe')->orderBy('date_presence', 'desc');

    // Si un employé est passé en paramètre (pour afficher ses présences)
    if ($request->has('employe')) {
        $query->where('employe_id', $request->employe);
    }

    $presences = $query->get();
    return view('presences.index', compact('presences'));
}
    public function create()
    {
        $employes = Employe::orderBy('nom')->get();
        return view('presences.create', compact('employes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employe_id' => 'required|exists:employes,id',
            'date_presence' => 'required|date',
            'heure_arrivee' => 'nullable|date_format:H:i',
            'heure_depart' => 'nullable|date_format:H:i',
            'statut' => 'required|string',
        ]);

        Presence::create($request->all());
        return redirect()->route('presences.index')->with('success', 'Présence enregistrée avec succès.');
    }

    public function edit(Presence $presence)
    {
        $employes = Employe::orderBy('nom')->get();
        return view('presences.edit', compact('presence', 'employes'));
    }

    public function update(Request $request, Presence $presence)
    {
        $request->validate([
            'employe_id' => 'required|exists:employes,id',
            'date_presence' => 'required|date',
            'heure_arrivee' => 'nullable|date_format:H:i',
            'heure_depart' => 'nullable|date_format:H:i',
            'statut' => 'required|string',
        ]);

        $presence->update($request->all());
        return redirect()->route('presences.index')->with('success', 'Présence mise à jour avec succès.');
    }

    public function destroy(Presence $presence)
    {
        $presence->delete();
        return redirect()->route('presences.index')->with('success', 'Présence supprimée avec succès.');
    }

    public function pointerArrivee($employe_id)
{
    $employe = Employe::findOrFail($employe_id);
    $date = date('Y-m-d');

    // Vérifie si une présence existe déjà aujourd’hui
    $presence = Presence::where('employe_id', $employe_id)
                        ->where('date_presence', $date)
                        ->first();

    if (!$presence) {
        // Création d’une nouvelle présence
        Presence::create([
            'employe_id' => $employe_id,
            'date_presence' => $date,
            'heure_arrivee' => now()->format('H:i'),
            'statut' => 'Présent',
        ]);

        return back()->with('success', "Heure d’arrivée enregistrée pour $employe->nom");
    }

    return back()->with('info', "L’arrivée de $employe->nom est déjà enregistrée aujourd’hui.");
}

public function pointerDepart($employe_id)
{
    $employe = Employe::findOrFail($employe_id);
    $date = date('Y-m-d');

    $presence = Presence::where('employe_id', $employe_id)
                        ->where('date_presence', $date)
                        ->first();

    if ($presence && !$presence->heure_depart) {
        $presence->update([
            'heure_depart' => now()->format('H:i'),
        ]);

        return back()->with('success', "Heure de départ enregistrée pour $employe->nom");
    }

    return back()->with('info', "Aucune arrivée trouvée pour aujourd’hui ou départ déjà enregistré.");
}

}