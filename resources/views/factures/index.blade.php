@extends('layouts.app')

@section('title', 'Liste des Factures')

@section('content')
@php
    /**
     * Formater un nombre à 3 décimales en notation française
     */
    $format_fr_number_3dec = function($number) {
        if ($number === null || $number === '') return '0,000';
        $sign = $number < 0 ? '-' : '';
        $number = abs($number);
        $parts = explode('.', (string)$number);
        $intPart = number_format((int)$parts[0], 0, '', ' ');
        $decPart = substr($parts[1] ?? '', 0, 3);
        $decPart = str_pad($decPart, 3, '0');
        return $sign . $intPart . ',' . $decPart;
    };

    // Initialisation du total
    $total_mht_net = 0;
@endphp

<div class="container py-4" style="max-width: 1200px;">
    <h2 class="mb-4 text-primary"><i class="fas fa-file-invoice me-2"></i> Liste des Factures</h2>

    {{-- Filtre --}}
    <form method="GET" action="{{ route('factures.index') }}" class="row g-3 mb-4 bg-light p-3 rounded shadow-sm">
        <div class="col-md-4">
            <label for="client_id" class="form-label">Client / BPR</label>
            <select name="client_id" id="client_id" class="form-select">
                <option value="">Tous les clients</option>
                @foreach ($clients as $client)
                    <option value="{{ $client->id }}" {{ request('client_id') == $client->id ? 'selected' : '' }}>
                        [{{ $client->bpr }}] {{ $client->raison_sociale }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label for="date_debut" class="form-label">Date début</label>
            <input type="date" name="date_debut" id="date_debut" class="form-control" value="{{ request('date_debut') }}">
        </div>
        <div class="col-md-3">
            <label for="date_fin" class="form-label">Date fin</label>
            <input type="date" name="date_fin" id="date_fin" class="form-control" value="{{ request('date_fin') }}">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-1"></i> Filtrer</button>
        </div>
    </form>

    {{-- Ajouter une facture --}}
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('factures.create') }}" class="btn btn-success">
            <i class="fas fa-plus me-1"></i> Ajouter une facture
        </a>
    </div>

    {{-- Tableau des factures --}}
    <div class="table-responsive shadow-sm">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light text-center">
                <tr>
                    <th>#</th>
                    <th>Client / BPR</th>
                    <th>Date facture</th>
                    <th>Date achat</th>
                    <th>Sens</th>
                    <th>Devise</th>
                    <th>MHT</th>
                    <th>RH</th>
                    <th>Remise PROMO</th>
                    <th>Remise Spéciale</th>
                    <th>Promo GMS</th>
                    <th>Escompte</th>
                    <th>MHT NET</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($factures as $f)
                    @php
                        $signe = strtolower($f->sens) === 'avoir' ? -1 : 1;

                        $mht_signe         = $f->mht * $signe;
                        $rh                = $f->rh;
                        $remise_PROMO      = $f->remise_PROMO;
                        $remise_speciale   = $f->remise_speciale;
                        $promo_gms         = $f->promo_gms;
                        $escompte          = $f->escompte;

                        $mht_net_calc = $mht_signe - $rh - $remise_PROMO - $remise_speciale - $promo_gms - $escompte;

                        $total_mht_net += $mht_net_calc;
                    @endphp
                    <tr>
                        <td class="text-center">{{ $f->id }}</td>
                        <td>
                            [{{ $f->client->bpr ?? '-' }}] {{ $f->client->raison_sociale ?? '-' }}
                        </td>
                        <td class="text-center">
                            {{ $f->date_facture ? \Carbon\Carbon::parse($f->date_facture)->format('d/m/Y') : '-' }}
                        </td>
                        <td class="text-center">
                            {{ $f->date_achat ? \Carbon\Carbon::parse($f->date_achat)->format('d/m/Y') : '-' }}
                        </td>
                        <td class="text-center">
                            <span class="badge bg-{{ $signe > 0 ? 'success' : 'danger' }}">
                                {{ ucfirst($f->sens) }}
                            </span>
                        </td>
                        <td class="text-center">{{ $f->devise }}</td>
                        <td class="text-end">{{ $format_fr_number_3dec($mht_signe) }}</td>
                        <td class="text-end">{{ $format_fr_number_3dec($rh) }}</td>
                        <td class="text-end">{{ $format_fr_number_3dec($remise_PROMO) }}</td>
                        <td class="text-end">{{ $format_fr_number_3dec($remise_speciale) }}</td>
                        <td class="text-end">{{ $format_fr_number_3dec($promo_gms) }}</td>
                        <td class="text-end">{{ $format_fr_number_3dec($escompte) }}</td>
                        <td class="text-end fw-bold {{ $mht_net_calc < 0 ? 'text-danger' : 'text-success' }}">
                            {{ $format_fr_number_3dec($mht_net_calc) }}
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('factures.show', $f->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('factures.edit', $f->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('factures.destroy', $f->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette facture ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="14" class="text-center text-muted">Aucune facture trouvée.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="table-secondary fw-bold text-end">
                    <td colspan="12">Total MHT NET :</td>
                    <td class="{{ $total_mht_net < 0 ? 'text-danger' : 'text-success' }}">
                        {{ $format_fr_number_3dec($total_mht_net) }}
                    </td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $factures->links() }}
    </div>
</div>
@endsection
