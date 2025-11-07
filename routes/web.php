<?php
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\EntrepriseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GestionnaireController;
use App\Http\Controllers\PresenceController;
use App\Http\Controllers\ServiceController;

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
Route::resource('employes', EmployeController::class);
Route::resource('gestionnaires', GestionnaireController::class);
Route::resource('entreprises', EntrepriseController::class);
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::resource('services', ServiceController::class);
Route::get('/entreprises/{id}/services', [App\Http\Controllers\EmployeController::class, 'getServices']);
Route::resource('postes', App\Http\Controllers\PosteController::class);
Route::get('/entreprises/{id}/postes', [App\Http\Controllers\EmployeController::class, 'getPostes']);
Route::resource('presences', PresenceController::class);
// Pointer arrivée
Route::post('/presences/pointer-arrivee/{employe}', [App\Http\Controllers\PresenceController::class, 'pointerArrivee'])->name('presences.pointer.arrivee');

// Pointer départ
Route::post('/presences/pointer-depart/{employe}', [App\Http\Controllers\PresenceController::class, 'pointerDepart'])->name('presences.pointer.depart');
});

require __DIR__.'/auth.php';
