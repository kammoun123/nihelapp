@extends('layouts.app')

@section('title', 'Créer une Facture')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Créer une Facture</h2>

    {{-- Affichage des erreurs --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('factures.store') }}" method="POST" class="p-4 bg-white shadow rounded">
        @csrf
        <div class="row g-3">

            {{-- Client --}}
            <div class="col-md-4">
                <label class="form-label">Client / BPR *</label>
                <select name="client_id" class="form-select" required>
                    <option value="">Choisir client…</option>
                    @foreach($clients as $c)
                        <option value="{{ $c->id }}" {{ old('client_id') == $c->id ? 'selected' : '' }}>
                            [{{ $c->bpr }}] {{ $c->raison_sociale }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Sens --}}
            <div class="col-md-2">
                <label class="form-label">Sens</label>
                <select name="sens" class="form-select" id="sensSelect">
                    <option value="facture" {{ old('sens','facture') == 'facture' ? 'selected' : '' }}>Facture</option>
                    <option value="avoir" {{ old('sens') == 'avoir' ? 'selected' : '' }}>Avoir</option>
                </select>
            </div>

            {{-- Devise --}}
            <div class="col-md-2">
                <label class="form-label">Devise</label>
                <select name="devise" class="form-select">
                    <option value="DT" {{ old('devise','DT') == 'DT' ? 'selected' : '' }}>DT</option>
                    <option value="EUR" {{ old('devise') == 'EUR' ? 'selected' : '' }}>EUR</option>
                </select>
            </div>

            {{-- Dates --}}
            <div class="col-md-4">
                <label class="form-label">Date de facture *</label>
                <input type="date" name="date_facture" class="form-control"
                       value="{{ old('date_facture', now()->format('Y-m-d')) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Date d'achat *</label>
                <input type="date" name="date_achat" class="form-control"
                       value="{{ old('date_achat', now()->format('Y-m-d')) }}" required>
            </div>

            {{-- MHT --}}
            <div class="col-md-3">
                <label class="form-label">MHT *</label>
                <input type="text" name="mht" id="mht" class="form-control"
                       value="{{ old('mht','0,000') }}" required>
            </div>

            {{-- Remises --}}
            @php
                $remises = [
                    'rh' => 'RH',
                    'remise_PROMO' => 'Remise PROMO',
                    'remise_speciale' => 'Remise Spéciale',
                    'promo_gms' => 'Promo GMS',
                    'escompte' => 'Escompte'
                ];
            @endphp

            @foreach($remises as $field => $label)
                <div class="col-md-3">
                    <label class="form-label">{{ $label }} (%)</label>
                    <input type="number" step="0.001" min="0" max="100"
                           class="form-control percent-field"
                           data-target="{{ $field }}_value"
                           value="{{ old($field.'_percent',0) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ $label }} (valeur)</label>
                    <input type="text" id="{{ $field }}_value" class="form-control"
                           value="{{ old($field,0) }}" readonly>
                    <input type="hidden" name="{{ $field }}" id="{{ $field }}_hidden"
                           value="{{ old($field,0) }}">
                </div>
            @endforeach

            {{-- MHT NET --}}
            <div class="col-md-3">
                <label class="form-label">MHT NET (calculé)</label>
                <input type="text" id="mht_net" class="form-control"
                       value="{{ old('mht_net','0,000') }}" readonly>
                <input type="hidden" name="mht_net" id="mht_net_hidden"
                       value="{{ old('mht_net',0) }}">
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-success">Enregistrer</button>
            <a href="{{ route('factures.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const mhtInput = document.getElementById('mht');
    const sensSelect = document.getElementById('sensSelect');
    const percentFields = document.querySelectorAll('.percent-field');
    const mhtNetInput = document.getElementById('mht_net');
    const mhtNetHidden = document.getElementById('mht_net_hidden');

    const parseFrenchNumber = val => parseFloat(val?.toString().replace(',', '.')) || 0;
    const formatFrenchRounded3 = val => {
        val = Number(val) || 0;
        return (Math.round(val * 1000)/1000).toLocaleString('fr-FR', {
            minimumFractionDigits: 3,
            maximumFractionDigits: 3
        });
    };

    const calculateValues = () => {
        let mht = parseFrenchNumber(mhtInput.value);
        let signe = (sensSelect.value === 'avoir') ? -1 : 1;

        // On garde le MHT comme l'utilisateur l'a saisi, juste appliquer le signe pour l'avoir
        mht = Math.abs(mht) * signe;

        let totalRemises = 0;
        percentFields.forEach(f => {
            const pct = parseFrenchNumber(f.value);
            const target = document.getElementById(f.dataset.target);
            const hidden = document.getElementById(f.dataset.target.replace('_value','_hidden'));
            // Remises toujours positives, ne multiplie pas par le signe
            const value = (pct/100) * Math.abs(mht);
            target.value = formatFrenchRounded3(value);
            hidden.value = value;
            totalRemises += value;
        });

        // MHT NET = MHT (avec signe) - totalRemises
        const net = mht - totalRemises;
        mhtNetInput.value = formatFrenchRounded3(net);
        mhtNetHidden.value = net;
    };

    [mhtInput, sensSelect, ...percentFields].forEach(el => {
        el.addEventListener('input', calculateValues);
        el.addEventListener('change', calculateValues);
    });

    calculateValues();
});
</script>
@endsection
