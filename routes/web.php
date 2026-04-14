<?php

use App\Http\Controllers\VoitureController;
use Illuminate\Support\Facades\Route;

Route::get('/', [VoitureController::class, 'AfficherListeVoitures']);
Route::get('/voitures', [VoitureController::class, 'AfficherListeVoitures'])->name('voitures.index');
Route::post('/voitures/ajouter', [VoitureController::class, 'AjouterVoiture'])->name('voitures.ajouter');
Route::delete('/voitures/supprimer/{matricule}', [VoitureController::class, 'SupprimerVoiture'])->name('voitures.supprimer');
