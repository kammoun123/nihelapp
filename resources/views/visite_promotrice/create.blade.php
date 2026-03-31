@extends('layouts.app')

@section('title', 'Ajouter Visite Promotrice')

@section('content')
<div class="container">
    <h2 class="mb-4 text-success">Ajouter une Visite Promotrice</h2>

    <form action="{{ route('visite-promotrice.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Date</label>
                <input type="date" name="date" class="form-control" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Code Promotrice</label>
                <input type="text" name="code_promotrice" class="form-control" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Client (BPR)</label>
                <select name="client_id" class="form-control" required>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}">{{ $client->bpr }} - {{ $client->raison_sociale }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label>Nom</label>
                <input type="text" name="nom" class="form-control" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Prénom</label>
                <input type="text" name="prenom" class="form-control" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Heures</label>
                <input type="number" step="0.1" name="heures" id="heures" class="form-control" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Tarif</label>
                <input type="number" step="0.1" name="tarif" id="tarif" class="form-control" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Total</label>
                <input type="number" step="0.01" name="total" id="total" class="form-control" readonly>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>

<script>
    const heures = document.getElementById('heures');
    const tarif = document.getElementById('tarif');
    const total = document.getElementById('total');

    function calculeTotal() {
        const h = parseFloat(heures.value) || 0;
        const t = parseFloat(tarif.value) || 0;
        total.value = (h * t).toFixed(2);
    }

    heures.addEventListener('input', calculeTotal);
    tarif.addEventListener('input', calculeTotal);
</script>
@endsection
