@extends('layouts.app')

@section('title', 'Modifier une Facture')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Modifier une Facture</h2>

    {{-- Affichage des erreurs --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('factures.update', $facture->id) }}" method="POST" class="p-4 bg-white shadow rounded">
        @csrf
        @method('PUT')

        <div class="row g-3">
            {{-- Client --}}
            <div class="col-md-4">
                <label class="form-label">Client / BPR *</label>
                <select name="client_id" class="form-select" required>
                    <option value="">Choisir client…</option>
                    @foreach($clients as $c)
                        <option value="{{ $c->id }}" {{ old('client_id', $facture->client_id) == $c->id ? 'selected' : '' }}>
                            [{{ $c->bpr }}] {{ $c->raison_sociale }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Sens --}}
            <div class="col-md-2">
                <label class="form-label">Sens</label>
                <select name="sens" class="form-select" id="sensSelect">
                    <option value="facture" {{ old('sens', $facture->sens) == 'facture' ? 'selected' : '' }}>Facture</option>
                    <option value="avoir" {{ old('sens', $facture->sens) == 'avoir' ? 'selected' : '' }}>Avoir</option>
                </select>
            </div>

            {{-- Devise --}}
            <div class="col-md-2">
                <label class="form-label">Devise</label>
                <select name="devise" class="form-select">
                    <option value="DT" {{ old('devise', $facture->devise) == 'DT' ? 'selected' : '' }}>DT</option>
                    <option value="EUR" {{ old('devise', $facture->devise) == 'EUR' ? 'selected' : '' }}>EUR</option>
                </select>
            </div>

            {{-- Dates --}}
            <div class="col-md-4">
                <label class="form-label">Date de facture *</label>
                <input type="date" name="date_facture" class="form-control"
                       value="{{ old('date_facture', $facture->date_facture->format('Y-m-d')) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Date d'achat *</label>
                <input type="date" name="date_achat" class="form-control"
                       value="{{ old('date_achat', $facture->date_achat->format('Y-m-d')) }}" required>
            </div>

            {{-- MHT --}}
            <div class="col-md-3">
                <label class="form-label">MHT *</label>
                <input type="text" name="mht" id="mht" class="form-control"
                       value="{{ old('mht', number_format($facture->mht, 3, ',', ' ')) }}" required>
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
                           value="{{ old($field.'_percent', 0) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ $label }} (valeur)</label>
                    <input type="text" id="{{ $field }}_value" class="form-control"
                           value="{{ old($field, number_format($facture->$field, 3, ',', ' ')) }}" readonly>
                    <input type="hidden" name="{{ $field }}" id="{{ $field }}_hidden"
                           value="{{ old($field, $facture->$field) }}">
                </div>
            @endforeach

            {{-- MHT NET --}}
            <div class="col-md-3">
                <label class="form-label">MHT NET (calculé)</label>
                <input type="text" id="mht_net" class="form-control"
                       value="{{ old('mht_net', number_format($facture->mht_net, 3, ',', ' ')) }}" readonly>
                <input type="hidden" name="mht_net" id="mht_net_hidden"
                       value="{{ old('mht_net', $facture->mht_net) }}">
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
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

    const parseFrenchNumber = val => parseFloat(val?.toString().replace(',', '.').replace(' ', '')) || 0;
    const formatFrenchRounded3 = val => {
        val = Number(val) || 0;
        // arrondir à 3 décimales
        return (Math.round(val * 1000)/1000).toLocaleString('fr-FR', {
            minimumFractionDigits: 3,
            maximumFractionDigits: 3
        });
    };

    const calculateValues = () => {
        let mht = parseFrenchNumber(mhtInput.value);
        let signe = (sensSelect.value === 'avoir') ? -1 : 1;

        // On prend valeur absolue pour appliquer les remises, le signe est appliqué après
        mht = Math.abs(mht) * signe;

        let totalRemises = 0;
        percentFields.forEach(f => {
            const pct = parseFrenchNumber(f.value);
            const target = document.getElementById(f.dataset.target);
            const hidden = document.getElementById(f.dataset.target.replace('_value','_hidden'));
            const value = (pct/100) * Math.abs(mht);
            target.value = formatFrenchRounded3(value);
            hidden.value = value;
            totalRemises += value;
        });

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
