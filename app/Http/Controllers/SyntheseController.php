<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Client;
use App\Models\Facture;
use App\Models\VisiteMerch;
use App\Models\VisitePromotrice;
use App\Models\Echantillon;
use App\Models\ProduitMarketing;

class SyntheseController extends Controller
{
    public function index(Request $request)
    {
        // Récupération clients pour le filtre
        $clients = Client::orderBy('raison_sociale')->get();

        // Récupération des filtres
        $client_id = $request->input('client_id');
        $dateDebut = $request->input('date_debut');
        $dateFin = $request->input('date_fin');

        // Préparation requêtes
        $factures = Facture::query();
        $visitesMerch = VisiteMerch::query();
        $visitesPromo = VisitePromotrice::query();
        $echantillons = Echantillon::query();
        $produitsMarketing = ProduitMarketing::query();

        // Application filtres client
        if (!empty($client_id)) {
            $factures->where('client_id', $client_id);
            $visitesMerch->where('client_id', $client_id);
            $visitesPromo->where('client_id', $client_id);
            $echantillons->where('client_id', $client_id);
            $produitsMarketing->where('client_id', $client_id);
        }

        // Application filtres dates
        if (!empty($dateDebut) && !empty($dateFin)) {
            $factures->whereBetween('date_facture', [$dateDebut, $dateFin]);
            $visitesMerch->whereBetween('date', [$dateDebut, $dateFin]);
            $visitesPromo->whereBetween('date', [$dateDebut, $dateFin]);
            $echantillons->whereBetween('date', [$dateDebut, $dateFin]);
            $produitsMarketing->whereBetween('date', [$dateDebut, $dateFin]);
        } else {
            if (!empty($dateDebut)) {
                $factures->where('date_facture', '>=', $dateDebut);
                $visitesMerch->where('date', '>=', $dateDebut);
                $visitesPromo->where('date', '>=', $dateDebut);
                $echantillons->where('date', '>=', $dateDebut);
                $produitsMarketing->where('date', '>=', $dateDebut);
            }
            if (!empty($dateFin)) {
                $factures->where('date_facture', '<=', $dateFin);
                $visitesMerch->where('date', '<=', $dateFin);
                $visitesPromo->where('date', '<=', $dateFin);
                $echantillons->where('date', '<=', $dateFin);
                $produitsMarketing->where('date', '<=', $dateFin);
            }
        }

        // Calcul des totaux
        $caHTVA = $factures->sum('mht_net');

        // Attention : s'assurer que les colonnes heures et tarif existent dans tes tables VisiteMerch et VisitePromotrice
        $totalVisitesMerch = $visitesMerch->sum(DB::raw('heures * tarif'));
        $totalVisitesPromo = $visitesPromo->sum(DB::raw('heures * tarif'));

        $totalEchantillons = $echantillons->sum('montant_htva');
        $totalProduitsMarketing = $produitsMarketing->sum('cout_total');

        $ratioPromoSurCA = $caHTVA > 0 ? ($totalVisitesPromo / $caHTVA) * 100 : 0;

        return view('synthese.index', compact(
            'clients',
            'caHTVA',
            'totalVisitesMerch',
            'totalVisitesPromo',
            'totalEchantillons',
            'totalProduitsMarketing',
            'ratioPromoSurCA',
            'client_id',
            'dateDebut',
            'dateFin'
        ));
    }
}
