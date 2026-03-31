@extends('layouts.app')

@section('title', 'Détails Visite Merch')

@section('content')
<div class="container py-4" style="max-width: 1000px;">
    <h2 class="mb-4 text-primary d-flex align-items-center">
        <i class="bi bi-person-lines-fill me-2"></i> Détails de la Visite Merch
    </h2>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="fw-bold text-muted">Date :</label>
                    <div>{{ \Carbon\Carbon::parse($visiteMerch->date)->format('d/m/Y') }}</div>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold text-muted">Client (BPR) :</label>
                    <div>{{ $visiteMerch->client?->bpr }} - {{ $visiteMerch->client?->nom }}</div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="fw-bold text-muted">Code Merch :</label>
                    <div>{{ $visiteMerch->code_merch }}</div>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold text-muted">Nom :</label>
                    <div>{{ $visiteMerch->nom }}</div>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold text-muted">Prénom :</label>
                    <div>{{ $visiteMerch->prenom }}</div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="fw-bold text-muted">CIN :</label>
                    <div>{{ $visiteMerch->cin }}</div>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold text-muted">Téléphone :</label>
                    <div>{{ $visiteMerch->telephone }}</div>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold text-muted">Heures :</label>
                    <div>{{ number_format($visiteMerch->heures, 2, ',', ' ') }}</div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="fw-bold text-muted">Tarif :</label>
                    <div>{{ number_format($visiteMerch->tarif, 3, ',', ' ') }} TND</div>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold text-muted">Total :</label>
                    <div class="fw-bold text-success fs-5">{{ number_format($visiteMerch->total, 3, ',', ' ') }} TND</div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-between">
        <a href="{{ route('visite-merch.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left-circle"></i> Retour
        </a>

        <a href="{{ route('visite-merch.edit', $visiteMerch->id) }}" class="btn btn-warning">
            <i class="bi bi-pencil-square"></i> Modifier
        </a>
    </div>
</div>
@endsection
    