@extends('layouts.app')

@section('title', 'Modifier le Produit Marketing')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 text-warning">✏️ Modifier le Produit Marketing</h2>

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

    <form action="{{ route('produits-marketing.update', $produitMarketing) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="client_id" class="form-label">Client (BPR)</label>
            <select name="client_id" id="client_id" class="form-select" required>
                @foreach ($clients as $client)
                    <option value="{{ $client->id }}" {{ $produitMarketing->client_id == $client->id ? 'selected' : '' }}>
                        {{ $client->bpr }} - {{ $client->nom_societe }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="date" class="form-label">Date</label>
            <input 
                type="date" 
                name="date" 
                id="date" 
                class="form-control" 
                value="{{ $produitMarketing->date }}" 
                required
            >
        </div>

        <div class="mb-3">
            <label for="code_produit" class="form-label">Code Produit</label>
            <input type="text" name="code_produit" id="code_produit" class="form-control" value="{{ $produitMarketing->code_produit }}" required>
        </div>

        <div class="mb-3">
            <label for="designation" class="form-label">Désignation</label>
            <input type="text" name="designation" id="designation" class="form-control" value="{{ $produitMarketing->designation }}" required>
        </div>

        <div class="mb-3">
            <label for="quantite" class="form-label">Quantité</label>
            <input 
                type="number" 
                step="0.01" 
                name="quantite" 
                id="quantite" 
                class="form-control" 
                value="{{ $produitMarketing->quantite }}" 
                required
            >
        </div>

        <div class="mb-3">
            <label for="cout_pmp" class="form-label">Coût PMP</label>
            <input 
                type="number" 
                step="0.001" 
                name="cout_pmp" 
                id="cout_pmp" 
                class="form-control" 
                value="{{ $produitMarketing->cout_pmp }}" 
                required
            >
        </div>

        <div class="mb-3">
            <label for="cout_total" class="form-label">Coût Total</label>
            <input 
                type="text" 
                name="cout_total" 
                id="cout_total" 
                class="form-control" 
                value="{{ $produitMarketing->cout_total }}" 
                readonly
            >
        </div>

        <button type="submit" class="btn btn-warning">💾 Enregistrer</button>
        <a href="{{ route('produits-marketing.index') }}" class="btn btn-secondary ms-2">Annuler</a>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const qte = document.getElementById('quantite');
    const cout = document.getElementById('cout_pmp');
    const total = document.getElementById('cout_total');

    function calc() {
        const q = parseFloat(qte.value) || 0;
        const c = parseFloat(cout.value) || 0;
        total.value = (q * c).toFixed(3);
    }

    qte.addEventListener('input', calc);
    cout.addEventListener('input', calc);
    calc();
});
</script>
@endsection
