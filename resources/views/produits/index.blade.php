@extends('layouts.app')

@section('title', 'Liste des Produits')

@section('content')
<div class="container py-4">
    <h1>Liste des Produits</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('produits.create') }}" class="btn btn-primary mb-3">➕ Ajouter un produit</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Code Produit</th>
                <th>Désignation</th>
                <th>Prix Unitaire</th>
                <th>Coût PMP</th>
                <th>Code Barre</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produits as $produit)
                <tr>
                    <td>{{ $produit->code_produit }}</td>
                    <td>{{ $produit->designation }}</td>
                    <td>{{ number_format($produit->prix_unitaire, 3, ',', ' ') }}</td>
                    <td>{{ $produit->cout_pmp ? number_format($produit->cout_pmp, 3, ',', ' ') : '-' }}</td>
                    <td>{{ $produit->code_barre ?? '-' }}</td>
                    <td>
                        <a href="{{ route('produits.show', $produit->id) }}" class="btn btn-info btn-sm">Voir</a>
                        <a href="{{ route('produits.edit', $produit->id) }}" class="btn btn-warning btn-sm">Modifier</a>

                        <form action="{{ route('produits.destroy', $produit->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Supprimer ce produit ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Aucun produit trouvé.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $produits->links() }}
</div>
@endsection
