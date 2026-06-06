@extends('layouts.app')

@section('content')
@php
    $navSections = [
        [
            'label' => 'Vue generale',
            'items' => [
                [
                    'route' => 'admin.dashboard',
                    'active' => 'admin.dashboard',
                    'icon' => 'bi-grid-1x2-fill',
                    'title' => 'Dashboard',
                    'hint' => 'Synthese',
                ],
            ],
        ],
        [
            'label' => 'Gestion',
            'items' => [
                [
                    'route' => 'admin.hotels.index',
                    'active' => 'admin.hotels.*',
                    'icon' => 'bi-buildings-fill',
                    'title' => 'Hotels',
                    'hint' => 'Etablissements',
                ],
                [
                    'route' => 'admin.reservations',
                    'active' => 'admin.reservations*',
                    'icon' => 'bi-calendar2-check-fill',
                    'title' => 'Reservations',
                    'hint' => 'Demandes clients',
                ],
                [
                    'route' => 'admin.paiements.index',
                    'active' => 'admin.paiements*',
                    'icon' => 'bi-credit-card-2-front-fill',
                    'title' => 'Paiements',
                    'hint' => 'Transactions',
                ],
                [
                    'route' => 'admin.clients',
                    'active' => 'admin.clients*',
                    'icon' => 'bi-people-fill',
                    'title' => 'Clients',
                    'hint' => 'Comptes',
                ],
                [
                    'route' => 'admin.avis.index',
                    'active' => 'admin.avis*',
                    'icon' => 'bi-star-fill',
                    'title' => 'Avis',
                    'hint' => 'Commentaires',
                ],
            ],
        ],
        [
            'label' => 'Acces rapide',
            'items' => [
                [
                    'route' => 'home',
                    'active' => 'home',
                    'icon' => 'bi-house-door-fill',
                    'title' => 'Site public',
                    'hint' => 'Voir le front',
                ],
            ],
        ],
    ];
@endphp

<div class="admin-shell">
    <div class="admin-overlay" data-admin-overlay></div>

    <aside class="admin-sidebar" data-admin-sidebar aria-label="Menu administrateur">
        <div class="admin-brand">
            <a href="{{ route('admin.dashboard') }}" class="brand-link">
                <span class="brand-mark">
                    <i class="bi bi-gem"></i>
                </span>
                <span>
                    <strong>HotelBook</strong>
                    <small>Administration</small>
                </span>
            </a>

            <button class="icon-button sidebar-close" type="button" data-admin-toggle aria-label="Fermer le menu">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <nav class="admin-nav">
            @foreach($navSections as $section)
                <section class="nav-group">
                    <p class="nav-label">{{ $section['label'] }}</p>

                    @foreach($section['items'] as $item)
                        <a href="{{ route($item['route']) }}"
                           class="admin-nav-link {{ request()->routeIs($item['active']) ? 'active' : '' }}">
                            <span class="nav-icon">
                                <i class="bi {{ $item['icon'] }}"></i>
                            </span>
                            <span class="nav-copy">
                                <strong>{{ $item['title'] }}</strong>
                                <small>{{ $item['hint'] }}</small>
                            </span>
                        </a>
                    @endforeach
                </section>
            @endforeach
        </nav>

        <div class="admin-account">
            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=141923&color=ffffff&bold=true"
                 alt="Avatar {{ auth()->user()->name }}"
                 class="account-avatar">

            <div class="account-copy">
                <strong>{{ auth()->user()->name }}</strong>
                <span>Administrateur</span>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="logout-button">
                <i class="bi bi-box-arrow-right"></i>
                <span>Deconnexion</span>
            </button>
        </form>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <div class="topbar-title">
                <button class="icon-button menu-button" type="button" data-admin-toggle aria-label="Ouvrir le menu">
                    <i class="bi bi-list"></i>
                </button>

                <div>
                    <span class="topbar-kicker">Espace admin</span>
                    <h1>@yield('page-title', 'Dashboard')</h1>
                </div>
            </div>

            <div class="topbar-actions">
                <a href="{{ route('home') }}" class="topbar-link">
                    <i class="bi bi-arrow-up-right"></i>
                    <span>Voir le site</span>
                </a>
                <div class="topbar-user">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=c9a84c&color=0a0f1e&bold=true"
                         alt="Avatar {{ auth()->user()->name }}">
                    <span>{{ auth()->user()->name }}</span>
                </div>
            </div>
        </header>

        @if ($message = Session::get('success'))
            <div class="admin-alert success">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ $message }}</span>
                <button type="button" onclick="this.parentElement.remove()" aria-label="Fermer">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        @endif

        @if ($message = Session::get('error'))
            <div class="admin-alert danger">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span>{{ $message }}</span>
                <button type="button" onclick="this.parentElement.remove()" aria-label="Fermer">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        @endif

        <div class="admin-body">
            @yield('admin-content')
        </div>
    </main>
