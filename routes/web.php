<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AllergeenController;
use App\Http\Controllers\LeverancierController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/allergenen',          [AllergeenController::class, 'index'])->name('allergeen.index');
Route::get('/allergenen/create',   [AllergeenController::class, 'create'])->name('allergeen.create');
Route::post('/allergenen',         [AllergeenController::class, 'store'])->name('allergeen.store');
Route::get('/allergenen/{id}/edit',[AllergeenController::class, 'edit'])->name('allergeen.edit');
Route::put('/allergenen/{id}',     [AllergeenController::class, 'update'])->name('allergeen.update');
Route::delete('/allergenen/{id}',  [AllergeenController::class, 'destroy'])->name('allergeen.destroy');

Route::get('/overzicht-allergenen',          [AllergeenController::class, 'overzicht'])->name('allergeen.overzicht');
Route::get('/allergenen/leverancier/{productId}', [AllergeenController::class, 'leverancierInfo'])->name('allergeen.leverancierInfo');

Route::get('/leveranciers',                                        [LeverancierController::class, 'index'])->name('leverancier.index');
Route::get('/leveranciers/{id}/producten',                         [LeverancierController::class, 'toonProducten'])->name('leverancier.toonProducten');
Route::get('/leveranciers/{leverancierId}/producten/{productId}/levering',  [LeverancierController::class, 'nieuweLevering'])->name('leverancier.nieuweLevering');
Route::post('/leveranciers/{leverancierId}/producten/{productId}/levering', [LeverancierController::class, 'opslaanLevering'])->name('leverancier.opslaanLevering');