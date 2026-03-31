<?php

namespace App\Http\Controllers;

use App\Models\ProduitMarketing;
use App\Models\Client;
use App\Models\Produit;
use Illuminate\Http\Request;

class ProduitMarketingController extends Controller
{
    // ✅ Liste avec filtres et total
    public function index(Request $request)
    {
        $clients = Client::orderBy('bpr')->get();

        $query = ProduitMarketing::with('client')->orderByDesc('date');

        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('date', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date', '<=', $request->date_fin);
        }

        $totalCout = (clone $query)->sum('cout_total');
        $produitsMarketing = $query->paginate(15)->withQueryString();

        return view('produits-marketing.index', compact('produitsMarketing', 'clients', 'totalCout'));
    }

    // ✅ Formulaire de création
    public function create()
    {
        $clients = Client::orderBy('bpr')->get();
        $produits = Produit::orderBy('code_produit')->get();

        return view('produits-marketing.create', compact('clients', 'produits'));
    }

    // ✅ Enregistrement
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id'     => 'required|exists:clients,id',
            'date'          => 'required|date',
            'code_produit'  => 'required|string',
            'designation'   => 'required|string',
            'quantite'      => 'required|numeric|min:0',
            'cout_pmp'      => 'required|string', // on valide comme string car c'est une virgule
        ]);

        // Conversion des nombres français (ex : 1200,50 → 1200.50)
        $quantite = floatval(str_replace(',', '.', $validated['quantite']));
        $cout_pmp = floatval(str_replace(',', '.', $validated['cout_pmp']));

        $validated['quantite'] = $quantite;
        $validated['cout_pmp'] = $cout_pmp;
        $validated['cout_total'] = $quantite * $cout_pmp;

        ProduitMarketing::create($validated);

        return redirect()->route('produits-marketing.index')
                         ->with('success', 'Produit marketing ajouté avec succès.');
    }

    // ✅ Détail
    public function show(ProduitMarketing $produitMarketing)
    {
        $produitMarketing->load('client');
        return view('produits-marketing.show', compact('produitMarketing'));
    }

    // ✅ Formulaire d'édition
    public function edit(ProduitMarketing $produitMarketing)
    {
        $clients = Client::orderBy('bpr')->get();
        $produits = Produit::orderBy('code_produit')->get();

        return view('produits-marketing.edit', compact('produitMarketing', 'clients', 'produits'));
    }

    // ✅ Mise à jour
    public function update(Request $request, ProduitMarketing $produitMarketing)
    {
        $validated = $request->validate([
            'client_id'     => 'required|exists:clients,id',
            'date'          => 'required|date',
            'code_produit'  => 'required|string',
            'designation'   => 'required|string',
            'quantite'      => 'required|string',
            'cout_pmp'      => 'required|string',
        ]);

        $quantite = floatval(str_replace(',', '.', $validated['quantite']));
        $cout_pmp = floatval(str_replace(',', '.', $validated['cout_pmp']));

        $validated['quantite'] = $quantite;
        $validated['cout_pmp'] = $cout_pmp;
        $validated['cout_total'] = $quantite * $cout_pmp;

        $produitMarketing->update($validated);

        return redirect()->route('produits-marketing.index')
                         ->with('success', 'Produit marketing mis à jour avec succès.');
    }

    // ✅ Suppression
    public function destroy(ProduitMarketing $produitMarketing)
    {
        $produitMarketing->delete();

        return redirect()->route('produits-marketing.index')
                         ->with('success', 'Produit marketing supprimé.');
    }
}
