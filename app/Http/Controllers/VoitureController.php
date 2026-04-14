<?php

namespace App\Http\Controllers;

use App\Models\Voiture;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VoitureController extends Controller
{
    public function AfficherListeVoitures(): View
    {
        $voitures = Voiture::orderBy('marque')->get();

        return view('voiture.index', [
            'voitures' => $voitures,
        ]);
    }

    public function AjouterVoiture(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'matricule' => 'required|string|max:255|unique:voiture,matricule',
            'marque' => 'required|string|max:255',
            'modele' => 'required|string|max:255',
            'couleur' => 'required|string|max:255',
            'annee' => 'required|integer|min:1900|max:2099',
        ]);

        Voiture::create($data);

        return redirect()->action([self::class, 'AfficherListeVoitures'])
            ->with('success', 'Voiture ajoutée avec succès.');
    }

    public function SupprimerVoiture($matricule): RedirectResponse
    {
        $voiture = Voiture::findOrFail($matricule);
        $voiture->delete();

        return redirect()->action([self::class, 'AfficherListeVoitures'])
            ->with('success', 'Voiture supprimée avec succès.');
    }
}
