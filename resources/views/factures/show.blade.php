@extends('layouts.app')

@section('title', 'Détails de la Facture')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Détails de la Facture #{{ $facture->id }}</h2>

    <div class="card shadow p-4">
        <h5 class="mb-3">Client : 
            [{{ $facture->client->bpr }}] {{ $facture->client->raison_sociale }}
        </h5>

        <ul class="list-group">
            <li class="list-group-item"><strong>Sens :</strong> {{ ucfirst($facture->sens) }}</li>
            <li class="list-group-item"><strong>Devise :</strong> {{ $facture->devise }}</li>
            <li class="list-group-item"><strong>Date facture :</strong> {{ $facture->date_facture }}</li>
            <li class="list-group-item"><strong>Date achat :</strong> {{ $facture->date_achat }}</li>
            <li class="list-group-item"><strong>MHT :</strong> {{ number_format($facture->mht,3,',',' ') }}</li>
            <li class="list-group-item"><strong>RH :</strong> {{ number_format($facture->rh,3,',',' ') }}</li>
            <li class="list-group-item"><strong>Remise PROMO :</strong> {{ number_format($facture->remise_PROMO,3,',',' ') }}</li>
            <li class="list-group-item"><strong>Remise Spéciale :</strong> {{ number_format($facture->remise_speciale,3,',',' ') }}</li>
            <li class="list-group-item"><strong>Promo GMS :</strong> {{ number_format($facture->promo_gms,3,',',' ') }}</li>
            <li class="list-group-item"><strong>Escompte :</strong> {{ number_format($facture->escompte,3,',',' ') }}</li>
            <li class="list-group-item"><strong>MHT NET :</strong> {{ number_format($facture->mht_net,3,',',' ') }}</li>
        </ul>
    </div>

    <div class="mt-4">
        <a href="{{ route('factures.index') }}" class="btn btn-secondary">Retour</a>
        <a href="{{ route('factures.edit', $facture->id) }}" class="btn btn-warning">Modifier</a>
    </div>
</div>
@endsection
