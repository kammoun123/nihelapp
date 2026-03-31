@extends('layouts.app')

@section('title', 'Produits Marketing')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 text-primary d-flex justify-content-between align-items-center">
        <span><i class="bi bi-megaphone"></i> Produits Marketing</span>
        <a href="{{ route('produits-marketing.create') }}" class="btn btn-success">
            ➕ Ajouter
        </a>
    </h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Formulaire de filtre --}}
    <form method="GET" action="{{ route('produits-marketing.index') }}" class="row g-3 mb-4">
        <div class="col-md-3">
            <label for="client_id" class="form-label">Client (BPR)</label>
            <select name="client_id" id="client_id" class="form-select">
                <option value="">-- Tous les clients --</option>
                @foreach ($clients as $client)
                    <option value="{{ $client->id }}" {{ request('client_id') == $client->id ? 'selected' : '' }}>
                        {{ $client->bpr }} - {{ $client->nom_societe }}
                    </option>
                @endforeach
            </select>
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
            <a href="{{ route('produits-marketing.index') }}" class="btn btn-secondary w-100"><i class="bi bi-x-circle"></i> Réinitialiser</a>
        </div>
    </form>

    {{-- Tableau --}}
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Client</th>
                    <th>Date</th>
                    <th>Code Produit</th>
                    <th>Désignation</th>
                    <th>Quantité</th>
                    <th>Coût PMP</th>
                    <th>Coût Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produitsMarketing as $produit)
                    <tr>
                        <td>{{ $produit->client->bpr }} - {{ $produit->client->nom_societe }}</td>
                        <td>{{ \Carbon\Carbon::parse($produit->date)->format('d/m/Y') }}</td>
                        <td>{{ $produit->code_produit }}</td>
                        <td>{{ $produit->designation }}</td>

                        {{-- ✅ Quantité sans .00 --}}
                        <td>{{ rtrim(rtrim(number_format($produit->quantite, 2, ',', ' '), '0'), ',') }}</td>

                        {{-- Coût PMP et Total avec 3 décimales fixes --}}
                        <td>{{ number_format($produit->cout_pmp, 3, ',', ' ') }}</td>
                        <td>{{ number_format($produit->cout_total, 3, ',', ' ') }}</td>

                        <td>
                            <a href="{{ route('produits-marketing.show', $produit) }}" class="btn btn-info btn-sm">Voir</a>
                            <a href="{{ route('produits-marketing.edit', $produit) }}" class="btn btn-warning btn-sm">Modifier</a>
                            <form action="{{ route('produits-marketing.destroy', $produit) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Confirmer la suppression ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center">Aucun produit marketing trouvé.</td></tr>
                @endforelse
            </tbody>

            {{-- ✅ Total page avec 3 décimales fixes --}}
            @if($produitsMarketing->count())
            <tfoot>
                <tr>
                    <td colspan="6" class="text-end fw-bold">Total page :</td>
                    <td class="fw-bold">{{ number_format($produitsMarketing->sum('cout_total'), 3, ',', ' ') }}</td>
                    <td></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-3">
        {{ $produitsMarketing->appends(request()->query())->links() }}
    </div>
</div>
@endsection
