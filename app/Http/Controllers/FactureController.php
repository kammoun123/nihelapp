<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\Client;
use Illuminate\Http\Request;
use Carbon\Carbon;

class FactureController extends Controller
{
    // Page index : liste des factures avec filtre
    public function index(Request $request)
    {
        $clients = Client::orderBy('raison_sociale')->get();

        $query = Facture::with('client')->orderBy('date_facture', 'desc');

        // Filtrage
        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('date_facture', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date_facture', '<=', $request->date_fin);
        }

        $factures = $query->paginate(15)->withQueryString();

        // ✅ Total MHT NET (avoir = négatif)
        $total_mht_net = $factures->reduce(function ($carry, $facture) {
            return $carry + ($facture->sens === 'avoir' ? -$facture->mht_net : $facture->mht_net);
        }, 0);

        return view('factures.index', compact('factures', 'clients', 'total_mht_net'));
    }

    // Page création
    public function create()
    {
        $clients = Client::orderBy('raison_sociale')->get();
        return view('factures.create', compact('clients'));
    }

    // Enregistrement
    public function store(Request $request)
    {
        $request->validate([
            'client_id'    => 'required|exists:clients,id',
            'sens'         => 'required|in:facture,avoir',
            'devise'       => 'required|in:DT,EUR',
            'date_facture' => 'required|date',
            'date_achat'   => 'required|date',
            'mht'          => 'required',
            'mht_net'      => 'required',
        ]);

        $data = $this->prepareFactureData($request);

        Facture::create($data);

        return redirect()->route('factures.index')->with('success', 'Facture créée avec succès.');
    }

    // Page édition
    public function edit($id)
    {
        $facture = Facture::findOrFail($id);
        $clients = Client::orderBy('raison_sociale')->get();

        $facture->date_facture = Carbon::parse($facture->date_facture);
        $facture->date_achat   = Carbon::parse($facture->date_achat);

        return view('factures.edit', compact('facture', 'clients'));
    }

    // Mise à jour
    public function update(Request $request, $id)
    {
        $request->validate([
            'client_id'    => 'required|exists:clients,id',
            'sens'         => 'required|in:facture,avoir',
            'devise'       => 'required|in:DT,EUR',
            'date_facture' => 'required|date',
            'date_achat'   => 'required|date',
            'mht'          => 'required',
            'mht_net'      => 'required',
        ]);

        $facture = Facture::findOrFail($id);

        $data = $this->prepareFactureData($request);

        $facture->update($data);

        return redirect()->route('factures.index')->with('success', 'Facture mise à jour avec succès.');
    }

    // Affichage d'une facture
    public function show($id)
    {
        $facture = Facture::with('client')->findOrFail($id);
        return view('factures.show', compact('facture'));
    }

    // Suppression
    public function destroy($id)
    {
        $facture = Facture::findOrFail($id);
        $facture->delete();

        return redirect()->route('factures.index')->with('success', 'Facture supprimée avec succès.');
    }

    // ✅ Conversion uniquement, aucun calcul
    private function prepareFactureData(Request $request)
    {
        $toFloat = function ($val) {
            if ($val === null || $val === '') return 0.0;
            return (float) str_replace(',', '.', str_replace(' ', '', $val));
        };

        return [
            'client_id'        => $request->client_id,
            'sens'             => $request->sens,
            'devise'           => $request->devise,
            'date_facture'     => $request->date_facture,
            'date_achat'       => $request->date_achat,
            'mht'              => $toFloat($request->mht),
            'rh'               => $toFloat($request->rh),
            'remise_PROMO'     => $toFloat($request->remise_PROMO),
            'remise_speciale'  => $toFloat($request->remise_speciale),
            'promo_gms'        => $toFloat($request->promo_gms),
            'escompte'         => $toFloat($request->escompte),
            'mht_net'          => $toFloat($request->mht_net),
        ];
    }
}
