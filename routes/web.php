<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\VisiteMerchController;
use App\Http\Controllers\VisitePromotriceController;
use App\Http\Controllers\EchantillonController;
use App\Http\Controllers\ProduitMarketingController;
use App\Http\Controllers\ProduitController;

use App\Http\Controllers\SyntheseController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Routes Clients (resource)
    Route::resource('clients', ClientController::class);

// Routes Factures
Route::get('/factures', [FactureController::class, 'index'])->name('factures.index');
Route::get('/factures/create', [FactureController::class, 'create'])->name('factures.create');
Route::post('/factures', [FactureController::class, 'store'])->name('factures.store');
Route::get('/factures/{facture}', [FactureController::class, 'show'])->name('factures.show');
Route::get('/factures/{facture}/edit', [FactureController::class, 'edit'])->name('factures.edit');
Route::put('/factures/{facture}', [FactureController::class, 'update'])->name('factures.update');
Route::delete('/factures/{facture}', [FactureController::class, 'destroy'])->name('factures.destroy');

// Routes Visite Merch
Route::get('visite-merch', [VisiteMerchController::class, 'index'])->name('visite-merch.index');
Route::get('visite-merch/create', [VisiteMerchController::class, 'create'])->name('visite-merch.create');
Route::post('visite-merch', [VisiteMerchController::class, 'store'])->name('visite-merch.store');
Route::get('visite-merch/{visiteMerch}', [VisiteMerchController::class, 'show'])->name('visite-merch.show');
Route::get('visite-merch/{visiteMerch}/edit', [VisiteMerchController::class, 'edit'])->name('visite-merch.edit');
Route::put('visite-merch/{visiteMerch}', [VisiteMerchController::class, 'update'])->name('visite-merch.update');
Route::delete('visite-merch/{visiteMerch}', [VisiteMerchController::class, 'destroy'])->name('visite-merch.destroy');

// Routes Visite Promotrice
Route::get('visite-promotrice', [VisitePromotriceController::class, 'index'])->name('visite-promotrice.index');
Route::get('visite-promotrice/create', [VisitePromotriceController::class, 'create'])->name('visite-promotrice.create');
Route::post('visite-promotrice', [VisitePromotriceController::class, 'store'])->name('visite-promotrice.store');
Route::get('visite-promotrice/{visitePromotrice}', [VisitePromotriceController::class, 'show'])->name('visite-promotrice.show');
Route::get('visite-promotrice/{visitePromotrice}/edit', [VisitePromotriceController::class, 'edit'])->name('visite-promotrice.edit');
Route::put('visite-promotrice/{visitePromotrice}', [VisitePromotriceController::class, 'update'])->name('visite-promotrice.update');
Route::delete('visite-promotrice/{visitePromotrice}', [VisitePromotriceController::class, 'destroy'])->name('visite-promotrice.destroy');

// Routes Echantillons (tu peux aussi utiliser resource pour simplifier)
Route::get('echantillons', [EchantillonController::class, 'index'])->name('echantillons.index');
Route::get('echantillons/create', [EchantillonController::class, 'create'])->name('echantillons.create');
Route::post('echantillons', [EchantillonController::class, 'store'])->name('echantillons.store');
Route::get('echantillons/{echantillon}', [EchantillonController::class, 'show'])->name('echantillons.show');
Route::get('echantillons/{echantillon}/edit', [EchantillonController::class, 'edit'])->name('echantillons.edit');
Route::put('echantillons/{echantillon}', [EchantillonController::class, 'update'])->name('echantillons.update');
Route::delete('echantillons/{echantillon}', [EchantillonController::class, 'destroy'])->name('echantillons.destroy');

// Ou version simplifiée :
// Route::resource('echantillons', EchantillonController::class);

// Routes Produits Marketing
Route::get('/produits-marketing', [ProduitMarketingController::class, 'index'])->name('produits-marketing.index');
Route::get('/produits-marketing/create', [ProduitMarketingController::class, 'create'])->name('produits-marketing.create');
Route::post('/produits-marketing', [ProduitMarketingController::class, 'store'])->name('produits-marketing.store');
Route::get('/produits-marketing/{produitMarketing}', [ProduitMarketingController::class, 'show'])->name('produits-marketing.show');
Route::get('/produits-marketing/{produitMarketing}/edit', [ProduitMarketingController::class, 'edit'])->name('produits-marketing.edit');
Route::put('/produits-marketing/{produitMarketing}', [ProduitMarketingController::class, 'update'])->name('produits-marketing.update');
Route::delete('/produits-marketing/{produitMarketing}', [ProduitMarketingController::class, 'destroy'])->name('produits-marketing.destroy');

// Synthese


// Produits
Route::resource('produits', ProduitController::class);


    Route::get('/synthese', [SyntheseController::class, 'index'])->name('synthese.index');
});