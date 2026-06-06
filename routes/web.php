<?php
use App\Http\Controllers\HotelController;
use App\Http\Controllers\ChambreController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\AvisController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
 
// ── Accueil ─────────────────────────────────────────────
Route::get('/', function () { return view('home'); })->name('home');
 
// ── Hôtels public ───────────────────────────────────────
Route::get('/hotels',        [HotelController::class, 'index'])->name('hotels.index');
Route::get('/hotels/{hotel}',[HotelController::class, 'show']) ->name('hotels.show');
 
// ── Auth requis (client) ────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {
 
    // Réservations
    Route::get('/reservations',                     [ReservationController::class, 'index'])  ->name('reservations.index');
    Route::get('/chambres/{chambre}/reserver',      [ReservationController::class, 'create']) ->name('reservations.create');
    Route::post('/reservations',                    [ReservationController::class, 'store'])  ->name('reservations.store');
    Route::delete('/reservations/{reservation}',    [ReservationController::class, 'destroy'])->name('reservations.destroy');
 
    // Paiements
    Route::post('/paiements/{reservation}', [PaiementController::class, 'store'])->name('paiements.store');
    Route::get('/paiements/{reservation}',  [PaiementController::class, 'create'])->name('paiements.create');
    Route::delete('/paiements/{paiement}', [PaiementController::class, 'destroy'])->name('paiements.destroy');

 
    // Avis
    Route::post('/hotels/{hotel}/avis',   [AvisController::class, 'store'])  ->name('avis.store');
    Route::delete('/avis/{avis}',         [AvisController::class, 'destroy'])->name('avis.destroy');
});
 
// ── Admin ────────────────────────────────────────────────
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard',    [AdminController::class, 'dashboard'])   ->name('dashboard');
    Route::get('/reservations', [AdminController::class, 'reservations'])->name('reservations');
    Route::get('/reservations/{reservation}', [AdminController::class, 'showReservation'])->name('reservations.show');
    Route::get('/clients',      [AdminController::class, 'clients'])     ->name('clients');
    Route::get('/clients/{client}', [AdminController::class, 'showClient'])->name('clients.show');
    
    // Paiements
    Route::get('/paiements', [AdminController::class, 'paiements'])->name('paiements.index');
    Route::get('/paiements/{paiement}', [AdminController::class, 'showPaiement'])->name('paiements.show');
    Route::put('/paiements/{paiement}', [AdminController::class, 'updatePaiement'])->name('paiements.update');
    
    // Avis
    Route::get('/avis', [AdminController::class, 'avis'])->name('avis.index');
    Route::delete('/avis/{avis}', [AdminController::class, 'deleteAvis'])->name('avis.delete');

    // CRUD Hôtels
    Route::get('/hotels',                [HotelController::class, 'adminIndex'])->name('hotels.index');
    Route::get('/hotels/create',         [HotelController::class, 'create'])    ->name('hotels.create');
    Route::post('/hotels',               [HotelController::class, 'store'])     ->name('hotels.store');
    Route::get('/hotels/{hotel}/edit',   [HotelController::class, 'edit'])      ->name('hotels.edit');
    Route::put('/hotels/{hotel}',        [HotelController::class, 'update'])    ->name('hotels.update');
    Route::delete('/hotels/{hotel}',     [HotelController::class, 'destroy'])   ->name('hotels.destroy');

    // CRUD Chambres (imbriqué sous hotels)
    Route::get('/hotels/{hotel}/chambres',                   [ChambreController::class, 'index'])  ->name('hotels.chambres.index');
    Route::get('/hotels/{hotel}/chambres/create',            [ChambreController::class, 'create']) ->name('hotels.chambres.create');
    Route::post('/hotels/{hotel}/chambres',                  [ChambreController::class, 'store'])  ->name('hotels.chambres.store');
    Route::get('/hotels/{hotel}/chambres/{chambre}/edit',    [ChambreController::class, 'edit'])   ->name('hotels.chambres.edit');
    Route::put('/hotels/{hotel}/chambres/{chambre}',         [ChambreController::class, 'update']) ->name('hotels.chambres.update');
    Route::delete('/hotels/{hotel}/chambres/{chambre}',      [ChambreController::class, 'destroy'])->name('hotels.chambres.destroy');
});
 
require __DIR__.'/auth.php';
