@extends('layouts.admin')
@section('page-title', 'Dashboard Admin')

@section('admin-content')
<div class="dashboard-page">
    <section class="dashboard-hero">
        <div class="hero-copy">
            <span class="hero-badge">
                <i class="bi bi-stars"></i>
                Administration HotelBook
            </span>
            <h1>Bienvenue, {{ auth()->user()->name }}</h1>
            <p>Suivez les reservations, les hotels, les clients et les paiements depuis un espace clair et organise.</p>
            <div class="hero-meta">
                <span><i class="bi bi-calendar3"></i>{{ now()->format('d/m/Y') }}</span>
                <span><i class="bi bi-clock"></i>{{ now()->format('H:i') }}</span>
            </div>
        </div>

        <div class="hero-panel">
            <div class="panel-label">Revenus confirmes</div>
            <div class="panel-value">{{ number_format($stats['revenus'], 0) }} <span>MAD</span></div>
            <div class="panel-note">
                <i class="bi bi-shield-check"></i>
                Paiements reussis uniquement
            </div>
        </div>
    </section>

    <section class="metric-grid">
        <article class="metric-card">
            <div class="metric-icon hotel"><i class="bi bi-building"></i></div>
            <div>
                <span class="metric-label">Hotels</span>
                <strong>{{ $stats['hotels'] }}</strong>
            </div>
        </article>

        <article class="metric-card">
            <div class="metric-icon booking"><i class="bi bi-calendar-check"></i></div>
            <div>
                <span class="metric-label">Reservations</span>
                <strong>{{ $stats['reservations'] }}</strong>
            </div>
        </article>

        <article class="metric-card">
            <div class="metric-icon client"><i class="bi bi-people"></i></div>
            <div>
                <span class="metric-label">Clients</span>
                <strong>{{ $stats['clients'] }}</strong>
            </div>
        </article>

        <article class="metric-card">
            <div class="metric-icon payment"><i class="bi bi-credit-card"></i></div>
            <div>
                <span class="metric-label">Paiements</span>
                <strong>{{ $stats['paiements'] }}</strong>
            </div>
        </article>
    </section>

    <section class="dashboard-grid">
        <div class="dashboard-card span-2">
            <div class="card-head">
                <div>
                    <span class="section-kicker">Vue rapide</span>
                    <h2>Performance generale</h2>
                </div>
                <span class="soft-pill"><i class="bi bi-graph-up-arrow"></i> Aujourd'hui</span>
            </div>

            <div class="progress-list">
                <div class="progress-row">
                    <div class="progress-info">
                        <span>Hotels actifs</span>
                        <strong>{{ $stats['hotels'] }}</strong>
                    </div>
                    <div class="progress-track"><span style="width: 82%"></span></div>
                </div>

                <div class="progress-row">
                    <div class="progress-info">
                        <span>Reservations totales</span>
                        <strong>{{ $stats['reservations'] }}</strong>
                    </div>
                    <div class="progress-track"><span style="width: 70%"></span></div>
                </div>

                <div class="progress-row">
                    <div class="progress-info">
                        <span>Clients inscrits</span>
                        <strong>{{ $stats['clients'] }}</strong>
                    </div>
                    <div class="progress-track"><span style="width: 64%"></span></div>
                </div>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-head compact">
                <div>
                    <span class="section-kicker">Avis</span>
                    <h2>Retours clients</h2>
                </div>
                <div class="round-icon"><i class="bi bi-star"></i></div>
            </div>
            <div class="big-number">{{ $stats['avis'] }}</div>
            <p class="muted-text">Avis enregistres sur les hotels.</p>
            <a href="{{ route('admin.avis.index') }}" class="inline-link">
                Voir les avis <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </section>

    <section class="dashboard-grid">
        <div class="dashboard-card span-2">
            <div class="card-head">
                <div>
                    <span class="section-kicker">Actions rapides</span>
                    <h2>Gerer le site</h2>
                </div>
            </div>

            <div class="action-grid">
                <a href="{{ route('admin.hotels.index') }}" class="action-button">
                    <span class="action-icon"><i class="bi bi-building-fill"></i></span>
                    <span class="action-text">
                        <strong>Gestion Hotels</strong>
                        <small>Ajouter, modifier et organiser les hotels</small>
                    </span>
                    <i class="bi bi-arrow-right action-arrow"></i>
                </a>

                <a href="{{ route('admin.reservations') }}" class="action-button">
                    <span class="action-icon"><i class="bi bi-calendar-check-fill"></i></span>
                    <span class="action-text">
                        <strong>Reservations</strong>
                        <small>Consulter les demandes et leurs statuts</small>
                    </span>
                    <i class="bi bi-arrow-right action-arrow"></i>
                </a>

                <a href="{{ route('admin.clients') }}" class="action-button">
                    <span class="action-icon"><i class="bi bi-people-fill"></i></span>
                    <span class="action-text">
                        <strong>Clients</strong>
                        <small>Voir les comptes et l'historique client</small>
                    </span>
                    <i class="bi bi-arrow-right action-arrow"></i>
                </a>

                <a href="{{ route('admin.paiements.index') }}" class="action-button">
                    <span class="action-icon"><i class="bi bi-cash-stack"></i></span>
                    <span class="action-text">
                        <strong>Paiements</strong>
                        <small>Suivre les montants et validations</small>
                    </span>
                    <i class="bi bi-arrow-right action-arrow"></i>
                </a>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-head compact">
                <div>
                    <span class="section-kicker">Acces public</span>
                    <h2>Site client</h2>
                </div>
                <div class="round-icon"><i class="bi bi-house"></i></div>
            </div>
            <p class="muted-text">Ouvrir la page publique pour verifier l'affichage des hotels et des reservations.</p>
            <a href="{{ route('home') }}" class="primary-action">
                <i class="bi bi-box-arrow-up-right"></i>
                <span>Voir le site public</span>
            </a>
        </div>
    </section>

    <section class="dashboard-grid">
        <div class="dashboard-card span-2">
            <div class="card-head">
                <div>
                    <span class="section-kicker">Activite recente</span>
                    <h2>Dernieres reservations</h2>
                </div>
                <a href="{{ route('admin.reservations') }}" class="inline-link">Tout voir <i class="bi bi-arrow-right"></i></a>
            </div>

            <div class="activity-list">
                @forelse($dernieres_reservations as $reservation)
                    <div class="activity-item">
                        <div class="activity-icon {{ 'status-' . $reservation->statut }}">
                            <i class="bi bi-calendar2-check"></i>
                        </div>
                        <div class="activity-content">
                            <strong>{{ $reservation->user->name }}</strong>
                            <span>a reserve {{ $reservation->chambre->hotel->nom }}</span>
                            <small><i class="bi bi-clock"></i>{{ $reservation->created_at->diffForHumans() }}</small>
                        </div>
                        <span class="status-badge {{ 'status-' . $reservation->statut }}">
                            {{ ucfirst(str_replace('_', ' ', $reservation->statut)) }}
                        </span>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="bi bi-calendar-x"></i>
                        <strong>Aucune reservation recente</strong>
                        <span>Les nouvelles reservations apparaitront ici.</span>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-head compact">
                <div>
                    <span class="section-kicker">Paiements</span>
                    <h2>Derniers paiements</h2>
                </div>
            </div>

            <div class="payment-list">
                @forelse($dernieres_paiements as $paiement)
                    <div class="payment-item">
                        <div>
                            <strong>{{ number_format($paiement->montant, 0) }} MAD</strong>
                            <span>{{ optional(optional($paiement->reservation)->user)->name ?? 'Client supprime' }}</span>
                        </div>
                        <span class="payment-status {{ 'status-' . $paiement->statut }}">{{ $paiement->statut }}</span>
                    </div>
                @empty
                    <div class="empty-state small">
                        <i class="bi bi-credit-card-2-front"></i>
                        <strong>Aucun paiement</strong>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</div>

