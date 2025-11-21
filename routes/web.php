<?php

use App\Http\Controllers\LoginController;

  use App\Http\Controllers\VenteController;

use App\Http\Controllers\ProduitController;
use App\Http\Controllers\AdminController;

Route::get('/', [LoginController::class, 'login']);

Route::post('/', [LoginController::class, 'login']);
Route::get('/login', [LoginController::class, 'users']);
Route::post('/login', [LoginController::class, 'users']);
Route::post('/logout', [LoginController::class, 'logout']);

// Dashboards protégés
Route::get('/admin/dashboard', function () {
    return view('dashboards.admin');
});

Route::get('/manager/dashboard', function () {
    return view('dashboards.manager');
});



Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');


Route::get('/caisse/dashboard', function () {
    return view('dashboards.caisse');
});




    Route::get('/admin/users', [AdminController::class, 'listUsers'])->name('admin.users');
    Route::get('/admin/users/create', [AdminController::class, 'createUserForm'])->name('admin.users.create');
    Route::post('/admin/users', [AdminController::class, 'storeUser'])->name('admin.users.store');

    Route::get('/admin/achats', [AdminController::class, 'listAchats'])->name('admin.achats');
    Route::get('/admin/achats/create', [AdminController::class, 'createAchatForm'])->name('admin.achats.create');
    Route::post('/admin/achats', [AdminController::class, 'index'])->name('admin.achats.index');


  


    Route::get('/admin/vente/index', [VenteController::class, 'index'])->name('admin.vente.index');
    Route::post('/admin/vente', [VenteController::class, 'index'])->name('admin.vente.index');



    

// Page affichage produits
Route::get('/produits', [ProduitController::class, 'index'])->name('produits.index');

// Ajouter un produit (si nécessaire)
Route::post('/produits', [ProduitController::class, 'store'])->name('produits.store');





