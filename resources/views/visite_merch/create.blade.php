@extends('layouts.app')

@section('title', 'Ajouter une Visite Merch')

@section('content')
<div class="container py-4" style="max-width: 900px;">
    <h2 class="mb-4 text-primary">Ajouter une Visite Merch</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('visite-merch.store') }}" method="POST" class="row g-3 needs-validation" novalidate>
        @csrf

        <div class="col-md-6">
            <label for="date" class="form-label">Date</label>
            <input type="date" name="date" id="date" value="{{ old('date') }}" class="form-control" required>
            <div class="invalid-feedback">La date est obligatoire.</div>
        </div>

        <div class="col-md-6">
            <label for="client_id" class="form-label">Client (BPR)</label>
            <select name="client_id" id="client_id" class="form-select" required>
                <option value="">-- Sélectionner Client --</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                        {{ $client->bpr }} - {{ $client->nom ?? '' }}
                    </option>
                @endforeach
            </select>
            <div class="invalid-feedback">Veuillez choisir un client.</div>
        </div>

        <div class="col-md-4">
            <label for="code_merch" class="form-label">Code Merch</label>
            <input type="text" name="code_merch" id="code_merch" value="{{ old('code_merch') }}" class="form-control" required>
            <div class="invalid-feedback">Le code merch est obligatoire.</div>
        </div>

        <div class="col-md-4">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" name="nom" id="nom" value="{{ old('nom') }}" class="form-control" required>
            <div class="invalid-feedback">Le nom est obligatoire.</div>
        </div>

        <div class="col-md-4">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" name="prenom" id="prenom" value="{{ old('prenom') }}" class="form-control" required>
            <div class="invalid-feedback">Le prénom est obligatoire.</div>
        </div>

        <div class="col-md-4">
            <label for="cin" class="form-label">CIN</label>
            <input type="text" name="cin" id="cin" value="{{ old('cin') }}" class="form-control" required>
            <div class="invalid-feedback">Le CIN est obligatoire.</div>
        </div>

        <div class="col-md-4">
            <label for="telephone" class="form-label">Téléphone</label>
            <input type="text" name="telephone" id="telephone" value="{{ old('telephone') }}" class="form-control" required>
            <div class="invalid-feedback">Le téléphone est obligatoire.</div>
        </div>

        <div class="col-md-4">
            <label for="heures" class="form-label">Heures</label>
            <input type="number" step="0.01" min="0" name="heures" id="heures" value="{{ old('heures', '0') }}" class="form-control" required>
            <div class="invalid-feedback">Le nombre d'heures est obligatoire.</div>
        </div>

        <div class="col-md-4">
            <label for="tarif" class="form-label">Tarif</label>
            <input type="number" step="0.01" min="0" name="tarif" id="tarif" value="{{ old('tarif', '0') }}" class="form-control" required>
            <div class="invalid-feedback">Le tarif est obligatoire.</div>
        </div>

        <div class="col-md-4">
            <label for="total" class="form-label">Total</label>
            <input type="text" id="total" class="form-control" readonly value="0,00">
        </div>

        <div class="col-12 mt-3">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="{{ route('visite-merch.index') }}" class="btn btn-secondary ms-2">Annuler</a>
        </div>
    </form>
</div>

<script>
    (() => {
        'use strict';

        const form = document.querySelector('.needs-validation');
        const heuresInput = document.getElementById('heures');
        const tarifInput = document.getElementById('tarif');
        const totalInput = document.getElementById('total');

        function calculateTotal() {
            const heures = parseFloat(heuresInput.value.replace(',', '.')) || 0;
            const tarif = parseFloat(tarifInput.value.replace(',', '.')) || 0;
            const total = heures * tarif;
            totalInput.value = total.toFixed(2).replace('.', ',');
        }

        heuresInput.addEventListener('input', calculateTotal);
        tarifInput.addEventListener('input', calculateTotal);

        calculateTotal();

        form.addEventListener('submit', e => {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    })();
</script>
@endsection
