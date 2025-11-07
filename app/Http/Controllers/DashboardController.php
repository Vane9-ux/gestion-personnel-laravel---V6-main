<?php

namespace App\Http\Controllers;

use App\Models\Entreprise;
use App\Models\Employe;
use App\Models\Gestionnaire;
use App\Models\Poste;
use App\Models\Service;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $nbEntreprises = Entreprise::count();
        $nbEmployes = Employe::count();
        $nbGestionnaires = Gestionnaire::count();
        $nbServices = Service::count();
        $nbPostes = Poste::count();
        return view('dashboard.index', compact('nbEntreprises', 'nbEmployes', 'nbGestionnaires','nbServices','nbPostes'));
    }
}