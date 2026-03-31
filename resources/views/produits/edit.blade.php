@extends('layouts.app')

@section('title', 'Modifier Produit')

@section('content')
<div class="container py-4">
    <h1>Modifier le produit {{ $produit->code_produit }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Veuillez corriger les erreurs :</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('produits.update', $produit->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="code_produit" class="form-label">Code Produit *</label>
            <input type="text" name="code_produit" id="code_produit" class="form-control" value="{{ old('code_produit', $produit->code_produit) }}" required>
        </div>

        <div class="mb-3">
            <label for="designation" class="form-label">Désignation *</label>
            <input type="text" name="designation" id="designation" class="form-control" value="{{ old('designation', $produit->designation) }}" required>
        </div>

        <div class="mb-3">
            <label for="prix_unitaire" class="form-label">Prix Unitaire *</label>
            <input type="number" step="0.001" min="0" name="prix_unitaire" id="prix_unitaire" class="form-control" value="{{ old('prix_unitaire', $produit->prix_unitaire) }}" required>
        </div>

        <div class="mb-3">
            <label for="cout_pmp" class="form-label">Coût PMP</label>
            <input type="number" step="0.001" min="0" name="cout_pmp" id="cout_pmp" class="form-control" value="{{ old('cout_pmp', $produit->cout_pmp) }}">
        </div>

        <div class="mb-3">
            <label for="code_barre" class="form-label">Code Barre</label>
            <input type="text" name="code_barre" id="code_barre" class="form-control" value="{{ old('code_barre', $produit->code_barre) }}">
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="{{ route('produits.index') }}" class="btn btn-secondary ms-2">Annuler</a>
    </form>
</div>
@endsection
