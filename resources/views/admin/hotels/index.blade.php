@extends('layouts.admin')

@section('page-title', 'Gestion Hotels')

@section('admin-content')
@php
    $hotelItems = $hotels->getCollection();
    $activeHotelsCount = $hotelItems->where('actif', true)->count();
    $totalRooms = $hotelItems->sum('chambres_count');
    $averageStars = $hotelItems->avg('etoiles') ?: 0;
@endphp

<div class="hotels-admin-page">
    <section class="hotels-hero">
        <div>
            <span class="hero-kicker">
                <i class="bi bi-building-check"></i>
                Catalogue hotelier
            </span>
            <h2>Gestion des hotels</h2>
            <p>Ajoutez, modifiez et organisez les hotels visibles sur la plateforme HotelBook.</p>
        </div>

        <a href="{{ route('admin.hotels.create') }}" class="hero-action">
            <i class="bi bi-plus-circle"></i>
            <span>Ajouter un hotel</span>
        </a>
    </section>

    <section class="metric-grid">
        <article class="metric-card">
            <span class="metric-icon dark"><i class="bi bi-houses"></i></span>
            <div>
                <small>Total hotels</small>
                <strong>{{ $hotels->total() }}</strong>
            </div>
        </article>

        <article class="metric-card">
            <span class="metric-icon green"><i class="bi bi-check2-circle"></i></span>
            <div>
                <small>Hotels actifs</small>
                <strong>{{ $activeHotelsCount }}</strong>
            </div>
        </article>

        <article class="metric-card">
            <span class="metric-icon blue"><i class="bi bi-door-open"></i></span>
            <div>
                <small>Chambres</small>
                <strong>{{ $totalRooms }}</strong>
            </div>
        </article>

        <article class="metric-card">
            <span class="metric-icon gold"><i class="bi bi-star-fill"></i></span>
            <div>
                <small>Etoiles moy.</small>
                <strong>{{ number_format($averageStars, 1) }}</strong>
            </div>
        </article>
    </section>

    <section class="hotels-panel">
        <div class="panel-head">
            <div>
                <span class="section-kicker">Liste</span>
                <h3>Hotels enregistres</h3>
                <p>Consultez les informations principales et accedez rapidement aux actions.</p>
            </div>
            <label class="search-box">
                <i class="bi bi-search"></i>
                <input type="search" placeholder="Rechercher un hotel..." data-hotel-search>
            </label>
        </div>

        @if($hotels->count())
            <div class="table-wrap">
                <table class="hotels-table">
                    <thead>
                        <tr>
                            <th>Hotel</th>
                            <th>Ville</th>
                            <th>Etoiles</th>
                            <th>Chambres</th>
                            <th>Avis</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($hotels as $hotel)
                            @php
                                $hotelImage = $hotel->image && str_starts_with($hotel->image, 'http')
                                    ? $hotel->image
                                    : ($hotel->image ? asset('storage/' . $hotel->image) : null);
                            @endphp
                            <tr data-hotel-row>
                                <td>
                                    <div class="hotel-cell">
                                        @if($hotelImage)
                                            <img src="{{ $hotelImage }}" alt="{{ $hotel->nom }}" class="hotel-thumb">
                                        @else
                                            <div class="hotel-thumb empty"><i class="bi bi-building"></i></div>
                                        @endif
                                        <div class="hotel-info">
                                            <strong>{{ $hotel->nom }}</strong>
                                            <span>{{ $hotel->adresse }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="city-pill">
                                        <i class="bi bi-geo-alt"></i>
                                        {{ $hotel->ville }}, {{ $hotel->pays }}
                                    </span>
                                </td>
                                <td>
                                    <span class="stars" aria-label="{{ $hotel->etoiles }} etoiles">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="bi {{ $i <= $hotel->etoiles ? 'bi-star-fill' : 'bi-star' }}"></i>
                                        @endfor
                                    </span>
                                </td>
                                <td><strong>{{ $hotel->chambres_count }}</strong></td>
                                <td><strong>{{ $hotel->avis_count }}</strong></td>
                                <td>
                                    <span class="status-pill {{ $hotel->actif ? 'active' : 'inactive' }}">
                                        {{ $hotel->actif ? 'Actif' : 'Inactif' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="action-group">
                                        <a href="{{ route('admin.hotels.chambres.index', $hotel) }}" class="action-btn rooms" title="Gerer les chambres">
                                            <i class="bi bi-door-open"></i>
                                            <span>Chambres</span>
                                        </a>
                                        <a href="{{ route('admin.hotels.edit', $hotel) }}" class="action-btn edit" title="Modifier hotel">
                                            <i class="bi bi-pencil-square"></i>
                                            <span>Modifier</span>
                                        </a>
                                        <form action="{{ route('admin.hotels.destroy', $hotel) }}" method="POST" onsubmit="return confirm('Supprimer cet hotel ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn delete" title="Supprimer hotel">
                                                <i class="bi bi-trash"></i>
                                                <span>Supprimer</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="panel-footer">
                <span>Affichage de {{ $hotels->firstItem() }} a {{ $hotels->lastItem() }} sur {{ $hotels->total() }} hotels</span>
                <div class="pagination-area">{{ $hotels->links('vendor.pagination.default', ['hideInfo' => true]) }}</div>
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-building-add"></i>
                <h3>Aucun hotel trouve</h3>
                <p>Commencez par ajouter votre premier hotel.</p>
                <a href="{{ route('admin.hotels.create') }}" class="hero-action">
                    <i class="bi bi-plus-circle"></i>
                    <span>Ajouter un hotel</span>
                </a>
            </div>
        @endif
    </section>
</div>

<style>
    .hotels-admin-page {
        --dark: #0A0F1E;
        --ink: #172033;
        --muted: #667085;
        --gold: #C9A84C;
        --gold2: #E8C97A;
        --border: #E7E2D8;
        --soft: #F8F5EE;
        display: grid;
        gap: 22px;
    }

    .hotels-hero {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        overflow: hidden;
        padding: 30px;
        border-radius: 22px;
        color: #fff;
        background: linear-gradient(135deg, #0A0F1E, #1C2640);
        box-shadow: 0 20px 46px rgba(10, 15, 30, 0.18);
    }

    .hotels-hero::after {
        content: '';
        position: absolute;
        right: 26px;
        bottom: -18px;
        width: 170px;
        height: 110px;
        opacity: 0.12;
        background:
            linear-gradient(to top, #fff 0 100%) 0 48px / 16px 62px no-repeat,
            linear-gradient(to top, #fff 0 100%) 32px 14px / 16px 96px no-repeat,
            linear-gradient(to top, #fff 0 100%) 64px 34px / 16px 76px no-repeat,
            linear-gradient(to top, #fff 0 100%) 96px 0 / 16px 110px no-repeat,
            linear-gradient(to top, #fff 0 100%) 128px 44px / 16px 66px no-repeat;
    }

    .hotels-hero > * {
        position: relative;
        z-index: 1;
    }

    .hero-kicker,
    .section-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--gold2);
        font-size: 0.76rem;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .hotels-hero h2 {
        margin: 12px 0 8px;
        font-size: clamp(2rem, 4vw, 3rem);
        line-height: 1.05;
        font-weight: 900;
    }

    .hotels-hero p {
        max-width: 680px;
        margin: 0;
        color: rgba(255,255,255,0.72);
        line-height: 1.65;
    }

    .hero-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 48px;
        padding: 13px 18px;
        border-radius: 13px;
        color: var(--dark);
        background: linear-gradient(135deg, var(--gold), var(--gold2));
        text-decoration: none;
        font-weight: 900;
        white-space: nowrap;
        box-shadow: 0 12px 28px rgba(201, 168, 76, 0.24);
    }

    .metric-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .metric-card,
    .hotels-panel {
        background: #fff;
        border: 1px solid var(--border);
        box-shadow: 0 10px 28px rgba(23, 32, 51, 0.07);
    }

    .metric-card {
        display: flex;
        align-items: center;
        gap: 14px;
        min-height: 104px;
        padding: 18px;
        border-radius: 17px;
    }

    .metric-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        border-radius: 14px;
        color: #fff;
        font-size: 1.2rem;
    }

    .metric-icon.dark { background: var(--dark); }
    .metric-icon.green { background: #1E5631; }
    .metric-icon.blue { background: #3454D1; }
    .metric-icon.gold { background: #B7791F; }

    .metric-card small {
        display: block;
        color: var(--muted);
        font-size: 0.76rem;
        font-weight: 850;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .metric-card strong {
        display: block;
        margin-top: 4px;
        color: var(--ink);
        font-size: 1.8rem;
        line-height: 1;
    }

    .hotels-panel {
        overflow: hidden;
        border-radius: 18px;
    }

    .panel-head,
    .panel-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 22px;
    }

    .panel-head {
        border-bottom: 1px solid var(--border);
    }

    .section-kicker {
        color: var(--gold);
        margin-bottom: 5px;
    }

    .panel-head h3 {
        margin: 0;
        color: var(--ink);
        font-size: 1.35rem;
        font-weight: 900;
    }

    .panel-head p {
        margin: 6px 0 0;
        color: var(--muted);
        font-size: 0.92rem;
    }

    .search-box {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: min(340px, 100%);
        padding: 0 13px;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: #FCFBF8;
        color: var(--muted);
    }

    .search-box input {
        width: 100%;
        min-height: 44px;
        border: 0;
        outline: 0;
        background: transparent;
        color: var(--ink);
        font: inherit;
    }

    .table-wrap {
        overflow-x: auto;
    }

    .hotels-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 980px;
    }

    .hotels-table th,
    .hotels-table td {
        padding: 16px 18px;
        border-bottom: 1px solid #F0E9DC;
        vertical-align: middle;
        text-align: left;
    }

    .hotels-table th {
        background: #FCFBF8;
        color: var(--muted);
        font-size: 0.76rem;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .hotels-table tbody tr {
        transition: background 0.18s ease;
    }

    .hotels-table tbody tr:hover {
        background: #FFFCF4;
    }

    .hotel-cell {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 270px;
    }

    .hotel-thumb {
        width: 62px;
        height: 62px;
        flex: 0 0 auto;
        object-fit: cover;
        border-radius: 15px;
        border: 2px solid #F0E9DC;
        background: var(--soft);
    }

    .hotel-thumb.empty {
        display: grid;
        place-items: center;
        color: var(--gold);
        font-size: 1.35rem;
    }

    .hotel-info {
        min-width: 0;
    }

    .hotel-info strong {
        display: block;
        color: var(--ink);
        font-size: 0.98rem;
        line-height: 1.25;
    }

    .hotel-info span {
        display: block;
        max-width: 360px;
        margin-top: 4px;
        color: var(--muted);
        font-size: 0.82rem;
        line-height: 1.35;
    }

    .city-pill,
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 10px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .city-pill {
        background: var(--soft);
        color: #6B5313;
    }

    .stars {
        display: inline-flex;
        gap: 2px;
        color: var(--gold);
        white-space: nowrap;
    }

    .status-pill.active {
        background: #E7F7EF;
        color: #0E6B3D;
    }

    .status-pill.inactive {
        background: #EEF2F7;
        color: #475467;
    }

    .action-group {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: wrap;
        min-width: 330px;
    }

    .action-group form {
        margin: 0;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 36px;
        padding: 8px 11px;
        border-radius: 10px;
        border: 1px solid transparent;
        font-size: 0.8rem;
        font-weight: 850;
        line-height: 1;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
        transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
    }

    .action-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 20px rgba(23, 32, 51, 0.1);
    }

    .action-btn.rooms {
        background: #EEF3FF;
        color: #2745A7;
        border-color: #D9E3FF;
    }

    .action-btn.edit {
        background: linear-gradient(135deg, var(--gold), var(--gold2));
        color: var(--dark);
    }

    .action-btn.delete {
        background: #FDECEC;
        color: #A12323;
        border-color: #F7CDCD;
        font-family: inherit;
    }

    .panel-footer {
        border-top: 1px solid var(--border);
        color: var(--muted);
        font-size: 0.88rem;
    }

    .pagination-area {
        display: flex;
        justify-content: flex-end;
    }

    .empty-state {
        display: grid;
        place-items: center;
        gap: 10px;
        padding: 56px 20px;
        text-align: center;
    }

    .empty-state i {
        color: var(--gold);
        font-size: 2.5rem;
    }

    .empty-state h3 {
        margin: 0;
        color: var(--ink);
    }

    .empty-state p {
        margin: 0 0 8px;
        color: var(--muted);
    }

    @media (max-width: 1100px) {
        .metric-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .hotels-hero,
        .panel-head,
        .panel-footer {
            align-items: flex-start;
            flex-direction: column;
        }

        .pagination-area {
            justify-content: flex-start;
        }
    }

    @media (max-width: 680px) {
        .metric-grid {
            grid-template-columns: 1fr;
        }

        .hotels-hero,
        .panel-head,
        .panel-footer {
            padding: 18px;
            border-radius: 16px;
        }

        .hero-action {
            width: 100%;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.querySelector('[data-hotel-search]');
        const rows = document.querySelectorAll('[data-hotel-row]');

        if (!input || !rows.length) {
            return;
        }

        input.addEventListener('input', function () {
            const value = input.value.trim().toLowerCase();

            rows.forEach(function (row) {
                row.style.display = row.textContent.toLowerCase().includes(value) ? '' : 'none';
            });
        });
    });
</script>
@endsection
