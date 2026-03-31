<?php

namespace App\Http\Controllers;

use App\Models\Echantillon;
use App\Models\Client;
use App\Models\Produit;
use Illuminate\Http\Request;

class EchantillonController extends Controller
{
    // ✅ Liste filtrée + total montant_htva
    public function index(Request $request)
    {
        $query = Echantillon::with('client')->orderByDesc('date');

        // Filtrage par BPR
        if ($request->filled('bpr')) {
            $query->whereHas('client', function ($q) use ($request) {
                $q->where('bpr', 'like', '%' . $request->bpr . '%');
            });
        }

        // Filtrage par dates
        if ($request->filled('date_debut')) {
            $query->whereDate('date', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date', '<=', $request->date_fin);
        }

        // Total HTVA filtré
        $totalMontant = (clone $query)->sum('montant_htva');

        // Pagination
        $echantillons = $query->paginate(15)->withQueryString();

        return view('echantillons.index', compact('echantillons', 'totalMontant'));
    }

    // ✅ Formulaire de création
    public function create()
    {
        $clients = Client::orderBy('bpr')->get();
        $produits = Produit::orderBy('code_produit')->get();

        return view('echantillons.create', compact('clients', 'produits'));
    }

    // ✅ Stockage
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'code_produit' => 'required|exists:produits,code_produit',
            'designation' => 'required|string|max:255',
            'date' => 'required|date',
            'quantite' => 'required|numeric|min:0',
            'prix_unitaire' => 'required|numeric|min:0',
        ]);

        $validated['montant_htva'] = $validated['quantite'] * $validated['prix_unitaire'];

        Echantillon::create($validated);

        return redirect()->route('echantillons.index')->with('success', 'Échantillon ajouté avec succès.');
    }

    // ✅ Détail
    public function show(Echantillon $echantillon)
    {
        $echantillon->load('client');
        return view('echantillons.show', compact('echantillon'));
    }

    // ✅ Édition
    public function edit(Echantillon $echantillon)
    {
        $clients = Client::orderBy('bpr')->get();
        $produits = Produit::orderBy('code_produit')->get();

        return view('echantillons.edit', compact('echantillon', 'clients', 'produits'));
    }

    // ✅ Mise à jour
    public function update(Request $request, Echantillon $echantillon)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'code_produit' => 'required|exists:produits,code_produit',
            'designation' => 'required|string|max:255',
            'date' => 'required|date',
            'quantite' => 'required|numeric|min:0',
            'prix_unitaire' => 'required|numeric|min:0',
        ]);

        $validated['montant_htva'] = $validated['quantite'] * $validated['prix_unitaire'];

        $echantillon->update($validated);

        return redirect()->route('echantillons.index')->with('success', 'Échantillon modifié avec succès.');
    }

    // ✅ Suppression
    public function destroy(Echantillon $echantillon)
    {
        $echantillon->delete();

        return redirect()->route('echantillons.index')->with('success', 'Échantillon supprimé avec succès.');
    }
}
