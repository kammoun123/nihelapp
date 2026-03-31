@extends('layouts.app')

@section('title', 'Synthèse des Activités')

@section('content')
    <div class="container py-4" style="max-width: 1600px;">
        <!-- En-tête -->
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
            <div>
                <h1 class="text-primary display-5 fw-bold mb-1">
                    <i class="fas fa-chart-line me-2"></i> Synthèse des Activités
                </h1>
                <p class="text-muted">Analyse consolidée des performances par période</p>
            </div>
            <div class="bg-primary bg-opacity-10 p-2 rounded-3 text-center" style="min-width: 220px;">
                <div class="text-primary fw-medium">Période sélectionnée</div>
                <div class="fw-bold" id="periode-affichee">
                    @if(request('date_debut') && request('date_fin'))
                        Du {{ \Carbon\Carbon::parse(request('date_debut'))->format('d/m/Y') }}
                        au {{ \Carbon\Carbon::parse(request('date_fin'))->format('d/m/Y') }}
                    @else
                        Toutes périodes
                    @endif
                </div>
            </div>
        </div>

        <!-- Filtres -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label for="date_debut" class="form-label fw-medium">Date début</label>
                        <input type="date" id="date_debut" name="date_debut" class="form-control"
                            value="{{ request('date_debut') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="date_fin" class="form-label fw-medium">Date fin</label>
                        <input type="date" id="date_fin" name="date_fin" class="form-control"
                            value="{{ request('date_fin') }}">
                    </div>
                    <div class="col-md-4">
                        <label for="client_id" class="form-label fw-medium">Client (BPR)</label>
                        <select id="client_id" name="client_id" class="form-select">
                            <option value="">Tous les clients</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" {{ request('client_id') == $client->id ? 'selected' : '' }}>
                                    {{ $client->bpr }} - {{ $client->raison_sociale }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-2"></i> Filtrer
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @php
            // Fonctions utiles
            if (!function_exists('format_fr')) {
                function format_fr($valeur, $decimals = 3)
                {
                    $valeur = floatval($valeur);
                    $sign = ($valeur < 0) ? '-' : '';
                    return $sign . number_format(abs($valeur), $decimals, ',', ' ');
                }
            }

            if (!function_exists('pourcentageParCAHTVA')) {
                function pourcentageParCAHTVA($valeur, $caHTVA)
                {
                    return ($caHTVA != 0) ? format_fr(($valeur / $caHTVA) * 100, 2) : '0,00';
                }
            }

            // Données pour les cartes
            $cards = [
                ['title' => "CA HTVA", 'icon' => 'fas fa-receipt', 'value' => $caHTVA ?? 0, 'border' => 'primary', 'text' => 'primary'],
                ['title' => "Visites Merch", 'icon' => 'fas fa-store', 'value' => $totalVisitesMerch ?? 0, 'border' => 'success', 'text' => 'success'],
                ['title' => "Visites Promo", 'icon' => 'fas fa-users', 'value' => $totalVisitesPromo ?? 0, 'border' => 'info', 'text' => 'info'],
                ['title' => "Échantillons", 'icon' => 'fas fa-gift', 'value' => $totalEchantillons ?? 0, 'border' => 'warning', 'text' => 'warning'],
                ['title' => "Produits marketing", 'icon' => 'fas fa-bullhorn', 'value' => $totalProduitsMarketing ?? 0, 'border' => 'danger', 'text' => 'danger'],
            ];

            $totalGeneral = ($caHTVA ?? 0) + ($totalVisitesMerch ?? 0) + ($totalVisitesPromo ?? 0) + ($totalEchantillons ?? 0) + ($totalProduitsMarketing ?? 0);
        @endphp

        <!-- Cartes -->
        <div class="row">
            @foreach($cards as $card)
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card border-{{ $card['border'] }} h-100">
                        <div class="card-body">
                            <h5 class="card-title text-{{ $card['text'] }}">
                                <i class="{{ $card['icon'] }} me-2"></i>{{ $card['title'] }}
                            </h5>
                            <div class="d-flex justify-content-between align-items-center">
                                <h2 class="mb-0">{{ format_fr($card['value']) }} DT</h2>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Tableau Détails -->
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0">Détails par catégorie</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Catégorie</th>
                                <th class="text-end">Montant (DT)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Chiffre d'affaires HTVA</td>
                                <td class="text-end fw-bold">{{ format_fr($caHTVA ?? 0) }} DT</td>
                            </tr>
                            <tr>
                                <td>Visites Merchandising</td>
                                <td class="text-end">{{ format_fr($totalVisitesMerch ?? 0) }}</td>
                            </tr>
                            <tr>
                                <td>Visites Promotrices</td>
                                <td class="text-end">{{ format_fr($totalVisitesPromo ?? 0) }}</td>
                            </tr>
                            <tr>
                                <td>Échantillons distribués</td>
                                <td class="text-end">{{ format_fr($totalEchantillons ?? 0) }}</td>
                            </tr>
                            <tr>
                                <td>Produits marketing</td>
                                <td class="text-end">{{ format_fr($totalProduitsMarketing ?? 0) }}</td>
                            </tr>
                            <tr class="table-active">
                                <td class="fw-bold">Total général</td>
                                <td class="text-end fw-bold">{{ format_fr($totalGeneral) }} DT</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tableau Pourcentages -->
        <div class="card shadow-sm mt-4">
            <div class="card-header bg-light">
                <h5>Pourcentages par catégorie (par rapport au CA HTVA)</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered text-end align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-start">Catégorie</th>
                                <th>Total (DT)</th>
                                <th>% du CA HTVA</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-start">Chiffre d'affaires HTVA</td>
                                <td>{{ format_fr($caHTVA ?? 0) }}</td>
                                <td><span class="badge bg-secondary">100,00 %</span></td>
                            </tr>
                            <tr>
                                <td class="text-start">Visites Merchandising</td>
                                <td>{{ format_fr($totalVisitesMerch ?? 0) }}</td>
                                <td><span
                                        class="badge bg-success text-white">{{ pourcentageParCAHTVA($totalVisitesMerch ?? 0, $caHTVA ?? 0) }}
                                        %</span></td>
                            </tr>
                            <tr>
                                <td class="text-start">Visites Promotrices</td>
                                <td>{{ format_fr($totalVisitesPromo ?? 0) }}</td>
                                <td><span
                                        class="badge bg-info text-dark">{{ pourcentageParCAHTVA($totalVisitesPromo ?? 0, $caHTVA ?? 0) }}
                                        %</span></td>
                            </tr>
                            <tr>
                                <td class="text-start">Échantillons distribués</td>
                                <td>{{ format_fr($totalEchantillons ?? 0) }}</td>
                                <td><span
                                        class="badge bg-warning text-dark">{{ pourcentageParCAHTVA($totalEchantillons ?? 0, $caHTVA ?? 0) }}
                                        %</span></td>
                            </tr>
                            <tr>
                                <td class="text-start">Produits marketing</td>
                                <td>{{ format_fr($totalProduitsMarketing ?? 0) }}</td>
                                <td><span
                                        class="badge bg-danger">{{ pourcentageParCAHTVA($totalProduitsMarketing ?? 0, $caHTVA ?? 0) }}
                                        %</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function updatePeriodeAffichee() {
                const dateDebut = document.getElementById('date_debut').value;
                const dateFin = document.getElementById('date_fin').value;

                if (dateDebut && dateFin) {
                    const options = { day: '2-digit', month: '2-digit', year: 'numeric' };
                    const debut = new Date(dateDebut).toLocaleDateString('fr-FR', options);
                    const fin = new Date(dateFin).toLocaleDateString('fr-FR', options);
                    document.getElementById('periode-affichee').textContent = `Du ${debut} au ${fin}`;
                } else {
                    document.getElementById('periode-affichee').textContent = 'Toutes périodes';
                }
            }

            document.getElementById('date_debut').addEventListener('change', updatePeriodeAffichee);
            document.getElementById('date_fin').addEventListener('change', updatePeriodeAffichee);
        });
    </script>
@endsection