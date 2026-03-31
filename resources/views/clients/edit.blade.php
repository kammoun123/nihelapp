@extends('layouts.app')

@section('title', 'Modifier un client')

@section('content')
<h1 class="mb-4">Modifier le client</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Veuillez corriger les erreurs suivantes :</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('clients.update', $client) }}" method="POST" class="shadow-sm p-4 bg-white rounded">
    @csrf
    @method('PUT')

    <div class="row g-3">
        <div class="col-md-6">
            <label for="bpr" class="form-label">BPR *</label>
            <input type="text" name="bpr" id="bpr" class="form-control" value="{{ old('bpr', $client->bpr) }}" required>
        </div>

        <div class="col-md-6">
            <label for="raison_sociale" class="form-label">Raison Sociale *</label>
            <input type="text" name="raison_sociale" id="raison_sociale" class="form-control" value="{{ old('raison_sociale', $client->raison_sociale) }}" required>
        </div>

        <div class="col-md-6">
            <label for="telephone" class="form-label">Téléphone *</label>
            <input type="tel" name="telephone" id="telephone" class="form-control" value="{{ old('telephone', $client->telephone) }}" required>
        </div>

        <div class="col-md-6">
            <label for="adresse" class="form-label">Adresse *</label>
            <input type="text" name="adresse" id="adresse" class="form-control" value="{{ old('adresse', $client->adresse) }}" required>
        </div>

        <div class="col-md-6">
            <label for="ville" class="form-label">Ville *</label>
            <input type="text" name="ville" id="ville" class="form-control" value="{{ old('ville', $client->ville) }}" required>
        </div>

        <div class="col-md-6">
            <label for="gouvernorat" class="form-label">Gouvernorat *</label>
            <input type="text" name="gouvernorat" id="gouvernorat" class="form-control" value="{{ old('gouvernorat', $client->gouvernorat) }}" required>
        </div>

        <div class="col-md-6">
            <label for="date_creation" class="form-label">Date de création *</label>
            <input type="date" name="date_creation" id="date_creation" class="form-control" value="{{ old('date_creation', $client->date_creation->format('Y-m-d')) }}" required>
        </div>
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Mettre à jour
        </button>
        <a href="{{ route('clients.index') }}" class="btn btn-secondary ms-2">Annuler</a>
    </div>
</form>
@endsection
