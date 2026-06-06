@extends('layouts.admin')

@section('page-title', 'Détail Paiement')

@section('admin-content')
<div class="back-button">
    <a href="{{ route('admin.paiements.index') }}" class="btn-back">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="admin-section">
    <div class="section-header">
        <div class="section-title">
            <h2><i class="bi bi-cash-stack"></i> Paiement #{{ $paiement->reference }}</h2>
            <p class="section-subtitle">Détails du paiement</p>
        </div>
        <div class="status-badge">
            @if($paiement->statut === 'reussi')
                <span class="badge badge-success">✓ Réussi</span>
            @elseif($paiement->statut === 'en_attente')
                <span class="badge badge-warning">⏱ En Attente</span>
            @else
                <span class="badge badge-danger">✗ Échoué</span>
            @endif
        </div>
    </div>

    <div class="details-grid">
        {{-- Informations Paiement --}}
        <div class="details-card">
            <h3 class="card-title">Informations Paiement</h3>
            <div class="details-group">
                <div class="detail-row">
                    <span class="detail-label">Référence</span>
                    <span class="detail-value code-ref">{{ $paiement->reference }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Montant</span>
                    <span class="detail-value price">{{ number_format($paiement->montant, 2) }} MAD</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Méthode</span>
                    <span class="detail-value">{{ ucfirst($paiement->methode) }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Date</span>
                    <span class="detail-value">{{ optional($paiement->date_paiement)->format('d/m/Y H:i:s') ?? '-' }}</span>
                </div>
            </div>
        </div>

        {{-- Client --}}
        <div class="details-card">
            <h3 class="card-title">Client</h3>
            <div class="details-group">
                <div class="detail-row">
                    <span class="detail-label">Nom</span>
                    <span class="detail-value">{{ $paiement->reservation->user->name }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Email</span>
                    <span class="detail-value">{{ $paiement->reservation->user->email }}</span>
                </div>
            </div>
        </div>

        {{-- Réservation --}}
        <div class="details-card">
            <h3 class="card-title">Réservation</h3>
            <div class="details-group">
                <div class="detail-row">
                    <span class="detail-label">Hôtel</span>
                    <span class="detail-value">{{ $paiement->reservation->chambre->hotel->nom }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Chambre</span>
                    <span class="detail-value">{{ $paiement->reservation->chambre->numero }} - {{ $paiement->reservation->chambre->type }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Date d'arrivée</span>
                    <span class="detail-value">{{ optional($paiement->reservation->date_debut)->format('d/m/Y') ?? '-' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Date de départ</span>
                    <span class="detail-value">{{ optional($paiement->reservation->date_fin)->format('d/m/Y') ?? '-' }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Modifier Statut --}}
    <div class="details-card full-width">
        <h3 class="card-title">Modifier le Statut</h3>
        <form action="{{ route('admin.paiements.update', $paiement) }}" method="POST" class="status-form">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label class="form-label">Statut</label>
                <select name="statut" class="form-control">
                    <option value="en_attente" {{ $paiement->statut === 'en_attente' ? 'selected' : '' }}>En Attente</option>
                    <option value="reussi" {{ $paiement->statut === 'reussi' ? 'selected' : '' }}>Réussi</option>
                    <option value="echoue" {{ $paiement->statut === 'echoue' ? 'selected' : '' }}>Échoué</option>
                </select>
            </div>
            <button type="submit" class="btn-primary">Mettre à jour</button>
        </form>
    </div>
</div>

<style>
    .back-button {
        margin-bottom: 20px;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        background: white;
        border: 1px solid #ddd;
        border-radius: 6px;
        color: #666;
        text-decoration: none;
        transition: all 0.2s;
    }

    .btn-back:hover {
        background: #f8f9fa;
        border-color: #999;
    }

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
        padding-bottom: 20px;
        border-bottom: 2px solid #f0f0f0;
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

    .status-badge {
        display: flex;
        align-items: center;
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }

    .details-card {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 20px;
    }

    .details-card.full-width {
        grid-column: 1 / -1;
    }

    .card-title {
        margin: 0 0 20px 0;
        font-size: 16px;
        font-weight: 600;
        color: #333;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .details-group {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 10px;
        border-bottom: 1px solid #e9ecef;
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        color: #666;
        font-weight: 500;
        font-size: 14px;
    }

    .detail-value {
        color: #333;
        font-weight: 600;
    }

    .code-ref {
        background: #f0f1ff;
        color: #667eea;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
    }

    .price {
        color: #27ae60;
        font-size: 16px;
    }

    .badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-success {
        background: #d4edda;
        color: #155724;
    }

    .badge-warning {
        background: #fff3cd;
        color: #856404;
    }

    .badge-danger {
        background: #f8d7da;
        color: #721c24;
    }

    .status-form {
        display: flex;
        gap: 15px;
        align-items: flex-end;
    }

    .form-group {
        flex: 1;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #333;
        font-size: 14px;
    }

    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 14px;
    }

    .btn-primary {
        padding: 10px 20px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }
</style>
@endsection
