@extends('layouts.app')
@section('title', 'Reserver - ' . $chambre->hotel->nom)

@push('styles')
<style>
.resv-page{min-height:calc(100vh - 70px);background:#FAF6F0;padding:2.5rem 0 4rem}
.btn-retour{display:inline-flex;align-items:center;gap:8px;color:#C9A84C;text-decoration:none;font-weight:600;margin-bottom:1.2rem}
.resv-grid{display:grid;grid-template-columns:1fr 380px;gap:2rem;align-items:start}
@media(max-width:900px){.resv-grid{grid-template-columns:1fr}}
.resv-card,.recap-card{background:#fff;border:1px solid #e8e0d4;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,.07);overflow:hidden}
.resv-card-header{background:linear-gradient(135deg,#0D1B2A,#16324F);padding:1.4rem 1.8rem}
.resv-card-header h4{font-family:'Cormorant Garamond',serif;font-size:1.25rem;font-weight:700;color:#fff;margin-bottom:2px}
.resv-card-header p{color:rgba(255,255,255,.58);font-size:.86rem}
.resv-card-body,.recap-body{padding:1.8rem}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem}
@media(max-width:600px){.form-row{grid-template-columns:1fr}}
.form-group{margin-bottom:1rem}
.form-group label{display:block;font-size:.72rem;font-weight:700;color:#7a8599;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px}
.form-group input,.form-group select,.form-group textarea{width:100%;border:1.5px solid #e8e0d4;border-radius:10px;padding:11px 14px;font-size:.9rem;background:#FAF6F0;outline:none;font-family:'Outfit',sans-serif}
.form-group input:focus,.form-group select:focus,.form-group textarea:focus{border-color:#C9A84C;background:#fff}
.form-group textarea{min-height:90px;resize:vertical}
.btn-submit{width:100%;background:linear-gradient(135deg,#C9A84C,#E8C97A);color:#0A0F1E;border:none;padding:14px;border-radius:10px;font-weight:700;cursor:pointer;font-family:'Outfit',sans-serif;display:flex;align-items:center;justify-content:center;gap:8px}
.recap-hotel{font-family:'Cormorant Garamond',serif;font-size:1.35rem;font-weight:700;color:#1a1a2e;margin-bottom:4px}
.recap-chambre{color:#8492A6;font-size:.88rem;margin-bottom:1rem}
.recap-row{display:flex;justify-content:space-between;gap:1rem;padding:.8rem 0;border-top:1px solid #E2D9CC;font-size:.88rem}
.recap-row span:first-child{color:#8492A6}
.recap-row span:last-child{font-weight:700;color:#1a1a2e;text-align:right}
</style>
@endpush

@section('content')
<div class="resv-page">
    <div class="container">
        <a href="{{ route('hotels.show', $chambre->hotel) }}" class="btn-retour">
            <i class="bi bi-arrow-left"></i> Retour a {{ $chambre->hotel->nom }}
        </a>

        <div class="resv-grid">
            <div class="resv-card">
                <div class="resv-card-header">
                    <h4>Reserver votre chambre</h4>
                    <p>{{ $chambre->hotel->nom }} - Chambre N° {{ $chambre->numero }}</p>
                </div>

                <div class="resv-card-body">
                    @if($errors->any())
                        <div class="flash flash-err" style="margin-top:0">
                            <i class="bi bi-exclamation-circle-fill"></i>
                            <div>
                                @foreach($errors->all() as $e)
                                    <div>{{ $e }}</div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('reservations.store') }}">
                        @csrf
                        <input type="hidden" name="chambre_id" value="{{ $chambre->id }}">

                        <div class="form-row">
                            <div class="form-group">
                                <label>Date d'arrivee *</label>
                                <input type="date" name="date_debut" min="{{ date('Y-m-d') }}" value="{{ old('date_debut') }}" required>
                            </div>

                            <div class="form-group">
                                <label>Date de depart *</label>
                                <input type="date" name="date_fin" value="{{ old('date_fin') }}" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Nombre de personnes *</label>
                            <select name="nombre_personnes" required>
                                @for($p = 1; $p <= $chambre->capacite; $p++)
                                    <option value="{{ $p }}" {{ old('nombre_personnes') == $p ? 'selected' : '' }}>{{ $p }}</option>
                                @endfor
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Remarques</label>
                            <textarea name="remarques" placeholder="Ex: arrivee tardive, lit supplementaire...">{{ old('remarques') }}</textarea>
                        </div>

                        <button type="submit" class="btn-submit">
                            <i class="bi bi-calendar-check"></i> Confirmer la reservation
                        </button>
                    </form>
                </div>
            </div>

            <div class="recap-card">
                <div class="recap-body">
                    <div class="recap-hotel">{{ $chambre->hotel->nom }}</div>
                    <div class="recap-chambre">Chambre N° {{ $chambre->numero }}</div>

                    <div class="recap-row">
                        <span>Capacite</span>
                        <span>{{ $chambre->capacite }} personne(s)</span>
                    </div>

                    <div class="recap-row">
                        <span>Ville</span>
                        <span>{{ $chambre->hotel->ville }}</span>
                    </div>

                    <div class="recap-row">
                        <span>Prix / nuit</span>
                        <span>{{ number_format($chambre->prix, 2) }} MAD</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
