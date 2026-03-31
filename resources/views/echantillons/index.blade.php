@extends('layouts.app')

@section('title', 'Liste des Échantillons')

@section('content')
<div class="container">
    <h2 class="mb-4 text-primary d-flex justify-content-between align-items-center">
        <span><i class="bi bi-box"></i> Liste des Échantillons</span>
        <a href="{{ route('echantillons.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Ajouter un échantillon
        </a>
    </h2>

    {{-- Message succès --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Formulaire de filtre --}}
    <form method="GET" action="{{ route('echantillons.index') }}" class="row g-3 mb-4">
        <div class="col-md-3">
            <label for="bpr" class="form-label">BPR (Client)</label>
            <input type="text" name="bpr" id="bpr" value="{{ request('bpr') }}" class="form-control" placeholder="Ex: 000123">
        </div>
        <div class="col-md-3">
            <label for="date_debut" class="form-label">Date début</label>
            <input type="date" name="date_debut" id="date_debut" value="{{ request('date_debut') }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label for="date_fin" class="form-label">Date fin</label>
            <input type="date" name="date_fin" id="date_fin" value="{{ request('date_fin') }}" class="form-control">
        </div>
        <div class="col-md-3 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel"></i> Filtrer</button>
            <a href="{{ route('echantillons.index') }}" class="btn btn-secondary w-100"><i class="bi bi-x-circle"></i> Réinitialiser</a>
        </div>
    </form>

    {{-- Total de la page actuelle uniquement --}}
    @php $totalPage = $echantillons->sum('montant_htva'); @endphp
    <div class="alert alert-info">
        <strong>Total HTVA (page actuelle) :</strong> {{ number_format($totalPage, 3, ',', ' ') }}
    </div>

    {{-- Tableau --}}
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>BPR</th>
                    <th>Code Produit</th>
                    <th>Désignation</th>
                    <th>Quantité</th>
                    <th>Prix U.</th>
                    <th>Montant HTVA</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($echantillons as $echantillon)
                    <tr>
                        <td>{{ $echantillon->id }}</td>
                        <td>{{ \Carbon\Carbon::parse($echantillon->date)->format('d/m/Y') }}</td>
                        <td>{{ $echantillon->client?->bpr ?? '-' }} - {{ $echantillon->client?->raison_sociale ?? '-' }}</td>
                        <td>{{ $echantillon->code_produit }}</td>
                        <td>{{ $echantillon->designation }}</td>
                        <td>{{ $echantillon->quantite }}</td>
                        <td>{{ number_format($echantillon->prix_unitaire, 3, ',', ' ') }}</td>
                        <td>{{ number_format($echantillon->montant_htva, 3, ',', ' ') }}</td>
                        <td>
                            <a href="{{ route('echantillons.show', $echantillon->id) }}" class="btn btn-sm btn-info">Voir</a>
                            <a href="{{ route('echantillons.edit', $echantillon->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                            <form action="{{ route('echantillons.destroy', $echantillon->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Confirmer la suppression ?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">Aucun échantillon trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
            @if ($echantillons->count())
            <tfoot>
                <tr>
                    <td colspan="7" class="text-end fw-bold">Total general :</td>
                    <td class="fw-bold">{{ number_format($totalPage, 3, ',', ' ') }}</td>
                    <td></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-3">
        {{ $echantillons->appends(request()->query())->links() }}
    </div>
</div>
@endsection
