@extends('layouts.app')

@section('title', 'Détails de la Visite Merch')

@section('content')
<div class="container py-4" style="max-width: 1000px;">
    <h2 class="mb-4 text-primary d-flex align-items-center">
        <i class="bi bi-person-workspace me-2"></i> Détails de la Visite Merch
    </h2>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="fw-bold text-muted">Client (BPR) :</label>
                    <div>{{ $visite->client->bpr ?? '-' }} - {{ $visite->client->nom_societe ?? '-' }}</div>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold text-muted">Date :</label>
                    <div>{{ $visite->date ? $visite->date->format('d/m/Y') : '-' }}</div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="fw-bold text-muted">Code Merch :</label>
                    <div>{{ $visite->code_merch }}</div>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold text-muted">Nom :</label>
                    <div>{{ $visite->nom }}</div>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold text-muted">Prénom :</label>
                    <div>{{ $visite->prenom }}</div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="fw-bold text-muted">CIN :</label>
                    <div>{{ $visite->cin }}</div>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold text-muted">Téléphone :</label>
                    <div>{{ $visite->telephone }}</div>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold text-muted">Heures :</label>
                    <div>{{ number_format($visite->heures, 2, ',', ' ') }}</div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="fw-bold text-muted">Tarif :</label>
                    <div>{{ number_format($visite->tarif, 3, ',', ' ') }} TND</div>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold text-muted">Total :</label>
                    <div class="fw-bold text-success fs-5">
                        {{ number_format($visite->total, 3, ',', ' ') }} TND
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="mt-4 d-flex justify-content-between">
        <a href="{{ route('visites-merch.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left-circle"></i> Retour
        </a>
        <a href="{{ route('visites-merch.edit', $visite->id) }}" class="btn btn-warning">
            <i class="bi bi-pencil-square"></i> Modifier
        </a>
    </div>
</div>
@endsection
