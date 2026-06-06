@extends('layouts.admin')

@section('page-title', 'Detail Client')

@section('admin-content')
<div class="client-show">
    <a href="{{ route('admin.clients') }}" class="btn-back">
        <i class="bi bi-arrow-left"></i>
        <span>Retour aux clients</span>
    </a>

    <section class="client-hero">
        <div class="avatar">{{ strtoupper(substr($client->name, 0, 1)) }}</div>
        <div>
            <span class="hero-kicker">Client #{{ $client->id }}</span>
            <h2>{{ $client->name }}</h2>
            <p>{{ $client->email }}</p>
        </div>
    </section>

    <div class="details-grid">
        <article class="details-card">
            <h3><i class="bi bi-person"></i> Informations</h3>
            <div class="detail-row">
                <span>Nom</span>
                <strong>{{ $client->name }}</strong>
            </div>
            <div class="detail-row">
                <span>Email</span>
                <strong>{{ $client->email }}</strong>
            </div>
            <div class="detail-row">
                <span>Inscrit le</span>
                <strong>{{ optional($client->created_at)->format('d/m/Y') ?? '-' }}</strong>
            </div>
        </article>

        <article class="details-card">
            <h3><i class="bi bi-calendar-check"></i> Resume</h3>
            <div class="big-stat">{{ $client->reservations->count() }}</div>
            <p>Reservation(s) effectuee(s)</p>
            <div class="big-stat small">{{ $client->avis->count() }}</div>
            <p>Avis publie(s)</p>
        </article>
    </div>

    <article class="details-card full">
        <h3><i class="bi bi-clock-history"></i> Reservations</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Hotel</th>
                        <th>Dates</th>
                        <th>Total</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($client->reservations as $reservation)
                        <tr>
                            <td>{{ optional(optional($reservation->chambre)->hotel)->nom ?? '-' }}</td>
                            <td>
                                {{ optional($reservation->date_debut)->format('d/m/Y') ?? '-' }}
                                -
                                {{ optional($reservation->date_fin)->format('d/m/Y') ?? '-' }}
                            </td>
                            <td>{{ number_format($reservation->prix_total, 2) }} MAD</td>
                            <td><span class="status-badge status-{{ $reservation->statut }}">{{ ucfirst(str_replace('_', ' ', $reservation->statut)) }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty">Aucune reservation trouvee</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </article>
</div>

<style>
    .client-show {
        display: grid;
        gap: 20px;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        width: fit-content;
        padding: 10px 14px;
        border-radius: 10px;
        color: #0A0F1E;
        background: #fff;
        border: 1px solid #E2D9CC;
        text-decoration: none;
        font-weight: 700;
    }

    .client-hero {
        display: flex;
        align-items: center;
        gap: 18px;
        padding: 28px;
        border-radius: 18px;
        color: #fff;
        background: linear-gradient(135deg, #0A0F1E, #1C2640);
        box-shadow: 0 18px 42px rgba(10, 15, 30, 0.18);
    }

    .avatar {
        width: 68px;
        height: 68px;
        display: grid;
        place-items: center;
        border-radius: 18px;
        background: linear-gradient(135deg, #C9A84C, #E8C97A);
        color: #0A0F1E;
        font-size: 1.8rem;
        font-weight: 900;
    }

    .hero-kicker {
        color: #E8C97A;
        font-size: 0.78rem;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .client-hero h2 {
        margin: 6px 0 4px;
        font-size: 1.9rem;
        font-weight: 900;
    }

    .client-hero p {
        margin: 0;
        color: rgba(255,255,255,0.72);
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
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

    .detail-row span,
    .details-card p {
        color: #667085;
    }

    .detail-row strong {
        color: #172033;
        text-align: right;
    }

    .big-stat {
        color: #172033;
        font-size: 2.5rem;
        font-weight: 900;
        line-height: 1;
    }

    .big-stat.small {
        margin-top: 18px;
        font-size: 2rem;
    }

    .table-wrap {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th,
    td {
        padding: 13px 12px;
        border-bottom: 1px solid #F0E9DC;
        text-align: left;
    }

    th {
        color: #667085;
        font-size: 0.78rem;
        text-transform: uppercase;
    }

    td {
        color: #172033;
        font-size: 0.9rem;
    }

    .status-badge {
        display: inline-flex;
        padding: 6px 9px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 850;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .status-en_attente { background: #FFF4D6; color: #8A5A00; }
    .status-confirmee { background: #E7F7EF; color: #0E6B3D; }
    .status-annulee { background: #FDECEC; color: #A12323; }
    .status-terminee { background: #EEF2F7; color: #475467; }

    .empty {
        text-align: center;
        color: #667085;
        padding: 28px 12px;
    }

    @media (max-width: 650px) {
        .client-hero {
            align-items: flex-start;
            flex-direction: column;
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
