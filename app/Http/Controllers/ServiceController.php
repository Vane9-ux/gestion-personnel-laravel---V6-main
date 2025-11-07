<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Entreprise;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::with('entreprise')->get();
        return view('services.index', compact('services'));
    }

    public function create()
    {
        $entreprises = Entreprise::all();
        return view('services.create', compact('entreprises'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'entreprise_id' => 'required|exists:entreprises,id',
        ]);

        Service::create($request->all());
        return redirect()->route('services.index')->with('success', 'Service ajouté avec succès.');
    }

    public function edit(Service $service)
    {
        $entreprises = Entreprise::all();
        return view('services.edit', compact('service', 'entreprises'));
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'entreprise_id' => 'required|exists:entreprises,id',
        ]);

        $service->update($request->all());
        return redirect()->route('services.index')->with('success', 'Service mis à jour avec succès.');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('services.index')->with('success', 'Service supprimé.');
    }
}