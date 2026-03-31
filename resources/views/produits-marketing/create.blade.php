@extends('layouts.app')

@section('title', 'Ajouter un Produit Marketing')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 text-success">➕ Ajouter un Produit Marketing</h2>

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

    <form action="{{ route('produits-marketing.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="client_id" class="form-label">Client (BPR)</label>
            <select name="client_id" id="client_id" class="form-select" required>
                <option value="">-- Choisir un client --</option>
                @foreach ($clients as $client)
                    <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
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
                value="{{ old('date') }}" 
                required
            >
        </div>

        <div class="mb-3">
            <label for="code_produit" class="form-label">Code Produit</label>
            <select name="code_produit" id="code_produit" class="form-select" required>
                <option value="">-- Choisir un produit --</option>
                @foreach ($produits as $produit)
                    <option 
                        value="{{ $produit->code_produit }}" 
                        data-designation="{{ $produit->designation }}"
                        data-cout-pmp="{{ $produit->cout_pmp }}"
                        {{ old('code_produit') == $produit->code_produit ? 'selected' : '' }}>
                        {{ $produit->code_produit }} - {{ $produit->designation }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="designation" class="form-label">Désignation</label>
            <input 
                type="text" 
                name="designation" 
                id="designation" 
                class="form-control" 
                value="{{ old('designation') }}" 
                readonly
                required
            >
        </div>

        <div class="mb-3">
            <label for="quantite" class="form-label">Quantité</label>
            <input 
                type="number" 
                step="0.01" 
                min="0" 
                name="quantite" 
                id="quantite" 
                class="form-control" 
                value="{{ old('quantite') }}" 
                required
            >
        </div>

        <div class="mb-3">
            <label for="cout_pmp" class="form-label">Coût PMP</label>
            <input 
                type="number" 
                step="0.001" 
                min="0" 
                name="cout_pmp" 
                id="cout_pmp" 
                class="form-control" 
                value="{{ old('cout_pmp') }}" 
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
                value="{{ old('cout_total') }}" 
                readonly
            >
        </div>

        <button type="submit" class="btn btn-success">Ajouter</button>
        <a href="{{ route('produits-marketing.index') }}" class="btn btn-secondary ms-2">Annuler</a>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectProduit = document.getElementById('code_produit');
    const designationInput = document.getElementById('designation');
    const coutPmpInput = document.getElementById('cout_pmp');
    const quantiteInput = document.getElementById('quantite');
    const coutTotalInput = document.getElementById('cout_total');

    function updateDesignation() {
        const selectedOption = selectProduit.options[selectProduit.selectedIndex];
        designationInput.value = selectedOption.getAttribute('data-designation') || '';
        coutPmpInput.value = selectedOption.getAttribute('data-cout-pmp') || '0';
        updateCoutTotal();
    }

    function updateCoutTotal() {
        const qte = parseFloat(quantiteInput.value) || 0;
        const cout = parseFloat(coutPmpInput.value) || 0;
        coutTotalInput.value = (qte * cout).toFixed(3);
    }

    selectProduit.addEventListener('change', updateDesignation);
    quantiteInput.addEventListener('input', updateCoutTotal);
    coutPmpInput.addEventListener('input', updateCoutTotal);

    updateDesignation();
});
</script>
@endsection