<style>
    .dashboard-page {
        --dash-dark: #0A0F1E;
        --dash-gold: #C9A84C;
        --dash-gold-2: #E8C97A;
        --dash-ink: #172033;
        --dash-muted: #667085;
        --dash-border: #E7E2D8;
        --dash-soft: #F8F5EE;
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .dashboard-hero {
        position: relative;
        display: grid;
        grid-template-columns: minmax(0, 1.6fr) minmax(280px, 0.7fr);
        gap: 24px;
        overflow: hidden;
        border-radius: 22px;
        padding: 32px;
        background:
            linear-gradient(135deg, rgba(10, 15, 30, 0.96), rgba(28, 38, 64, 0.94)),
            radial-gradient(circle at top right, rgba(201, 168, 76, 0.26), transparent 35%);
        color: #fff;
        box-shadow: 0 22px 55px rgba(10, 15, 30, 0.22);
    }

    .dashboard-hero::after {
        content: '';
        position: absolute;
        right: 28px;
        bottom: -18px;
        width: 190px;
        height: 120px;
        opacity: 0.12;
        background:
            linear-gradient(to top, #fff 0 100%) 0 50px / 18px 70px no-repeat,
            linear-gradient(to top, #fff 0 100%) 34px 20px / 18px 100px no-repeat,
            linear-gradient(to top, #fff 0 100%) 68px 36px / 18px 84px no-repeat,
            linear-gradient(to top, #fff 0 100%) 102px 0 / 18px 120px no-repeat,
            linear-gradient(to top, #fff 0 100%) 136px 44px / 18px 76px no-repeat;
    }

    .hero-copy,
    .hero-panel {
        position: relative;
        z-index: 1;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        border-radius: 999px;
        background: rgba(201, 168, 76, 0.14);
        border: 1px solid rgba(201, 168, 76, 0.34);
        color: var(--dash-gold-2);
        font-size: 0.78rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .hero-copy h1 {
        margin: 18px 0 10px;
        max-width: 780px;
        font-size: clamp(2rem, 4vw, 3.4rem);
        line-height: 1.05;
        font-weight: 900;
        color: #fff;
    }

    .hero-copy p {
        max-width: 640px;
        margin: 0;
        color: rgba(255, 255, 255, 0.76);
        font-size: 1rem;
        line-height: 1.7;
    }

    .hero-meta {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 22px;
    }

    .hero-meta span,
    .panel-note {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: rgba(255, 255, 255, 0.82);
        font-size: 0.86rem;
    }

    .hero-panel {
        align-self: stretch;
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-height: 210px;
        padding: 24px;
        border-radius: 18px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(14px);
    }

    .panel-label {
        color: rgba(255, 255, 255, 0.72);
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .panel-value {
        margin: 12px 0;
        color: #fff;
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 900;
        line-height: 1;
    }

    .panel-value span {
        color: var(--dash-gold-2);
        font-size: 1rem;
    }

    .metric-grid,
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
    }

    .dashboard-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .span-2 {
        grid-column: span 2;
    }

    .metric-card,
    .dashboard-card {
        background: #fff;
        border: 1px solid var(--dash-border);
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(23, 32, 51, 0.07);
    }

    .metric-card {
        display: flex;
        align-items: center;
        gap: 14px;
        min-height: 108px;
        padding: 18px;
    }

    .metric-icon,
    .round-icon,
    .action-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
    }

    .metric-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        color: #fff;
        font-size: 1.25rem;
    }

    .metric-icon.hotel { background: #0A0F1E; }
    .metric-icon.booking { background: #1E5631; }
    .metric-icon.client { background: #3454D1; }
    .metric-icon.payment { background: #B7791F; }

    .metric-label {
        display: block;
        color: var(--dash-muted);
        font-size: 0.78rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .metric-card strong {
        display: block;
        margin-top: 4px;
        color: var(--dash-ink);
        font-size: 1.85rem;
        line-height: 1;
    }

    .dashboard-card {
        padding: 22px;
    }

    .card-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 20px;
    }

    .card-head.compact {
        align-items: center;
    }

    .section-kicker {
        display: block;
        margin-bottom: 4px;
        color: var(--dash-gold);
        font-size: 0.72rem;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .card-head h2 {
        margin: 0;
        color: var(--dash-ink);
        font-size: 1.28rem;
        font-weight: 850;
        line-height: 1.2;
    }

    .soft-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 11px;
        border-radius: 999px;
        background: var(--dash-soft);
        color: #765A14;
        font-size: 0.78rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .progress-list {
        display: grid;
        gap: 18px;
    }

    .progress-info {
        display: flex;
        justify-content: space-between;
        color: var(--dash-muted);
        font-size: 0.92rem;
        margin-bottom: 8px;
    }

    .progress-info strong {
        color: var(--dash-ink);
    }

    .progress-track {
        height: 10px;
        overflow: hidden;
        border-radius: 999px;
        background: #EEE8DC;
    }

    .progress-track span {
        display: block;
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, var(--dash-gold), var(--dash-gold-2));
    }

    .round-icon {
        width: 42px;
        height: 42px;
        border-radius: 13px;
        background: var(--dash-soft);
        color: var(--dash-gold);
        font-size: 1.15rem;
    }

    .big-number {
        color: var(--dash-ink);
        font-size: 3rem;
        font-weight: 900;
        line-height: 1;
    }

    .muted-text {
        margin: 12px 0 18px;
        color: var(--dash-muted);
        line-height: 1.55;
    }

    .inline-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #8B6914;
        font-size: 0.9rem;
        font-weight: 800;
        text-decoration: none;
    }

    .action-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .action-button,
    .primary-action {
        text-decoration: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .action-button {
        display: grid;
        grid-template-columns: 46px minmax(0, 1fr) 28px;
        align-items: center;
        gap: 12px;
        min-height: 94px;
        padding: 16px;
        border-radius: 14px;
        border: 1px solid var(--dash-border);
        background: #FCFBF8;
        color: var(--dash-ink);
    }

    .action-button:hover,
    .primary-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 34px rgba(23, 32, 51, 0.1);
        border-color: rgba(201, 168, 76, 0.65);
    }

    .action-icon {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        background: var(--dash-dark);
        color: var(--dash-gold-2);
        font-size: 1.15rem;
    }

    .action-text {
        min-width: 0;
    }

    .action-text strong {
        display: block;
        color: var(--dash-ink);
        font-size: 0.98rem;
        line-height: 1.25;
        margin-bottom: 3px;
    }

    .action-text small {
        display: block;
        color: var(--dash-muted);
        font-size: 0.78rem;
        line-height: 1.35;
    }

    .action-arrow {
        color: var(--dash-gold);
        font-size: 1rem;
    }

    .primary-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        width: 100%;
        min-height: 46px;
        padding: 12px 16px;
        border-radius: 12px;
        border: 1px solid var(--dash-dark);
        background: var(--dash-dark);
        color: #fff;
        font-weight: 850;
        line-height: 1.2;
    }

    .activity-list,
    .payment-list {
        display: grid;
        gap: 12px;
    }

    .activity-item {
        display: grid;
        grid-template-columns: 44px minmax(0, 1fr) auto;
        align-items: center;
        gap: 12px;
        padding: 14px;
        border: 1px solid #EFE9DD;
        border-radius: 14px;
        background: #FCFBF8;
    }

    .activity-icon {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: #EEE8DC;
        color: var(--dash-ink);
    }

    .activity-content {
        min-width: 0;
    }

    .activity-content strong,
    .activity-content span,
    .activity-content small {
        display: block;
    }

    .activity-content strong {
        color: var(--dash-ink);
        font-size: 0.94rem;
    }

    .activity-content span,
    .activity-content small {
        color: var(--dash-muted);
        font-size: 0.82rem;
        line-height: 1.45;
    }

    .activity-content small {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 4px;
    }

    .status-badge,
    .payment-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 9px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 850;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .status-en_attente,
    .payment-status {
        background: #FFF4D6;
        color: #8A5A00;
    }

    .status-confirmee,
    .status-reussi {
        background: #E7F7EF;
        color: #0E6B3D;
    }

    .status-annulee,
    .status-echoue {
        background: #FDECEC;
        color: #A12323;
    }

    .status-terminee {
        background: #EEF2F7;
        color: #475467;
    }

    .payment-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 13px 0;
        border-bottom: 1px solid #EFE9DD;
    }

    .payment-item:last-child {
        border-bottom: 0;
    }

    .payment-item strong,
    .payment-item span {
        display: block;
    }

    .payment-item strong {
        color: var(--dash-ink);
        font-size: 0.95rem;
    }

    .payment-item span {
        color: var(--dash-muted);
        font-size: 0.78rem;
        margin-top: 3px;
    }

    .empty-state {
        display: grid;
        place-items: center;
        gap: 8px;
        min-height: 180px;
        padding: 24px;
        text-align: center;
        color: var(--dash-muted);
        border: 1px dashed var(--dash-border);
        border-radius: 14px;
        background: #FCFBF8;
    }

    .empty-state i {
        color: var(--dash-gold);
        font-size: 2rem;
    }

    .empty-state strong {
        color: var(--dash-ink);
    }

    .empty-state.small {
        min-height: 120px;
    }

    @media (max-width: 1100px) {
        .dashboard-hero,
        .dashboard-grid {
            grid-template-columns: 1fr;
        }

        .metric-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .span-2 {
            grid-column: span 1;
        }
    }

    @media (max-width: 720px) {
        .dashboard-page {
            gap: 18px;
        }

        .dashboard-hero,
        .dashboard-card {
            padding: 18px;
            border-radius: 16px;
        }

        .metric-grid,
        .action-grid {
            grid-template-columns: 1fr;
        }

        .card-head,
        .activity-item {
            grid-template-columns: 1fr;
        }

        .card-head {
            display: grid;
        }

        .activity-item {
            align-items: start;
        }

        .status-badge {
            justify-self: start;
        }
    }
</style>
@endsection
