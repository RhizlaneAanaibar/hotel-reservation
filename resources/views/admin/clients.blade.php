@extends('layouts.admin')

@section('page-title', 'Gestion Clients')

@section('admin-content')
<div class="admin-section">
    <div class="section-header">
        <div class="section-title">
            <h2><i class="bi bi-people"></i> Clients</h2>
            <p class="section-subtitle">Gérez tous les clients inscrits</p>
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
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Réservations</th>
                    <th>Inscrit le</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clients as $client)
                    <tr>
                        <td>
                            <strong>{{ $client->name }}</strong>
                        </td>
                        <td>{{ $client->email }}</td>
                        <td>
                            <span class="badge badge-primary">
                                {{ $client->reservations_count }}
                            </span>
                        </td>
                        <td>{{ $client->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('admin.clients.show', $client) }}" class="btn-icon btn-sm" title="Voir">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Aucun client trouvé
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $clients->links() }}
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
        color: #667eea;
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

    .badge-primary {
        background: #cce5ff;
        color: #004085;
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