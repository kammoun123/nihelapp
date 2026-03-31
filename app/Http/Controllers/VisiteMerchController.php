<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\VisiteMerch;
use Illuminate\Http\Request;

class VisiteMerchController extends Controller
{
    public function index(Request $request)
    {
        $clients = Client::orderBy('bpr')->get();

        $visitesQuery = VisiteMerch::with('client');

        if ($request->filled('client_id')) {
            $visitesQuery->where('client_id', $request->client_id);
        }

        if ($request->filled('date_debut')) {
            $visitesQuery->whereDate('date', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $visitesQuery->whereDate('date', '<=', $request->date_fin);
        }

        $visites = $visitesQuery->orderBy('date', 'desc')->get();

        $totalGeneral = $visites->reduce(function ($carry, $item) {
            return $carry + ($item->heures * $item->tarif);
        }, 0);

        return view('visite_merch.index', compact('visites', 'clients', 'totalGeneral'));
    }

    public function create()
    {
        $clients = Client::orderBy('bpr')->get();
        return view('visite_merch.create', compact('clients'));
    }

    public function store(Request $request)
    {
        // Remplace ',' par '.' avant validation
        $request->merge([
            'heures' => str_replace(',', '.', $request->heures),
            'tarif'  => str_replace(',', '.', $request->tarif),
        ]);

        $validated = $request->validate([
            'client_id'   => 'required|exists:clients,id',
            'date'        => 'required|date',
            'code_merch'  => 'required|string|max:255',
            'nom'         => 'required|string|max:255',
            'prenom'      => 'required|string|max:255',
            'cin'         => 'required|string|max:50',
            'telephone'   => 'required|string|max:50',
            'heures'      => 'required|numeric|min:0',
            'tarif'       => 'required|numeric|min:0',
        ]);

        $heures = floatval($validated['heures']);
        $tarif = floatval($validated['tarif']);
        $total = $heures * $tarif;

        VisiteMerch::create(array_merge($validated, [
            'heures' => $heures,
            'tarif'  => $tarif,
            'total'  => $total,
        ]));

        return redirect()->route('visite-merch.index')->with('success', 'Visite merch enregistrée avec succès.');
    }

    public function show(VisiteMerch $visiteMerch)
    {
        return view('visite_merch.show', compact('visiteMerch'));
    }

    public function edit(VisiteMerch $visiteMerch)
    {
        $clients = Client::orderBy('bpr')->get();
        return view('visite_merch.edit', compact('visiteMerch', 'clients'));
    }

    public function update(Request $request, VisiteMerch $visiteMerch)
    {
        // Remplace ',' par '.' avant validation
        $request->merge([
            'heures' => str_replace(',', '.', $request->heures),
            'tarif'  => str_replace(',', '.', $request->tarif),
        ]);

        $validated = $request->validate([
            'client_id'   => 'required|exists:clients,id',
            'date'        => 'required|date',
            'code_merch'  => 'required|string|max:255',
            'nom'         => 'required|string|max:255',
            'prenom'      => 'required|string|max:255',
            'cin'         => 'required|string|max:50',
            'telephone'   => 'required|string|max:50',
            'heures'      => 'required|numeric|min:0',
            'tarif'       => 'required|numeric|min:0',
        ]);

        $heures = floatval($validated['heures']);
        $tarif = floatval($validated['tarif']);
        $total = $heures * $tarif;

        $visiteMerch->update(array_merge($validated, [
            'heures' => $heures,
            'tarif'  => $tarif,
            'total'  => $total,
        ]));

        return redirect()->route('visite-merch.index')->with('success', 'Visite merch mise à jour.');
    }

    public function destroy(VisiteMerch $visiteMerch)
    {
        $visiteMerch->delete();
        return redirect()->route('visite-merch.index')->with('success', 'Visite merch supprimée.');
    }
}