</div>

<style>
    :root {
        --admin-dark: #0f172a;
        --admin-panel: #151f32;
        --admin-line: rgba(255,255,255,.1);
        --admin-gold: #c9a84c;
        --admin-gold-soft: rgba(201,168,76,.16);
        --admin-muted: #8b97aa;
        --admin-bg: #f5f7fb;
        --admin-text: #111827;
    }

    .admin-shell {
        min-height: calc(100vh - 70px);
        background: var(--admin-bg);
    }

    .admin-sidebar {
        position: fixed;
        top: 70px;
        left: 0;
        z-index: 1000;
        display: flex;
        width: 292px;
        height: calc(100vh - 70px);
        flex-direction: column;
        background: linear-gradient(180deg, var(--admin-dark) 0%, var(--admin-panel) 100%);
        color: #fff;
        border-right: 1px solid rgba(15,23,42,.12);
        box-shadow: 16px 0 40px rgba(15,23,42,.16);
        overflow-y: auto;
    }

    .admin-brand {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 22px 20px 18px;
        border-bottom: 1px solid var(--admin-line);
    }

    .brand-link {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        color: #fff;
        text-decoration: none;
        min-width: 0;
    }

    .brand-mark {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        border-radius: 12px;
        background: linear-gradient(135deg, var(--admin-gold), #f2d782);
        color: #111827;
        box-shadow: 0 10px 24px rgba(201,168,76,.25);
    }

    .brand-link strong,
    .account-copy strong,
    .nav-copy strong {
        display: block;
        line-height: 1.15;
    }

    .brand-link small {
        display: block;
        margin-top: 3px;
        color: rgba(255,255,255,.6);
        font-size: .78rem;
    }

    .icon-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border: 1px solid transparent;
        border-radius: 10px;
        cursor: pointer;
        transition: .2s ease;
    }

    .sidebar-close {
        display: none;
        background: rgba(255,255,255,.08);
        color: #fff;
        border-color: var(--admin-line);
    }

    .admin-nav {
        flex: 1;
        padding: 18px 14px;
    }

    .nav-group + .nav-group {
        margin-top: 22px;
    }

    .nav-label {
        margin: 0 8px 9px;
        color: rgba(255,255,255,.46);
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .admin-nav-link {
        position: relative;
        display: flex;
        align-items: center;
        gap: 12px;
        min-height: 58px;
        padding: 10px 12px;
        border-radius: 12px;
        color: rgba(255,255,255,.76);
        text-decoration: none;
        transition: background .2s ease, color .2s ease, transform .2s ease;
    }

    .admin-nav-link:hover {
        color: #fff;
        background: rgba(255,255,255,.08);
        transform: translateX(2px);
    }

    .admin-nav-link.active {
        color: #fff;
        background: linear-gradient(135deg, rgba(201,168,76,.24), rgba(255,255,255,.08));
        box-shadow: inset 3px 0 0 var(--admin-gold);
    }

    .nav-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        border-radius: 10px;
        background: rgba(255,255,255,.08);
        color: var(--admin-gold);
    }

    .admin-nav-link.active .nav-icon {
        background: rgba(201,168,76,.18);
    }

    .nav-copy {
        min-width: 0;
    }

    .nav-copy strong {
        font-size: .92rem;
        font-weight: 700;
    }

    .nav-copy small {
        display: block;
        margin-top: 3px;
        color: rgba(255,255,255,.48);
        font-size: .76rem;
    }

    .admin-account {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0 14px 12px;
        padding: 14px;
        border: 1px solid var(--admin-line);
        border-radius: 14px;
        background: rgba(255,255,255,.06);
    }

    .account-avatar,
    .topbar-user img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }

    .account-copy {
        min-width: 0;
    }

    .account-copy strong {
        max-width: 160px;
        overflow: hidden;
        color: #fff;
        font-size: .9rem;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .account-copy span {
        color: rgba(255,255,255,.52);
        font-size: .76rem;
    }

    .logout-form {
        padding: 0 14px 18px;
    }

    .logout-button {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        width: 100%;
        min-height: 44px;
        border: 1px solid rgba(248,113,113,.25);
        border-radius: 12px;
        background: rgba(248,113,113,.1);
        color: #fecaca;
        cursor: pointer;
        font-weight: 700;
        transition: .2s ease;
    }

    .logout-button:hover {
        background: rgba(248,113,113,.18);
        color: #fff;
    }

    .admin-main {
        min-height: calc(100vh - 70px);
        margin-left: 292px;
    }

    .admin-topbar {
        position: sticky;
        top: 70px;
        z-index: 50;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        min-height: 82px;
        padding: 16px 30px;
        background: rgba(255,255,255,.92);
        border-bottom: 1px solid rgba(17,24,39,.08);
        backdrop-filter: blur(14px);
    }

    .topbar-title {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .menu-button {
        display: none;
        background: #fff;
        color: var(--admin-text);
        border-color: rgba(17,24,39,.12);
    }

    .menu-button:hover,
    .sidebar-close:hover {
        background: var(--admin-gold-soft);
        color: var(--admin-gold);
    }

    .topbar-kicker {
        display: block;
        margin-bottom: 3px;
        color: var(--admin-muted);
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .admin-topbar h1 {
        margin: 0;
        color: var(--admin-text);
        font-size: 1.45rem;
        font-weight: 800;
        line-height: 1.2;
    }

    .topbar-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .topbar-link,
    .topbar-user {
        display: inline-flex;
        align-items: center;
        min-height: 42px;
        border: 1px solid rgba(17,24,39,.1);
        border-radius: 12px;
        background: #fff;
    }

    .topbar-link {
        gap: 8px;
        padding: 0 14px;
        color: var(--admin-text);
        text-decoration: none;
        font-size: .86rem;
        font-weight: 700;
    }

    .topbar-link:hover {
        color: var(--admin-gold);
        border-color: rgba(201,168,76,.4);
    }

    .topbar-user {
        gap: 10px;
        padding: 4px 12px 4px 5px;
        color: var(--admin-text);
        font-size: .88rem;
        font-weight: 700;
    }

    .admin-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 22px 30px 0;
        padding: 14px 16px;
        border-radius: 12px;
        font-weight: 600;
    }

    .admin-alert.success {
        background: #ecfdf3;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .admin-alert.danger {
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .admin-alert button {
        margin-left: auto;
        border: 0;
        background: transparent;
        color: inherit;
        cursor: pointer;
        opacity: .65;
    }

    .admin-body {
        padding: 30px;
    }

    .admin-overlay {
        display: none;
    }

    @media (max-width: 992px) {
        .admin-sidebar {
            transform: translateX(-100%);
            transition: transform .25s ease;
        }

        .admin-sidebar.is-open {
            transform: translateX(0);
        }

        .sidebar-close,
        .menu-button {
            display: inline-flex;
        }

        .admin-main {
            margin-left: 0;
        }

        .admin-overlay.is-open {
            position: fixed;
            inset: 70px 0 0;
            z-index: 900;
            display: block;
            background: rgba(15,23,42,.46);
            backdrop-filter: blur(2px);
        }
    }

    @media (max-width: 640px) {
        .admin-topbar {
            align-items: flex-start;
            flex-direction: column;
            padding: 14px 18px;
        }

        .topbar-actions {
            width: 100%;
            justify-content: space-between;
        }

        .topbar-link span,
        .topbar-user span {
            display: none;
        }

        .admin-body {
            padding: 18px;
        }

        .admin-alert {
            margin: 18px 18px 0;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const sidebar = document.querySelector('[data-admin-sidebar]');
        const overlay = document.querySelector('[data-admin-overlay]');
        const toggles = document.querySelectorAll('[data-admin-toggle]');

        const setOpen = (open) => {
            sidebar?.classList.toggle('is-open', open);
            overlay?.classList.toggle('is-open', open);
            document.body.style.overflow = open ? 'hidden' : '';
        };

        toggles.forEach((toggle) => {
            toggle.addEventListener('click', () => {
                setOpen(!sidebar?.classList.contains('is-open'));
            });
        });

        overlay?.addEventListener('click', () => setOpen(false));

        window.addEventListener('resize', () => {
            if (window.innerWidth > 992) {
                setOpen(false);
            }
        });
    });
</script>
@endsection
