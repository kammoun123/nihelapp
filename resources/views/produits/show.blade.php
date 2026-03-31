@extends('layouts.app')

@section('title', 'Détail du produit')

@section('content')
<div class="container py-4">
    <h1>Détail du produit {{ $produit->code_produit }}</h1>

    <table class="table table-striped w-50">
        <tbody>
            <tr>
                <th>Code Produit</th>
                <td>{{ $produit->code_produit }}</td>
            </tr>
            <tr>
                <th>Désignation</th>
                <td>{{ $produit->designation }}</td>
            </tr>
            <tr>
                <th>Prix Unitaire</th>
                <td>{{ number_format($produit->prix_unitaire, 3, ',', ' ') }}</td>
            </tr>
            <tr>
                <th>Coût PMP</th>
                <td>{{ $produit->cout_pmp ? number_format($produit->cout_pmp, 3, ',', ' ') : '-' }}</td>
            </tr>
            <tr>
                <th>Code Barre</th>
                <td>{{ $produit->code_barre ?? '-' }}</td>
            </tr>
        </tbody>
    </table>

    <a href="{{ route('produits.index') }}" class="btn btn-secondary">Retour à la liste</a>
    <a href="{{ route('produits.edit', $produit->id) }}" class="btn btn-warning ms-2">Modifier</a>
</div>
@endsection
