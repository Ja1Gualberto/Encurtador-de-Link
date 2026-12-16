<?php

use App\Modules\Link\LinkController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
    
    Route::prefix('link')->as('link.')->controller(LinkController::class)->group(function () {
      
      Route::post('cadastrar', 'cadastrar')->name('cadastrarLink');
      Route::get('listar-links', 'listarLinks')->name('listarLink');
    });
});

require __DIR__.'/settings.php';
