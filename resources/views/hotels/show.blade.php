{{--
=======================================================
  hotels/show.blade.php
  Fichier : resources/views/hotels/show.blade.php
=======================================================
--}}
@extends('layouts.app')
@section('title',$hotel->nom)

@push('styles')
<style>
.h-hero{background:linear-gradient(135deg,#0A0F1E,#16324F);padding:3rem 2.5rem}
.h-hero-inner{display:grid;grid-template-columns:1fr auto;gap:2rem;align-items:center;max-width:1160px;margin:0 auto}
@media(max-width:768px){.h-hero-inner{grid-template-columns:1fr}}
.h-hero-img{width:260px;height:190px;border-radius:14px;object-fit:cover;box-shadow:0 16px 40px rgba(0,0,0,.4)}
@media(max-width:768px){.h-hero-img{width:100%;height:220px}}
.h-hero h1{font-family:'Cormorant Garamond',serif;font-size:2rem;font-weight:700;color:#fff;margin-bottom:6px}
.h-hero-loc{color:rgba(255,255,255,.5);font-size:.88rem;margin-bottom:8px;display:flex;align-items:center;gap:6px}
.h-hero-loc i{color:#C9A84C}
.h-hero-stars{color:#C9A84C;margin-bottom:10px;font-size:.95rem}
.h-hero-tags{display:flex;gap:8px;flex-wrap:wrap}
.h-tag{font-size:.73rem;font-weight:600;padding:4px 12px;border-radius:20px;background:rgba(201,168,76,.15);color:#C9A84C;border:1px solid rgba(201,168,76,.3)}
.h-desc{background:#fff;border-bottom:1px solid #E2D9CC;padding:1.2rem 0}
.h-desc p{color:#8492A6;font-size:.88rem;line-height:1.7;max-width:800px;display:flex;align-items:flex-start;gap:8px}

.section-lbl{font-family:'Cormorant Garamond',serif;font-size:1.6rem;font-weight:700;color:#1a1a2e;margin-bottom:.3rem}
.section-sub{font-size:.82rem;color:#8492A6;margin-bottom:1.8rem}
.decor{height:3px;background:linear-gradient(to right,#C9A84C,transparent);border-radius:2px;width:60px;margin-bottom:1.5rem}

.ch-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(290px,1fr));gap:1.4rem}
.ch-card{background:#fff;border:1px solid #E2D9CC;border-radius:14px;overflow:hidden;box-shadow:0 3px 14px rgba(0,0,0,.06);transition:all .3s cubic-bezier(.34,1.56,.64,1)}
.ch-card:hover{transform:translateY(-5px);box-shadow:0 12px 36px rgba(0,0,0,.11);border-color:rgba(201,168,76,.3)}
.ch-card.indispo{opacity:.68}
.ch-card.indispo:hover{transform:none}
.ch-img{position:relative;height:170px;overflow:hidden}
.ch-img img{width:100%;height:100%;object-fit:cover;transition:transform .4s}
.ch-card:hover .ch-img img{transform:scale(1.06)}
.ch-img-ph{width:100%;height:100%;background:linear-gradient(135deg,#e8eef5,#d4dde8);display:flex;align-items:center;justify-content:center;font-size:2.8rem;color:#a0aec0}
.tp{position:absolute;top:12px;left:12px;font-size:.64rem;font-weight:800;letter-spacing:1px;text-transform:uppercase;padding:4px 12px;border-radius:20px;color:#fff}
.tp-s{background:linear-gradient(135deg,#636e72,#2d3436)}
.tp-d{background:linear-gradient(135deg,#2980b9,#1a5276)}
.tp-su{background:linear-gradient(135deg,#C9A84C,#8B6914)}
.tp-f{background:linear-gradient(135deg,#27ae60,#1a6b3a)}
.dp{position:absolute;top:12px;right:12px;font-size:.67rem;font-weight:700;padding:4px 11px;border-radius:20px}
.dp-y{background:#d4edda;color:#155724}
.dp-n{background:#f8d7da;color:#721c24}
.ch-body{padding:1.1rem 1.3rem 1.3rem}
.ch-num{font-family:'Cormorant Garamond',serif;font-size:1.05rem;font-weight:700;color:#1a1a2e;margin-bottom:5px}
.ch-desc{font-size:.78rem;color:#8492A6;line-height:1.55;margin-bottom:10px}
.ch-specs{display:flex;gap:14px;flex-wrap:wrap;margin-bottom:12px}
.sp{font-size:.74rem;color:#8492A6;display:flex;align-items:center;gap:4px}
.sp i{color:#C9A84C;font-size:.8rem}
.ch-foot{display:flex;align-items:center;justify-content:space-between;padding-top:12px;border-top:1px solid #E2D9CC}
.ch-prix{font-family:'Cormorant Garamond',serif;font-size:1.2rem;font-weight:700;color:#C9A84C}
.ch-prix small{font-family:'Outfit',sans-serif;font-size:.68rem;color:#8492A6;font-weight:400}
.btn-rsv{background:linear-gradient(135deg,#0A0F1E,#1C2640);color:#fff;border:none;padding:9px 18px;border-radius:10px;font-family:'Outfit',sans-serif;font-size:.8rem;font-weight:600;cursor:pointer;transition:all .25s;display:flex;align-items:center;gap:6px;text-decoration:none}
.btn-rsv:hover{background:linear-gradient(135deg,#C9A84C,#E8C97A);color:#0A0F1E;transform:scale(1.03)}
.btn-rsv-connect{background:rgba(201,168,76,.1);color:#8B6914;border:1px solid rgba(201,168,76,.3);padding:9px 16px;border-radius:10px;font-family:'Outfit',sans-serif;font-size:.78rem;font-weight:600;cursor:pointer;transition:all .2s;display:flex;align-items:center;gap:6px;text-decoration:none;white-space:nowrap}
.btn-rsv-connect:hover{background:#C9A84C;color:#0A0F1E}
.btn-rsv-off{background:#f0ebe3;color:#b0a898;border:none;padding:9px 16px;border-radius:10px;font-family:'Outfit',sans-serif;font-size:.8rem;font-weight:600;cursor:not-allowed;display:flex;align-items:center;gap:6px}

.avis-section{background:#fff;border-top:1px solid #E2D9CC;padding:3rem 0}
.avis-grid{display:grid;grid-template-columns:1fr 360px;gap:2rem}
@media(max-width:768px){.avis-grid{grid-template-columns:1fr}}
.avis-item{background:#F9F5EE;border:1px solid #E2D9CC;border-radius:12px;padding:1rem 1.2rem;margin-bottom:10px}
.avis-hdr{display:flex;align-items:center;justify-content:space-between;margin-bottom:5px}
.avis-user{font-weight:600;font-size:.88rem;color:#1a1a2e}
.avis-stars{color:#C9A84C;font-size:.78rem}
.avis-date{font-size:.73rem;color:#8492A6;margin-bottom:5px}
.avis-txt{font-size:.83rem;color:#5a6478;line-height:1.6}
.avis-form{background:#F9F5EE;border:1px solid #E2D9CC;border-radius:14px;padding:1.5rem}
.avis-form h5{font-family:'Cormorant Garamond',serif;font-size:1.1rem;font-weight:700;color:#1a1a2e;margin-bottom:1rem}
</style>
@endpush

@section('content')
{{-- BREADCRUMB --}}
<div class="container" style="padding-top:1rem;padding-bottom:.5rem;">
    <div style="display:flex;align-items:center;gap:6px;font-size:.8rem;color:#8492A6;">
        <a href="{{ route('home') }}" style="color:#C9A84C;text-decoration:none;"><i class="bi bi-house me-1"></i>Accueil</a>
        <i class="bi bi-chevron-right" style="font-size:.6rem;"></i>
        <a href="{{ route('hotels.index') }}" style="color:#C9A84C;text-decoration:none;">Hôtels</a>
        <i class="bi bi-chevron-right" style="font-size:.6rem;"></i>
        <span>{{ $hotel->nom }}</span>
    </div>
</div>

{{-- HOTEL HERO --}}
<div class="h-hero">
    <div class="h-hero-inner">
        <div>
            <div class="h-hero-stars">
                @for($s=1;$s<=$hotel->etoiles;$s++)<i class="bi bi-star-fill"></i>@endfor
                <span style="color:rgba(255,255,255,.45);font-size:.78rem;margin-left:6px;">{{ $hotel->etoiles }} étoile(s)</span>
            </div>
            <h1>{{ $hotel->nom }}</h1>
            <div class="h-hero-loc"><i class="bi bi-geo-alt"></i>{{ $hotel->adresse }}, {{ $hotel->ville }}, {{ $hotel->pays }}</div>
            <div class="h-hero-tags">
                @if($hotel->telephone) <span class="h-tag"><i class="bi bi-telephone me-1"></i>{{ $hotel->telephone }}</span> @endif
                @if($hotel->email)     <span class="h-tag"><i class="bi bi-envelope me-1"></i>{{ $hotel->email }}</span> @endif
                <span class="h-tag"><i class="bi bi-door-open me-1"></i>{{ $hotel->chambres->count() }} chambres</span>
                @if($hotel->avis->count()>0)
                    <span class="h-tag"><i class="bi bi-star me-1"></i>{{ number_format($hotel->note_moyenne,1) }}/5 ({{ $hotel->avis->count() }} avis)</span>
                @endif
            </div>
        </div>
        @if($hotel->image)
            @php
                $hotelImage = str_starts_with($hotel->image, 'http')
                    ? $hotel->image
                    : Storage::url($hotel->image);
            @endphp
            <img src="{{ $hotelImage }}" alt="{{ $hotel->nom }}" class="h-hero-img">
        @endif
    </div>
</div>

{{-- DESCRIPTION --}}
@if($hotel->description)
<div class="h-desc">
    <div class="container">
        <p><i class="bi bi-info-circle" style="color:#C9A84C;flex-shrink:0;"></i>{{ $hotel->description }}</p>
    </div>
</div>
@endif

{{-- CHAMBRES --}}
<section style="padding:2.5rem 0 4rem;">
    <div class="container">
        <div class="section-lbl"><i class="bi bi-door-open me-2" style="color:#C9A84C;"></i>Chambres</div>
        <div class="decor"></div>
        <div class="section-sub">{{ $hotel->chambres->where('disponible',true)->count() }} disponible(s) sur {{ $hotel->chambres->count() }}</div>

        @if($hotel->chambres->count() > 0)
        <div class="ch-grid">
            @foreach($hotel->chambres as $i => $c)
            @php
                $typeMap = ['simple' => 'tp-s', 'double' => 'tp-d', 'suite' => 'tp-su', 'familiale' => 'tp-f'];
                $cardClass = $c->disponible ? '' : 'indispo';
            @endphp
            <div class="ch-card {{ $cardClass }} anim">
                <div class="ch-img">
                    @if($c->image)
                        @php
                            $chambreImage = str_starts_with($c->image, 'http')
                                ? $c->image
                                : Storage::url($c->image);
                        @endphp
                        <img src="{{ $chambreImage }}" alt="Chambre {{ $c->numero }}" loading="lazy">
                    @else
                        <div class="ch-img-ph"><i class="bi bi-door-open"></i></div>
                    @endif
                    <div class="tp {{ $typeMap[$c->type] ?? 'tp-s' }}">{{ $c->type }}</div>
                    <div class="dp {{ $c->disponible?'dp-y':'dp-n' }}">
                        <i class="bi bi-{{ $c->disponible?'check-circle':'x-circle' }} me-1"></i>
                        {{ $c->disponible?'Disponible':'Non disponible' }}
                    </div>
                </div>
                <div class="ch-body">
                    <div class="ch-num">Chambre N° {{ $c->numero }}</div>
                    @if($c->description) <div class="ch-desc">{{ $c->description }}</div> @endif
                    <div class="ch-specs">
                        <div class="sp"><i class="bi bi-people"></i>{{ $c->capacite }} pers. max</div>
                        <div class="sp"><i class="bi bi-door-open"></i>{{ ucfirst($c->type) }}</div>
                    </div>
                    <div class="ch-foot">
                        <div class="ch-prix">{{ number_format($c->prix,2) }} MAD<small>/nuit</small></div>
                        @if($c->disponible)
                            @auth
                                <a href="{{ route('reservations.create',$c) }}" class="btn-rsv">
                                    <i class="bi bi-calendar-plus"></i>Réserver
                                </a>
                            @else
                                <a href="{{ route('login') }}?redirect={{ urlencode(route('reservations.create',$c)) }}&reservation=1"
                                   class="btn-rsv-connect">
                                    <i class="bi bi-calendar-plus"></i>Réserver
                                </a>
                            @endauth
                        @else
                            <div class="btn-rsv-off"><i class="bi bi-x-circle"></i>Indisponible</div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
            <div style="text-align:center;padding:3rem;color:#8492A6;">
                <i class="bi bi-door-closed" style="font-size:3rem;opacity:.3;display:block;margin-bottom:1rem;"></i>
                <p>Aucune chambre disponible pour cet hôtel.</p>
            </div>
        @endif
    </div>
</section>

{{-- AVIS --}}
<section class="avis-section">
    <div class="container">
        <div class="avis-grid">
            <div>
                <div class="section-lbl"><i class="bi bi-chat-square-text me-2" style="color:#C9A84C;"></i>Avis clients</div>
                <div class="decor"></div>
                <div class="section-sub">{{ $hotel->avis->count() }} avis — Moy. {{ $hotel->avis->count()>0?number_format($hotel->note_moyenne,1).'/5':'Aucun avis' }}</div>
                @forelse($hotel->avis as $av)
                <div class="avis-item">
                    <div class="avis-hdr">
                        <span class="avis-user"><i class="bi bi-person-circle me-1" style="color:#C9A84C;"></i>{{ $av->user->name }}</span>
                        <div class="avis-stars">@for($s=1;$s<=5;$s++)<i class="bi bi-star{{ $s<=$av->note?'-fill':'' }}"></i>@endfor</div>
                    </div>
                    <div class="avis-date">{{ $av->created_at->diffForHumans() }}</div>
                    @if($av->commentaire) <div class="avis-txt">{{ $av->commentaire }}</div> @endif
                    @auth @if(\Illuminate\Support\Facades\Auth::id()===$av->user_id)
                        <form method="POST" action="{{ route('avis.destroy',$av) }}" style="margin-top:6px;" onsubmit="return confirm('Supprimer ?')">
                            @csrf @method('DELETE')
                            <button style="background:none;border:none;color:#e74c3c;font-size:.75rem;cursor:pointer;"><i class="bi bi-trash me-1"></i>Supprimer</button>
                        </form>
                    @endif @endauth
                </div>
                @empty
                    <p style="color:#8492A6;font-size:.88rem;padding:1rem 0;"><i class="bi bi-chat-square me-2"></i>Soyez le premier à laisser un avis !</p>
                @endforelse
            </div>
            <div>
                @auth
                <div class="avis-form">
                    <h5><i class="bi bi-pencil-square me-2" style="color:#C9A84C;"></i>Laisser un avis</h5>
                    <form method="POST" action="{{ route('avis.store',$hotel) }}">
                        @csrf
                        <div class="f-group">
                            <label class="f-label">Note</label>
                            <select name="note" class="f-input" required>
                                @for($s=5;$s>=1;$s--)
                                    <option value="{{ $s }}" {{ old('note')==$s?'selected':'' }}>{{ $s }} {{ str_repeat('⭐',$s) }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="f-group">
                            <label class="f-label">Commentaire (optionnel)</label>
                            <textarea name="commentaire" class="f-input" rows="4" placeholder="Votre expérience...">{{ old('commentaire') }}</textarea>
                        </div>
                        <button type="submit" class="btn-gold" style="width:100%;justify-content:center;">
                            <i class="bi bi-send"></i>Publier mon avis
                        </button>
                    </form>
                </div>
                @else
                <div class="avis-form" style="text-align:center;">
                    <i class="bi bi-lock" style="font-size:2.5rem;color:#C9A84C;opacity:.5;display:block;margin-bottom:1rem;"></i>
                    <h5 style="font-family:'Cormorant Garamond',serif;">Connectez-vous pour laisser un avis</h5>
                    <p style="color:#8492A6;font-size:.83rem;margin:1rem 0;">Partagez votre expérience avec les autres voyageurs.</p>
                    <a href="{{ route('login') }}" class="btn-gold" style="text-decoration:none;justify-content:center;">
                        <i class="bi bi-box-arrow-in-right"></i>Se connecter
                    </a>
                </div>
                @endauth
            </div>
        </div>
    </div>
</section>
@endsection
