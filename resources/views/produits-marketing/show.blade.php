@extends('layouts.app')

@section('title', 'Détail du Produit Marketing')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 text-primary">🧾 Détail du Produit Marketing</h2>

    <div class="card">
        <div class="card-body">
            <p><strong>Client :</strong> {{ $produitMarketing->client->bpr }} - {{ $produitMarketing->client->nom_societe }}</p>
            <p><strong>Date :</strong> {{ \Carbon\Carbon::parse($produitMarketing->date)->format('d/m/Y') }}</p>
            <p><strong>Code Produit :</strong> {{ $produitMarketing->code_produit }}</p>
            <p><strong>Désignation :</strong> {{ $produitMarketing->designation }}</p>
            <p><strong>Quantité :</strong> {{ number_format($produitMarketing->quantite, 2, ',', ' ') }}</p>
            <p><strong>Coût PMP :</strong> {{ number_format($produitMarketing->cout_pmp, 3, ',', ' ') }}</p>
            <p><strong>Coût Total :</strong> {{ number_format($produitMarketing->cout_total, 3, ',', ' ') }}</p>
        </div>
    </div>

    <a href="{{ route('produits-marketing.index') }}" class="btn btn-secondary mt-3">⬅ Retour</a>
</div>
@endsection
