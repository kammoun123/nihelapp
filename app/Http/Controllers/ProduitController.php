<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProduitController extends Controller
{
    // Affiche la liste des produits
    public function index()
    {
        $produits = Produit::orderByDesc('id')->paginate(15);
        return view('produits.index', compact('produits'));
    }

    // Affiche le formulaire de création
    public function create()
    {
        return view('produits.create');
    }

    // Enregistre un nouveau produit
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code_produit'  => ['required', 'string', 'max:100', Rule::unique('produits')],
            'designation'   => ['required', 'string', 'max:255'],
            'prix_unitaire' => ['required', 'numeric', 'min:0'],
            'cout_pmp'      => ['required', 'numeric', 'min:0'],
            'code_barre'    => ['nullable', 'string', 'max:100', Rule::unique('produits')],
        ]);

        Produit::create($validated);

        return redirect()->route('produits.index')->with('success', 'Produit ajouté avec succès.');
    }

    // Affiche un produit spécifique
    public function show(Produit $produit)
    {
        return view('produits.show', compact('produit'));
    }

    // Affiche le formulaire d'édition
    public function edit(Produit $produit)
    {
        return view('produits.edit', compact('produit'));
    }

    // Met à jour un produit
    public function update(Request $request, Produit $produit)
    {
        $validated = $request->validate([
            'code_produit'  => ['required', 'string', 'max:100', Rule::unique('produits')->ignore($produit->id)],
            'designation'   => ['required', 'string', 'max:255'],
            'prix_unitaire' => ['required', 'numeric', 'min:0'],
            'cout_pmp'      => ['required', 'numeric', 'min:0'],
            'code_barre'    => ['nullable', 'string', 'max:100', Rule::unique('produits')->ignore($produit->id)],
        ]);

        $produit->update($validated);

        return redirect()->route('produits.index')->with('success', 'Produit mis à jour avec succès.');
    }

    // Supprime un produit
    public function destroy(Produit $produit)
    {
        $produit->delete();
        return redirect()->route('produits.index')->with('success', 'Produit supprimé avec succès.');
    }
}
