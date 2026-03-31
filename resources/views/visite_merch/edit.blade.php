@extends('layouts.app')

@section('title', 'Modifier Visite Merch')

@section('content')
<div class="container py-4" style="max-width: 900px;">
    <h2 class="mb-4 text-primary">Modifier Visite Merch</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('visite-merch.update', $visiteMerch->id) }}" method="POST" class="row g-3 needs-validation" novalidate>
        @csrf
        @method('PUT')

        <div class="col-md-6">
            <label for="date" class="form-label">Date</label>
            {{-- Correction ici : cast en date dans modèle ou parse ici --}}
            <input type="date" name="date" id="date" value="{{ old('date', \Carbon\Carbon::parse($visiteMerch->date)->format('Y-m-d')) }}" class="form-control" required>
            <div class="invalid-feedback">La date est obligatoire.</div>
        </div>

        <div class="col-md-6">
            <label for="client_id" class="form-label">Client (BPR)</label>
            <select name="client_id" id="client_id" class="form-select" required>
                <option value="">-- Sélectionner Client --</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" {{ old('client_id', $visiteMerch->client_id) == $client->id ? 'selected' : '' }}>
                        {{ $client->bpr }} - {{ $client->nom ?? '' }}
                    </option>
                @endforeach
            </select>
            <div class="invalid-feedback">Veuillez choisir un client.</div>
        </div>

        <div class="col-md-4">
            <label for="code_merch" class="form-label">Code Merch</label>
            <input type="text" name="code_merch" id="code_merch" value="{{ old('code_merch', $visiteMerch->code_merch) }}" class="form-control" required>
            <div class="invalid-feedback">Le code merch est obligatoire.</div>
        </div>

        <div class="col-md-4">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" name="nom" id="nom" value="{{ old('nom', $visiteMerch->nom) }}" class="form-control" required>
            <div class="invalid-feedback">Le nom est obligatoire.</div>
        </div>

        <div class="col-md-4">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" name="prenom" id="prenom" value="{{ old('prenom', $visiteMerch->prenom) }}" class="form-control" required>
            <div class="invalid-feedback">Le prénom est obligatoire.</div>
        </div>

        <div class="col-md-4">
            <label for="cin" class="form-label">CIN</label>
            <input type="text" name="cin" id="cin" value="{{ old('cin', $visiteMerch->cin) }}" class="form-control" required>
            <div class="invalid-feedback">Le CIN est obligatoire.</div>
        </div>

        <div class="col-md-4">
            <label for="telephone" class="form-label">Téléphone</label>
            <input type="text" name="telephone" id="telephone" value="{{ old('telephone', $visiteMerch->telephone) }}" class="form-control" required>
            <div class="invalid-feedback">Le téléphone est obligatoire.</div>
        </div>

        <div class="col-md-4">
            <label for="heures" class="form-label">Heures</label>
            {{-- Format avec virgule en français --}}
            <input type="text" name="heures" id="heures" value="{{ old('heures', number_format($visiteMerch->heures, 2, ',', '')) }}" class="form-control" required>
            <div class="invalid-feedback">Le nombre d'heures est obligatoire.</div>
        </div>

        <div class="col-md-4">
            <label for="tarif" class="form-label">Tarif</label>
            <input type="text" name="tarif" id="tarif" value="{{ old('tarif', number_format($visiteMerch->tarif, 2, ',', '')) }}" class="form-control" required>
            <div class="invalid-feedback">Le tarif est obligatoire.</div>
        </div>

        <div class="col-md-4">
            <label for="total" class="form-label">Total</label>
            <input type="text" id="total" class="form-control" readonly value="{{ number_format($visiteMerch->total, 2, ',', '') }}">
        </div>

        <div class="col-12 mt-3">
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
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

        function parseFrenchNumber(str) {
            return parseFloat(str.replace(',', '.')) || 0;
        }

        function formatFrenchNumber(num) {
            return num.toFixed(2).replace('.', ',');
        }

        function calculateTotal() {
            const heures = parseFrenchNumber(heuresInput.value);
            const tarif = parseFrenchNumber(tarifInput.value);
            const total = heures * tarif;
            totalInput.value = formatFrenchNumber(total);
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
