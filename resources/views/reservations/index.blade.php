@extends('layouts.app')
@section('title', 'Mes Reservations')

@push('styles')
<style>
.res-list{padding:2rem 0 4rem}
.res-title{font-family:'Cormorant Garamond',serif;font-size:2rem;font-weight:700;color:#1a1a2e;margin-bottom:1.5rem}
.res-card{background:#fff;border:1px solid #E2D9CC;border-radius:14px;box-shadow:0 3px 16px rgba(0,0,0,.07);padding:1.2rem 1.4rem;margin-bottom:1rem}
.res-grid{display:grid;grid-template-columns:1.5fr 1.2fr .8fr .8fr auto;gap:1rem;align-items:center}
@media(max-width:900px){.res-grid{grid-template-columns:1fr}.res-actions{justify-content:flex-start}}
.res-hotel{font-family:'Cormorant Garamond',serif;font-size:1.15rem;font-weight:700;color:#1a1a2e;margin-bottom:4px}
.res-muted{color:#8492A6;font-size:.84rem}
.res-price{font-weight:800;color:#C9A84C}
.badge-st{display:inline-flex;align-items:center;gap:5px;padding:5px 11px;border-radius:30px;font-size:.75rem;font-weight:700}
.st-wait{background:#fff3cd;color:#856404}
.st-ok{background:#d4edda;color:#155724}
.st-cancel{background:#f8d7da;color:#721c24}
.st-done{background:#e2e3e5;color:#383d41}
.res-actions{display:flex;gap:8px;justify-content:flex-end;flex-wrap:wrap}
.btn-pay,.btn-cancel{border-radius:9px;padding:9px 13px;font-size:.8rem;font-weight:700;text-decoration:none;border:none;cursor:pointer;font-family:'Outfit',sans-serif;display:inline-flex;align-items:center;gap:6px}
.btn-pay{background:linear-gradient(135deg,#C9A84C,#E8C97A);color:#0A0F1E}
.btn-cancel{background:#fff;color:#c0392b;border:1px solid rgba(192,57,43,.35)}
.empty-box{text-align:center;background:#fff;border:1px solid #E2D9CC;border-radius:16px;padding:3rem}
</style>
@endpush

@section('content')
<div class="container res-list">
    <h2 class="res-title"><i class="bi bi-calendar-check me-2" style="color:#C9A84C"></i>Mes Reservations</h2>

    @forelse($reservations as $res)
        @php
            $isPaid = $res->paiement && $res->paiement->statut === 'reussi';
            $hasPendingPayment = $res->paiement && $res->paiement->statut === 'en_attente';
            $canPay = !$res->paiement || $res->paiement->statut === 'echoue';
            $displayStatus = ($res->statut === 'confirmee' && !$isPaid) ? 'en_attente' : $res->statut;
            $statusClass = [
                'en_attente' => 'st-wait',
                'confirmee' => 'st-ok',
                'annulee' => 'st-cancel',
                'terminee' => 'st-done',
            ][$displayStatus] ?? 'st-done';

            $statusLabel = [
                'en_attente' => 'En attente de paiement',
                'confirmee' => 'Réservation confirmée',
                'annulee' => 'Annulée',
                'terminee' => 'Terminée',
            ][$displayStatus] ?? $displayStatus;

            if ($hasPendingPayment && !$isPaid) {
                $statusLabel = 'Paiement en attente de validation';
            }
        @endphp

        <div class="res-card">
            <div class="res-grid">
                <div>
                    <div class="res-hotel">{{ optional($res->chambre->hotel)->nom ?? 'Hotel inconnu' }}</div>
                    <div class="res-muted">Chambre {{ $res->chambre->numero }} - {{ ucfirst($res->chambre->type) }}</div>
                </div>

                <div>
                    <div><i class="bi bi-calendar me-1" style="color:#C9A84C"></i>{{ $res->date_debut->format('d/m/Y') }} - {{ $res->date_fin->format('d/m/Y') }}</div>
                    <div class="res-muted">{{ $res->nombre_nuits }} nuit(s), {{ $res->nombre_personnes }} personne(s)</div>
                </div>

                <div class="res-price">{{ number_format($res->prix_total, 2) }} MAD</div>

                <div>
                    <span class="badge-st {{ $statusClass }}">
                        <i class="bi bi-circle-fill" style="font-size:.45rem"></i>{{ $statusLabel }}
                    </span>
                </div>

                <div class="res-actions">
                    @if($displayStatus === 'en_attente' && !$isPaid)
                        @if($canPay)
                            <a href="{{ route('paiements.create', $res) }}" class="btn-pay">
                                <i class="bi bi-credit-card"></i>Payer
                            </a>
                        @endif
                        <form method="POST" action="{{ route('reservations.destroy', $res) }}" onsubmit="return confirm('Annuler cette reservation ?')" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-cancel">
                                <i class="bi bi-x-circle"></i>Annuler
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

    @empty
        <div class="empty-box">
            <i class="bi bi-calendar-x" style="font-size:3rem;color:#C9A84C;opacity:.4"></i>
            <p class="res-muted" style="margin:1rem 0">Vous n'avez aucune reservation.</p>
            <a href="{{ route('hotels.index') }}" class="btn-gold">
                <i class="bi bi-search"></i>Reserver maintenant
            </a>
        </div>
    @endforelse

    <div style="display:flex;justify-content:center;margin-top:1.5rem">
        {{ $reservations->links() }}
    </div>
</div>
@endsection
