@extends('layouts.app')

@section('title', 'Liste Visites Merch')

@section('content')
<div class="container">
    <h2 class="mb-4 text-primary d-flex justify-content-between align-items-center">
        <span><i class="bi bi-person-bounding-box"></i> Liste des Visites Merch</span>
        <a href="{{ route('visite-merch.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Ajouter une Visite
        </a>
    </h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Filtres --}}
    <form method="GET" action="{{ route('visite-merch.index') }}" class="row g-2 mb-3">
        <div class="col-md-3">
            <select name="client_id" class="form-select">
                <option value="">-- Tous les clients --</option>
                @foreach ($clients as $client)
                    <option value="{{ $client->id }}" @selected(request('client_id') == $client->id)>
                        {{ $client->bpr }} - {{ $client->raison_sociale }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <input type="date" name="date_debut" class="form-control" value="{{ request('date_debut') }}">
        </div>

        <div class="col-md-2">
            <input type="date" name="date_fin" class="form-control" value="{{ request('date_fin') }}">
        </div>

        <div class="col-md-2">
            <button type="submit" class="btn btn-outline-primary w-100">Filtrer</button>
        </div>

        <div class="col-md-2">
            <a href="{{ route('visite-merch.index') }}" class="btn btn-outline-secondary w-100">Réinitialiser</a>
        </div>
    </form>

    {{-- Tableau --}}
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Merch</th>
                    <th>Client</th>
                    <th>Heures</th>
                    <th>Tarif</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalGeneral = 0;
                @endphp

                @forelse ($visites as $visite)
                    @php
                        $total = $visite->heures * $visite->tarif;
                        $totalGeneral += $total;
                    @endphp
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($visite->date)->format('d/m/Y') }}</td>
                        <td>{{ $visite->code_merch }} - {{ $visite->nom }} {{ $visite->prenom }}</td>
                        <td>{{ $visite->client?->bpr ?? '-' }} - {{ $visite->client?->raison_sociale ?? '-' }}</td>
                        <td>{{ number_format($visite->heures, 2, ',', ' ') }}</td>
                        <td>{{ number_format($visite->tarif, 3, ',', ' ') }}</td> {{-- Tarif 3 décimales --}}
                        <td>{{ number_format($total, 3, ',', ' ') }}</td>
                        <td>
                            <a href="{{ route('visite-merch.show', $visite->id) }}" class="btn btn-sm btn-info">Voir</a>
                            <a href="{{ route('visite-merch.edit', $visite->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                            <form action="{{ route('visite-merch.destroy', $visite->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Confirmer la suppression ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Aucune visite trouvée.</td>
                    </tr>
                @endforelse
            </tbody>

            @if($visites->count() > 0)
            <tfoot>
                <tr class="table-secondary fw-bold">
                    <td colspan="5" class="text-end">Total Général :</td>
                    <td>{{ number_format($totalGeneral, 3, ',', ' ') }}</td>
                    <td></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
