@extends('layouts.app')

@section('title', 'Liste des Visites Promotrices')

@section('content')
<div class="container">
    <h2 class="mb-4 text-success d-flex justify-content-between align-items-center">
        <span><i class="bi bi-people-fill"></i> Liste des Visites Promotrices</span>
        <a href="{{ route('visite-promotrice.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Ajouter une visite
        </a>
    </h2>

    {{-- Messages de succès --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Formulaire de filtrage --}}
    <form method="GET" action="{{ route('visite-promotrice.index') }}" class="row g-3 mb-4">
        <div class="col-md-3">
            <label for="date_debut" class="form-label">Date début</label>
            <input type="date" id="date_debut" name="date_debut" class="form-control" value="{{ request('date_debut') }}">
        </div>
        <div class="col-md-3">
            <label for="date_fin" class="form-label">Date fin</label>
            <input type="date" id="date_fin" name="date_fin" class="form-control" value="{{ request('date_fin') }}">
        </div>
        <div class="col-md-3">
            <label for="client_id" class="form-label">BPR (Client)</label>
            <select name="client_id" id="client_id" class="form-select">
                <option value="">-- Tous les clients --</option>
                @foreach ($clients as $client)
                    <option value="{{ $client->id }}" @selected(request('client_id') == $client->id)>
                        {{ $client->bpr }} - {{ $client->raison_sociale }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel"></i> Filtrer</button>
        </div>
    </form>

    {{-- Tableau --}}
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Code Promotrice</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>BPR</th>
                    <th>Heures</th>
                    <th>Tarif</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalGlobal = 0;
                @endphp
                @forelse ($visites as $visite)
                    @php
                        $totalGlobal += $visite->total;
                    @endphp
                    <tr>
                        <td>{{ $visite->date }}</td>
                        <td>{{ $visite->code_promotrice }}</td>
                        <td>{{ $visite->nom }}</td>
                        <td>{{ $visite->prenom }}</td>
                        <td>{{ $visite->client?->bpr ?? '-' }} - {{ $visite->client?->raison_sociale ?? '-' }}</td>
                        <td>{{ $visite->heures }}</td>
                        <td>{{ number_format($visite->tarif, 2) }}</td>
                        <td>{{ number_format($visite->total, 2) }}</td>
                        <td>
                            <a href="{{ route('visite-promotrice.show', $visite->id) }}" class="btn btn-sm btn-info">Voir</a>
                            <a href="{{ route('visite-promotrice.edit', $visite->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                            <form action="{{ route('visite-promotrice.destroy', $visite->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Confirmer la suppression ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">Aucune visite promotrice trouvée.</td>
                    </tr>
                @endforelse
            </tbody>
            @if ($visites->count())
            <tfoot>
                <tr>
                    <td colspan="7" class="text-end fw-bold">Total général :</td>
                    <td class="fw-bold">{{ number_format($totalGlobal, 2) }}</td>
                    <td></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center">
        {{ $visites->appends(request()->query())->links() }}
    </div>
</div>
@endsection
