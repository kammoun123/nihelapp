@extends('layouts.app')

@section('title', 'Liste des clients')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="text-primary fw-bold"><i class="bi bi-people"></i> Liste des clients</h1>
        <a href="{{ route('clients.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Ajouter un client
        </a>
    </div>

    {{-- Message de succès --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    {{-- Tableau --}}
    <div class="table-responsive shadow-sm border rounded">
        <table class="table table-bordered table-striped table-hover align-middle mb-0">
            <thead class="table-light">
                <tr class="text-center">
                    <th>BPR</th>
                    <th>Raison Sociale</th>
                    <th>Téléphone</th>
                    <th>Adresse</th>
                    <th>Ville</th>
                    <th>Gouvernorat</th>
                    <th>Date de création</th>
                    <th style="width: 140px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($clients as $client)
                <tr>
                    <td>{{ $client->bpr }}</td>
                    <td>{{ $client->raison_sociale }}</td>
                    <td>{{ $client->telephone }}</td>
                    <td>{{ $client->adresse }}</td>
                    <td>{{ $client->ville }}</td>
                    <td>{{ $client->gouvernorat }}</td>
                    <td>{{ \Carbon\Carbon::parse($client->date_creation)->format('d/m/Y') }}</td>
                    <td class="text-center">
                        <a href="{{ route('clients.show', $client) }}" class="btn btn-outline-info btn-sm me-1" title="Voir">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('clients.edit', $client) }}" class="btn btn-outline-warning btn-sm me-1" title="Modifier">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <form action="{{ route('clients.destroy', $client) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirmer la suppression ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Supprimer">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center fst-italic text-muted">Aucun client trouvé.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
