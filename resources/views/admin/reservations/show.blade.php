@extends('layouts.admin')

@section('page-title', 'Detail Reservation')

@section('admin-content')
<div class="reservation-show">
    <a href="{{ route('admin.reservations') }}" class="btn-back">
        <i class="bi bi-arrow-left"></i>
        <span>Retour aux reservations</span>
    </a>

    <section class="show-hero">
        <div>
            <span class="hero-kicker">Reservation #{{ $reservation->id }}</span>
            <h2>{{ $reservation->chambre->hotel->nom }}</h2>
            <p>Chambre {{ $reservation->chambre->numero }} - {{ $reservation->chambre->type }}</p>
        </div>
        <span class="status-badge status-{{ $reservation->statut }}">
            {{ ucfirst(str_replace('_', ' ', $reservation->statut)) }}
        </span>
    </section>

    <div class="details-grid">
        <article class="details-card">
            <h3><i class="bi bi-person-circle"></i> Client</h3>
            <div class="detail-row">
                <span>Nom</span>
                <strong>{{ $reservation->user->name }}</strong>
            </div>
            <div class="detail-row">
                <span>Email</span>
                <strong>{{ $reservation->user->email }}</strong>
            </div>
        </article>

        <article class="details-card">
            <h3><i class="bi bi-calendar-event"></i> Dates</h3>
            <div class="detail-row">
                <span>Date d'arrivée</span>
                <strong>{{ optional($reservation->date_debut)->format('d/m/Y') ?? '-' }}</strong>
            </div>
            <div class="detail-row">
                <span>Date de départ</span>
                <strong>{{ optional($reservation->date_fin)->format('d/m/Y') ?? '-' }}</strong>
            </div>
            <div class="detail-row">
                <span>Nuits</span>
                <strong>{{ $reservation->date_debut && $reservation->date_fin ? $reservation->nombre_nuits : '-' }}</strong>
            </div>
        </article>

        <article class="details-card">
            <h3><i class="bi bi-building"></i> Hotel</h3>
            <div class="detail-row">
                <span>Hotel</span>
                <strong>{{ $reservation->chambre->hotel->nom }}</strong>
            </div>
            <div class="detail-row">
                <span>Chambre</span>
                <strong>{{ $reservation->chambre->numero }}</strong>
            </div>
            <div class="detail-row">
                <span>Type</span>
                <strong>{{ $reservation->chambre->type }}</strong>
            </div>
        </article>

        <article class="details-card">
            <h3><i class="bi bi-cash-stack"></i> Paiement</h3>
            <div class="detail-row">
                <span>Total</span>
                <strong class="price">{{ number_format($reservation->prix_total, 2) }} MAD</strong>
            </div>
            <div class="detail-row">
                <span>Statut</span>
                @if($reservation->paiement)
                    <strong>{{ ucfirst(str_replace('_', ' ', $reservation->paiement->statut)) }}</strong>
                @else
                    <strong>Non paye</strong>
                @endif
            </div>
            @if($reservation->paiement)
                <a href="{{ route('admin.paiements.show', $reservation->paiement) }}" class="btn-details">
                    <i class="bi bi-eye"></i>
                    Voir paiement
                </a>
            @endif
        </article>
    </div>

    <article class="details-card full">
        <h3><i class="bi bi-chat-left-text"></i> Remarques</h3>
        <p class="remarks">{{ $reservation->remarques ?: 'Aucune remarque pour cette reservation.' }}</p>
    </article>
</div>

<style>
    .reservation-show {
        display: grid;
        gap: 20px;
    }

    .btn-back,
    .btn-details {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: fit-content;
        text-decoration: none;
        font-weight: 700;
        line-height: 1.2;
    }

    .btn-back {
        padding: 10px 14px;
        border-radius: 10px;
        color: #0A0F1E;
        background: #fff;
        border: 1px solid #E2D9CC;
    }

    .show-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 28px;
        border-radius: 18px;
        color: #fff;
        background: linear-gradient(135deg, #0A0F1E, #1C2640);
        box-shadow: 0 18px 42px rgba(10, 15, 30, 0.18);
    }

    .hero-kicker {
        color: #E8C97A;
        font-size: 0.78rem;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .show-hero h2 {
        margin: 8px 0 4px;
        font-size: 1.9rem;
        font-weight: 900;
    }

    .show-hero p {
        margin: 0;
        color: rgba(255,255,255,0.72);
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 18px;
    }

    .details-card {
        padding: 22px;
        border-radius: 14px;
        background: #fff;
        border: 1px solid #E2D9CC;
        box-shadow: 0 8px 24px rgba(10, 15, 30, 0.06);
    }

    .details-card.full {
        grid-column: 1 / -1;
    }

    .details-card h3 {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0 0 18px;
        color: #1a1a2e;
        font-size: 1.05rem;
    }

    .details-card h3 i {
        color: #C9A84C;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        gap: 14px;
        padding: 11px 0;
        border-bottom: 1px solid #F0E9DC;
    }

    .detail-row:last-child {
        border-bottom: 0;
    }

    .detail-row span {
        color: #667085;
        font-size: 0.9rem;
    }

    .detail-row strong {
        color: #172033;
        text-align: right;
        font-size: 0.92rem;
    }

    .price {
        color: #1E5631 !important;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 12px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 900;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .status-en_attente { background: #FFF4D6; color: #8A5A00; }
    .status-confirmee { background: #E7F7EF; color: #0E6B3D; }
    .status-annulee { background: #FDECEC; color: #A12323; }
    .status-terminee { background: #EEF2F7; color: #475467; }

    .btn-details {
        width: 100%;
        margin-top: 14px;
        min-height: 42px;
        border-radius: 10px;
        color: #0A0F1E;
        background: linear-gradient(135deg, #C9A84C, #E8C97A);
    }

    .remarks {
        margin: 0;
        color: #667085;
        line-height: 1.7;
    }

    @media (max-width: 650px) {
        .show-hero {
            align-items: flex-start;
            flex-direction: column;
            padding: 20px;
        }

        .detail-row {
            flex-direction: column;
            gap: 4px;
        }

        .detail-row strong {
            text-align: left;
        }
    }
</style>
@endsection
