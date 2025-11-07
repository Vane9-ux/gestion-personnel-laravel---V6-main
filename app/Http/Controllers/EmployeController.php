<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use App\Models\Entreprise;
use App\Models\Poste;
use App\Models\Service;
use App\Models\Presence;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class EmployeController extends Controller
{   
    /**
     * Affiche la liste des employés.
     */
    
    public function index()
    {
        $employes = Employe::with(['entreprise', 'service', 'poste'])->get();
        return view('employes.index', compact('employes'));
    }

    /**
     * Affiche le formulaire de création d’un employé.
     */
    public function create()
    {
        $entreprises = Entreprise::all();
        $services = collect();
        $postes = collect();

        return view('employes.create', compact('entreprises', 'services', 'postes'));
    }

    /**
     * Enregistre un nouvel employé.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'prenom' => 'required',
            'nom' => 'required',
            'email' => 'required|email|unique:employes,email',
            'telephone' => 'nullable',
            'adresse' => 'nullable',
            'date_naissance' => 'nullable|date',
            'date_embauche' => 'required|date',
            'entreprise_id' => 'nullable|exists:entreprises,id',
            'service_id' => 'nullable|exists:services,id',
            'poste_id' => 'nullable|exists:postes,id',
        ]);

        // Vérification de cohérence : service ↔ entreprise
        if ($request->service_id) {
            $service = Service::find($request->service_id);
            if ($service && $service->entreprise_id != $request->entreprise_id) {
                return back()
                    ->withErrors(['service_id' => 'Le service sélectionné n’appartient pas à cette entreprise.'])
                    ->withInput();
            }
        }

        // Vérification de cohérence : poste ↔ entreprise
        if ($request->poste_id) {
            $poste = Poste::find($request->poste_id);
            if ($poste && $poste->entreprise_id != $request->entreprise_id) {
                return back()
                    ->withErrors(['poste_id' => 'Le poste sélectionné n’appartient pas à cette entreprise.'])
                    ->withInput();
            }
        }

        // Création de l’employé après validations
        Employe::create($validated);

        return redirect()->route('employes.index')->with('success', 'Employé ajouté avec succès.');
    }

    /**
     * Affiche le formulaire d’édition d’un employé.
     */
    public function edit(Employe $employe)
    {
        $entreprises = Entreprise::all();
        $services = Service::where('entreprise_id', $employe->entreprise_id)->get();
        $postes = Poste::where('entreprise_id', $employe->entreprise_id)->get();

        return view('employes.edit', compact('employe', 'entreprises', 'services', 'postes'));
    }

    /**
     * Met à jour un employé existant.
     */
    public function update(Request $request, Employe $employe)
    {
        $validated = $request->validate([
            'prenom' => 'required',
            'nom' => 'required',
            'email' => 'required|email|unique:employes,email,' . $employe->id,
            'telephone' => 'nullable',
            'adresse' => 'nullable',
            'date_naissance' => 'nullable|date',
            'entreprise_id' => 'nullable|exists:entreprises,id',
            'service_id' => 'nullable|exists:services,id',
            'poste_id' => 'nullable|exists:postes,id',
        ]);

        // Vérifications de cohérence avant mise à jour
        if ($request->service_id) {
            $service = Service::find($request->service_id);
            if ($service && $service->entreprise_id != $request->entreprise_id) {
                return back()
                    ->withErrors(['service_id' => 'Le service sélectionné n’appartient pas à cette entreprise.'])
                    ->withInput();
            }
        }

        if ($request->poste_id) {
            $poste = Poste::find($request->poste_id);
            if ($poste && $poste->entreprise_id != $request->entreprise_id) {
                return back()
                    ->withErrors(['poste_id' => 'Le poste sélectionné n’appartient pas à cette entreprise.'])
                    ->withInput();
            }
        }

        $employe->update($validated);

        return redirect()->route('employes.index')->with('success', 'Employé mis à jour avec succès.');
    }

    /**
     * Supprime un employé.
     */
    public function destroy(Employe $employe)
{
    if ($employe->presence()->count() > 0) {
        return redirect()->back()->with('info', 'Impossible de supprimer cet employé car il possède déjà des présences.');
    }

    $employe->delete();
    return redirect()->route('employes.index')->with('success', 'Employé supprimé avec succès.');
}

    /**
     * Retourne les services d’une entreprise donnée (AJAX).
     */
    public function getServices($entreprise_id)
    {
        return response()->json(Service::where('entreprise_id', $entreprise_id)->get());
    }

    /**
     * Retourne les postes d’une entreprise donnée (AJAX).
     */
    public function getPostes($entreprise_id)
    {
        return response()->json(Poste::where('entreprise_id', $entreprise_id)->get());
    }
}
