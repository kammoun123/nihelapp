@extends('layouts.app')

@section('title', 'Modifier Visite Promotrice')

@section('content')
<div class="container">
    <h2 class="mb-4 text-warning">Modifier une Visite Promotrice</h2>

    <form action="{{ route('visite-promotrice.update', $visite->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Date</label>
                <input type="date" name="date" class="form-control" value="{{ $visite->date }}" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Code Promotrice</label>
                <input type="text" name="code_promotrice" class="form-control" value="{{ $visite->code_promotrice }}" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Client (BPR)</label>
                <select name="client_id" class="form-control" required>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" @if($visite->client_id == $client->id) selected @endif>
                            {{ $client->bpr }} - {{ $client->raison_sociale }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label>Nom</label>
                <input type="text" name="nom" class="form-control" value="{{ $visite->nom }}" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Prénom</label>
                <input type="text" name="prenom" class="form-control" value="{{ $visite->prenom }}" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Heures</label>
                <input type="number" step="0.1" name="heures" id="heures" class="form-control" value="{{ $visite->heures }}" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Tarif</label>
                <input type="number" step="0.1" name="tarif" id="tarif" class="form-control" value="{{ $visite->tarif }}" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Total</label>
                <input type="number" step="0.01" name="total" id="total" class="form-control" value="{{ $visite->total }}" readonly>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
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

    window.addEventListener('load', calculeTotal);
</script>
@endsection
