@extends('layouts.admin')

@section('page-title', 'Chambres')

@section('admin-content')
@php
    $roomItems = $chambres->getCollection();
    $availableCount = $roomItems->where('disponible', true)->count();
    $averagePrice = $roomItems->avg('prix') ?: 0;
    $totalCapacity = $roomItems->sum('capacite');
@endphp

<div class="rooms-admin-page">
    <section class="rooms-hero">
        <div>
            <span class="hero-kicker">
                <i class="bi bi-door-open-fill"></i>
                Gestion des chambres
            </span>
            <h2>Chambres de {{ $hotel->nom }}</h2>
            <p>Organisez les chambres, les tarifs, les capacites et la disponibilite de cet hotel.</p>
        </div>

        <div class="hero-actions">
            <a href="{{ route('admin.hotels.index') }}" class="ghost-action">
                <i class="bi bi-arrow-left"></i>
                <span>Retour hotels</span>
            </a>
            <a href="{{ route('admin.hotels.chambres.create', $hotel) }}" class="primary-action">
                <i class="bi bi-plus-circle"></i>
                <span>Ajouter une chambre</span>
            </a>
        </div>
    </section>

    <section class="metric-grid">
        <article class="metric-card">
            <span class="metric-icon dark"><i class="bi bi-door-open"></i></span>
            <div>
                <small>Total chambres</small>
                <strong>{{ $chambres->total() }}</strong>
            </div>
        </article>

        <article class="metric-card">
            <span class="metric-icon green"><i class="bi bi-check2-circle"></i></span>
            <div>
                <small>Disponibles</small>
                <strong>{{ $availableCount }}</strong>
            </div>
        </article>

        <article class="metric-card">
            <span class="metric-icon gold"><i class="bi bi-cash-stack"></i></span>
            <div>
                <small>Prix moyen</small>
                <strong>{{ number_format($averagePrice, 0) }} MAD</strong>
            </div>
        </article>

        <article class="metric-card">
            <span class="metric-icon blue"><i class="bi bi-people"></i></span>
            <div>
                <small>Capacite page</small>
                <strong>{{ $totalCapacity }} pers.</strong>
            </div>
        </article>
    </section>

    <section class="rooms-panel">
        <div class="panel-head">
            <div>
                <span class="section-kicker">Inventaire</span>
                <h3>Chambres enregistrees</h3>
                <p>Consultez rapidement les chambres et leurs actions de gestion.</p>
            </div>
        </div>

        @if($chambres->count())
            <div class="table-wrap">
                <table class="rooms-table">
                    <thead>
                        <tr>
                            <th>Chambre</th>
                            <th>Type</th>
                            <th>Prix</th>
                            <th>Capacite</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($chambres as $chambre)
                            <tr>
                                <td>
                                    <div class="room-cell">
                                        <span class="room-icon">
                                            <i class="bi bi-door-closed"></i>
                                        </span>
                                        <div>
                                            <strong>N° {{ $chambre->numero }}</strong>
                                            <small>{{ $hotel->ville ?? 'Hotel' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="type-pill type-{{ $chambre->type }}">
                                        {{ ucfirst($chambre->type) }}
                                    </span>
                                </td>
                                <td>
                                    <strong class="price">{{ number_format($chambre->prix, 2) }} MAD</strong>
                                    <small class="muted">par nuit</small>
                                </td>
                                <td>
                                    <span class="capacity">
                                        <i class="bi bi-person"></i>
                                        {{ $chambre->capacite }} pers.
                                    </span>
                                </td>
                                <td>
                                    <span class="status-pill {{ $chambre->disponible ? 'available' : 'unavailable' }}">
                                        <i class="bi {{ $chambre->disponible ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }}"></i>
                                        {{ $chambre->disponible ? 'Disponible' : 'Indisponible' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('admin.hotels.chambres.edit', [$hotel, $chambre]) }}" class="icon-action edit" title="Modifier">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('admin.hotels.chambres.destroy', [$hotel, $chambre]) }}" method="POST" onsubmit="return confirm('Supprimer cette chambre ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="icon-action delete" title="Supprimer">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination-wrap">
                {{ $chambres->links() }}
            </div>
        @else
            <div class="empty-state">
                <span><i class="bi bi-door-closed"></i></span>
                <h3>Aucune chambre ajoutee</h3>
                <p>Ajoutez la premiere chambre pour commencer a gerer la disponibilite de {{ $hotel->nom }}.</p>
                <a href="{{ route('admin.hotels.chambres.create', $hotel) }}" class="primary-action">
                    <i class="bi bi-plus-circle"></i>
                    <span>Ajouter une chambre</span>
                </a>
            </div>
        @endif
    </section>
</div>

<style>
    .rooms-admin-page {
        display: grid;
        gap: 22px;
    }

    .rooms-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        padding: 28px;
        border: 1px solid rgba(17,24,39,.08);
        border-radius: 18px;
        background: linear-gradient(135deg, #101827 0%, #1f2a44 72%, #283655 100%);
        color: #fff;
        box-shadow: 0 18px 45px rgba(15,23,42,.18);
    }

    .hero-kicker,
    .section-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: .74rem;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .hero-kicker {
        color: #f2d782;
        margin-bottom: 10px;
    }

    .rooms-hero h2,
    .rooms-panel h3,
    .empty-state h3 {
        margin: 0;
        font-weight: 800;
        color: inherit;
    }

    .rooms-hero h2 {
        font-size: 1.8rem;
    }

    .rooms-hero p {
        max-width: 620px;
        margin: 8px 0 0;
        color: rgba(255,255,255,.68);
    }

    .hero-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .primary-action,
    .ghost-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 15px;
        border-radius: 11px;
        font-weight: 800;
        font-size: .86rem;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s ease;
    }

    .primary-action {
        background: linear-gradient(135deg, #c9a84c, #f2d782);
        color: #101827;
        border: 1px solid rgba(255,255,255,.18);
    }

    .ghost-action {
        background: rgba(255,255,255,.08);
        color: #fff;
        border: 1px solid rgba(255,255,255,.16);
    }

    .primary-action:hover,
    .ghost-action:hover {
        transform: translateY(-1px);
    }

    .metric-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .metric-card {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 17px;
        border: 1px solid rgba(17,24,39,.08);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 10px 28px rgba(15,23,42,.06);
    }

    .metric-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        border-radius: 12px;
        font-size: 1.05rem;
    }

    .metric-icon.dark { background: #eef2ff; color: #1e293b; }
    .metric-icon.green { background: #ecfdf3; color: #15803d; }
    .metric-icon.gold { background: #fff7df; color: #9a6a00; }
    .metric-icon.blue { background: #eff6ff; color: #1d4ed8; }

    .metric-card small,
    .muted {
        display: block;
        color: #7b8798;
        font-size: .76rem;
        font-weight: 700;
    }

    .metric-card strong {
        display: block;
        margin-top: 2px;
        color: #111827;
        font-size: 1.2rem;
    }

    .rooms-panel {
        border: 1px solid rgba(17,24,39,.08);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 10px 30px rgba(15,23,42,.06);
        overflow: hidden;
    }

    .panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 22px 24px;
        border-bottom: 1px solid rgba(17,24,39,.08);
    }

    .section-kicker {
        color: #c9a84c;
        margin-bottom: 5px;
    }

    .rooms-panel h3 {
        color: #111827;
        font-size: 1.25rem;
    }

    .rooms-panel p {
        margin: 5px 0 0;
        color: #7b8798;
        font-size: .88rem;
    }

    .table-wrap {
        overflow-x: auto;
    }

    .rooms-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 820px;
    }

    .rooms-table th {
        padding: 14px 18px;
        background: #f8fafc;
        color: #64748b;
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .06em;
        text-align: left;
        text-transform: uppercase;
        border-bottom: 1px solid rgba(17,24,39,.08);
    }

    .rooms-table td {
        padding: 16px 18px;
        border-bottom: 1px solid rgba(17,24,39,.07);
        vertical-align: middle;
    }

    .rooms-table tr:hover td {
        background: #fbfcff;
    }

    .room-cell {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .room-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        border-radius: 11px;
        background: #f8fafc;
        color: #c9a84c;
        border: 1px solid rgba(201,168,76,.2);
    }

    .room-cell strong {
        display: block;
        color: #111827;
        font-size: .96rem;
    }

    .room-cell small {
        color: #7b8798;
        font-size: .78rem;
    }

    .type-pill,
    .status-pill,
    .capacity {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-height: 30px;
        padding: 0 10px;
        border-radius: 999px;
        font-size: .78rem;
        font-weight: 800;
    }

    .type-simple { background: #f1f5f9; color: #334155; }
    .type-double { background: #eff6ff; color: #1d4ed8; }
    .type-suite { background: #fff7df; color: #9a6a00; }
    .type-familiale { background: #f0fdf4; color: #15803d; }

    .price {
        display: block;
        color: #111827;
        font-size: .92rem;
    }

    .capacity {
        background: #f8fafc;
        color: #334155;
        border: 1px solid rgba(17,24,39,.08);
    }

    .status-pill.available {
        background: #ecfdf3;
        color: #15803d;
    }

    .status-pill.unavailable {
        background: #f1f5f9;
        color: #64748b;
    }

    .row-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .row-actions form {
        margin: 0;
    }

    .icon-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border: 1px solid transparent;
        border-radius: 10px;
        cursor: pointer;
        text-decoration: none;
        transition: .2s ease;
    }

    .icon-action.edit {
        background: #eff6ff;
        color: #1d4ed8;
        border-color: #dbeafe;
    }

    .icon-action.delete {
        background: #fef2f2;
        color: #dc2626;
        border-color: #fee2e2;
    }

    .icon-action:hover {
        transform: translateY(-1px);
    }

    .pagination-wrap {
        padding: 18px 24px 22px;
    }

    .empty-state {
        display: grid;
        justify-items: center;
        gap: 12px;
        padding: 56px 22px;
        text-align: center;
    }

    .empty-state > span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 70px;
        height: 70px;
        border-radius: 18px;
        background: #fff7df;
        color: #c9a84c;
        font-size: 1.8rem;
    }

    .empty-state h3 {
        color: #111827;
    }

    .empty-state p {
        max-width: 460px;
    }

    @media (max-width: 980px) {
        .rooms-hero {
            align-items: flex-start;
            flex-direction: column;
        }

        .metric-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 560px) {
        .rooms-hero,
        .panel-head {
            padding: 20px;
        }

        .hero-actions,
        .primary-action,
        .ghost-action {
            width: 100%;
        }

        .metric-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection
