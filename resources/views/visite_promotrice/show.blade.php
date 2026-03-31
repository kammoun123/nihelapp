@extends('layouts.app')

@section('title', 'Détails Visite Promotrice')

@section('content')
<div class="container">
    <h2 class="mb-4 text-info">Détails de la Visite Promotrice</h2>

    <table class="table table-bordered">
        <tr><th>Date</th><td>{{ $visite->date }}</td></tr>
        <tr><th>Code Promotrice</th><td>{{ $visite->code_promotrice }}</td></tr>
        <tr><th>Nom</th><td>{{ $visite->nom }}</td></tr>
        <tr><th>Prénom</th><td>{{ $visite->prenom }}</td></tr>
        <tr><th>Client</th><td>{{ $visite->client->bpr }} - {{ $visite->client->raison_sociale }}</td></tr>
        <tr><th>Heures</th><td>{{ $visite->heures }}</td></tr>
        <tr><th>Tarif</th><td>{{ $visite->tarif }}</td></tr>
        <tr><th>Total</th><td>{{ $visite->total }}</td></tr>
    </table>

    <a href="{{ route('visite-promotrice.index') }}" class="btn btn-secondary">Retour</a>
</div>
@endsection
