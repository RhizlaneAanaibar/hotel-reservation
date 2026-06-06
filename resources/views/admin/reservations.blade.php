@extends('layouts.admin')

@section('page-title', 'Gestion Réservations')

@section('admin-content')
<div class="admin-section">
    <div class="section-header">
        <div class="section-title">
            <h2><i class="bi bi-calendar-check"></i> Réservations</h2>
            <p class="section-subtitle">Gérez toutes les réservations des clients</p>
        </div>
        <div class="section-actions">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" class="form-control" placeholder="Rechercher...">
            </div>
        </div>
    </div>

    <div class="table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Hôtel/Chambre</th>
                    <th>Dates</th>
                    <th>Statut</th>
                    <th>Paiement</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservations as $res)
                    <tr>
                        <td>
                            <strong>{{ $res->user->name }}</strong>
                            <br>
                            <small>{{ $res->user->email }}</small>
                        </td>
                        <td>
                            <strong>{{ $res->chambre->hotel->nom }}</strong>
                            <br>
                            <small>Chambre {{ $res->chambre->numero }} - {{ $res->chambre->type }}</small>
                        </td>
                        <td>
                            {{ optional($res->date_debut)->format('d/m/Y') ?? '-' }} <br>
                            à <br>
                            {{ optional($res->date_fin)->format('d/m/Y') ?? '-' }}
                        </td>
                        <td>
                            <span class="badge badge-info">{{ ucfirst($res->statut) }}</span>
                        </td>
                        <td>
                            @if($res->paiement)
                                @if($res->paiement->statut === 'reussi')
                                    <span class="badge badge-success">✓ Payé</span>
                                @else
                                    <span class="badge badge-warning">⏱ En Attente</span>
                                @endif
                            @else
                                <span class="badge badge-secondary">Non payé</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.reservations.show', $res) }}" class="btn-icon btn-sm" title="Voir">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Aucune réservation trouvée
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $reservations->links() }}
</div>

<style>
    .admin-section {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 20px;
    }

    .section-title h2 {
        margin: 0;
        font-size: 24px;
        color: #333;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-title h2 i {
        color: #17a2b8;
    }

    .section-subtitle {
        margin: 5px 0 0 0;
        color: #666;
        font-size: 14px;
    }

    .section-actions {
        display: flex;
        gap: 10px;
    }

    .search-box {
        position: relative;
        min-width: 250px;
    }

    .search-box i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
    }

    .search-box input {
        padding-left: 36px;
        border: 1px solid #ddd;
        border-radius: 6px;
        height: 38px;
    }

    .table-container {
        overflow-x: auto;
        margin-bottom: 20px;
    }

    .admin-table {
        width: 100%;
        border-collapse: collapse;
    }

    .admin-table thead {
        background: #f8f9fa;
        border-bottom: 2px solid #e9ecef;
    }

    .admin-table th {
        padding: 12px 15px;
        text-align: left;
        font-weight: 600;
        color: #666;
        font-size: 13px;
        text-transform: uppercase;
    }

    .admin-table td {
        padding: 15px;
        border-bottom: 1px solid #f0f0f0;
    }

    .admin-table tbody tr:hover {
        background: #fafafa;
    }

    .badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-info {
        background: #cce5ff;
        color: #004085;
    }

    .badge-success {
        background: #d4edda;
        color: #155724;
    }

    .badge-warning {
        background: #fff3cd;
        color: #856404;
    }

    .badge-secondary {
        background: #e2e3e5;
        color: #383d41;
    }

    .btn-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 6px;
        border: none;
        background: #f0f1ff;
        color: #667eea;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.2s;
    }

    .btn-icon:hover {
        background: #667eea;
        color: white;
    }

    .btn-sm {
        font-size: 14px;
    }

    .text-center {
        text-align: center;
    }

    .text-muted {
        color: #999;
    }

    .py-4 {
        padding: 30px 0;
    }
</style>
@endsection
