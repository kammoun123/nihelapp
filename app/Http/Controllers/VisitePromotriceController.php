<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\VisitePromotrice;
use Illuminate\Http\Request;

class VisitePromotriceController extends Controller
{
    public function index(Request $request)
    {
        $query = VisitePromotrice::with('client');

        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        if ($request->filled('date_debut') && $request->filled('date_fin')) {
            $query->whereBetween('date', [$request->date_debut, $request->date_fin]);
        }

        $visites = $query->latest()->paginate(10);
        $clients = Client::all();

        return view('visite_promotrice.index', compact('visites', 'clients'));
    }

    public function create()
    {
        $clients = Client::all();
        return view('visite_promotrice.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'code_promotrice' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'client_id' => 'required|exists:clients,id',
            'heures' => 'required|numeric',
            'tarif' => 'required|numeric',
        ]);

        $total = $request->heures * $request->tarif;

        VisitePromotrice::create([
            'date' => $request->date,
            'code_promotrice' => $request->code_promotrice,
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'client_id' => $request->client_id,
            'heures' => $request->heures,
            'tarif' => $request->tarif,
            'total' => $total,
        ]);

        return redirect()->route('visite-promotrice.index')->with('success', 'Visite ajoutée avec succès.');
    }

    public function show($id)
    {
        $visite = VisitePromotrice::with('client')->findOrFail($id);
        return view('visite_promotrice.show', compact('visite'));
    }

    public function edit($id)
    {
        $visite = VisitePromotrice::findOrFail($id);
        $clients = Client::all();
        return view('visite_promotrice.edit', compact('visite', 'clients'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'date' => 'required|date',
            'code_promotrice' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'client_id' => 'required|exists:clients,id',
            'heures' => 'required|numeric',
            'tarif' => 'required|numeric',
        ]);

        $visite = VisitePromotrice::findOrFail($id);

        $visite->update([
            'date' => $request->date,
            'code_promotrice' => $request->code_promotrice,
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'client_id' => $request->client_id,
            'heures' => $request->heures,
            'tarif' => $request->tarif,
            'total' => $request->heures * $request->tarif,
        ]);

        return redirect()->route('visite-promotrice.index')->with('success', 'Visite mise à jour avec succès.');
    }

    public function destroy($id)
    {
        VisitePromotrice::destroy($id);
        return redirect()->route('visite-promotrice.index')->with('success', 'Visite supprimée avec succès.');
    }
}
