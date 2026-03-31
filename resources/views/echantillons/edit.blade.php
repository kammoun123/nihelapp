@extends('layouts.app')

@section('title', 'Modifier la Facture')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Modifier la Facture #{{ $facture->id }}</h4>
        </div>
        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Veuillez corriger les erreurs :</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('factures.update', $facture->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <!-- Client -->
                    <div class="col-md-4">
                        <label class="form-label">Client / BPR *</label>
                        <select name="client_id" class="form-select" required>
                            <option value="">Choisir client…</option>
                            @foreach($clients as $c)
                                <option value="{{ $c->id }}" {{ $facture->client_id == $c->id ? 'selected' : '' }}>
                                    [{{ $c->bpr }}] {{ $c->raison_sociale }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Sens -->
                    <div class="col-md-2">
                        <label class="form-label">Sens</label>
                        <select name="sens" id="sens" class="form-select">
                            <option value="facture" {{ $facture->sens == 'facture' ? 'selected' : '' }}>Facture</option>
                            <option value="avoir" {{ $facture->sens == 'avoir' ? 'selected' : '' }}>Avoir</option>
                        </select>
                    </div>

                    <!-- Devise -->
                    <div class="col-md-2">
                        <label class="form-label">Devise</label>
                        <select name="devise" id="devise" class="form-select">
                            <option value="DT" {{ $facture->devise == 'DT' ? 'selected' : '' }}>DT</option>
                            <option value="EUR" {{ $facture->devise == 'EUR' ? 'selected' : '' }}>EUR</option>
                        </select>
                    </div>

                    <!-- Date Facture -->
                    <div class="col-md-4">
                        <label class="form-label">Date de facture *</label>
                        <input type="date" name="date_facture" class="form-control" value="{{ $facture->date_facture }}" required>
                    </div>

                    <!-- Date Achat -->
                    <div class="col-md-4">
                        <label class="form-label">Date d'achat *</label>
                        <input type="date" name="date_achat" class="form-control" value="{{ $facture->date_achat }}" required>
                    </div>

                    <!-- MHT -->
                    <div class="col-md-3">
                        <label class="form-label">MHT *</label>
                        <input type="text" name="mht" id="mht" class="form-control"
                               value="{{ number_format($facture->mht, 3, ',', '') }}"
                               pattern="^-?\d+([.,]\d{1,3})?$" required>
                    </div>

                    @php
                        $remises = [
                            'rh' => 'RH',
                            'remise_PROMO' => 'Remise PROMO',
                            'remise_speciale' => 'Remise Spéciale',
                            'promo_gms' => 'Promo GMS',
                            'escompte' => 'Escompte',
                        ];
                    @endphp

                    @foreach($remises as $field => $label)
                        @php
                            $percentValue = $facture->mht != 0 ? ($facture->$field * 100 / abs($facture->mht)) : 0;
                        @endphp
                        <div class="col-md-3">
                            <label class="form-label">{{ $label }} (%)</label>
                            <input type="number" step="0.01" min="0" max="100"
                                   class="form-control percent-field"
                                   data-target="{{ $field }}_value"
                                   value="{{ number_format($percentValue, 2, ',', '') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">{{ $label }} (valeur)</label>
                            <input type="text" id="{{ $field }}_value" class="form-control"
                                   value="{{ number_format($facture->$field, 3, ',', '') }}" readonly>
                            <input type="hidden" name="{{ $field }}" id="{{ $field }}_hidden"
                                   value="{{ $facture->$field }}">
                        </div>
                    @endforeach

                    <!-- MHT NET -->
                    <div class="col-md-3">
                        <label class="form-label">MHT NET (calculé)</label>
                        <input type="text" id="mht_net" class="form-control"
                               value="{{ number_format($facture->mht_net, 3, ',', '') }}" readonly>
                        <input type="hidden" name="mht_net" id="mht_net_hidden" value="{{ $facture->mht_net }}">
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-success">Mettre à jour</button>
                    <a href="{{ route('factures.index') }}" class="btn btn-secondary ms-2">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const mhtInput = document.getElementById('mht');
    const sensSelect = document.getElementById('sens');
    const deviseSelect = document.getElementById('devise');
    const percentFields = document.querySelectorAll('.percent-field');
    const mhtNetInput = document.getElementById('mht_net');
    const mhtNetHidden = document.getElementById('mht_net_hidden');

    const deviseRates = { 'DT': 1, 'EUR': 3.3 };

    function parseFrenchNumber(value) {
        return parseFloat((value || '0').toString().replace(',', '.')) || 0;
    }

    function formatFrenchNumber(value, decimals = 3) {
        let num = parseFloat(value);
        if (isNaN(num)) num = 0;
        let fixed = num.toFixed(decimals);
        fixed = fixed.replace(/\.?0+$/, '');
        return fixed.replace('.', ',');
    }

    function updateValues() {
        let mht = parseFrenchNumber(mhtInput.value);
        const sens = sensSelect.value;
        const devise = deviseSelect.value;
        const sensCoef = sens === 'avoir' ? -1 : 1;
        const deviseCoef = deviseRates[devise] || 1;

        let totalRemises = 0;

        percentFields.forEach(field => {
            const percent = parseFrenchNumber(field.value);
            const target = document.getElementById(field.dataset.target);
            const hidden = document.getElementById(field.dataset.target.replace('_value','_hidden'));
            const remiseValue = (percent / 100) * Math.abs(mht);
            const remiseFinal = remiseValue * sensCoef;

            target.value = formatFrenchNumber(remiseFinal);
            hidden.value = remiseFinal.toFixed(3);

            totalRemises += remiseValue;
        });

        const mhtNet = (Math.abs(mht) - totalRemises) * sensCoef * deviseCoef;
        mhtNetInput.value = formatFrenchNumber(mhtNet);
        mhtNetHidden.value = mhtNet.toFixed(3);
    }

    [mhtInput, sensSelect, deviseSelect].forEach(el => {
        el.addEventListener('input', updateValues);
        el.addEventListener('change', updateValues);
    });

    percentFields.forEach(field => {
        field.addEventListener('input', updateValues);
        field.addEventListener('change', updateValues);
    });

    document.querySelector('form').addEventListener('submit', function () {
        function toEnglishNumber(value) {
            return (value || '').toString().replace(',', '.');
        }
        mhtInput.value = toEnglishNumber(mhtInput.value);
        percentFields.forEach(field => {
            field.value = toEnglishNumber(field.value);
        });
    });

    updateValues();
});
</script>
@endsection
