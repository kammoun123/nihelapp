@extends('layouts.app')

@section('title', 'Détails du client')

@section('content')
<h1 class="mb-4">Détails du client</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-borderless mb-0">
            <tr>
                <th>BPR</th>
                <td>{{ $client->bpr }}</td>
            </tr>
            <tr>
                <th>Raison Sociale</th>
                <td>{{ $client->raison_sociale }}</td>
            </tr>
            <tr>
                <th>Téléphone</th>
                <td>{{ $client->telephone }}</td>
            </tr>
            <tr>
                <th>Adresse</th>
                <td>{{ $client->adresse }}</td>
            </tr>
            <tr>
                <th>Ville</th>
                <td>{{ $client->ville }}</td>
            </tr>
            <tr>
                <th>Gouvernorat</th>
                <td>{{ $client->gouvernorat }}</td>
            </tr>
            <tr>
                <th>Date de création</th>
                <td>{{ $client->date_creation->format('d/m/Y') }}</td>
            </tr>
        </table>
    </div>
</div>

<a href="{{ route('clients.index') }}" class="btn btn-secondary mt-3">Retour à la liste</a>
<a href="{{ route('clients.edit', $client) }}" class="btn btn-warning mt-3 ms-2">Modifier</a>
@endsection
