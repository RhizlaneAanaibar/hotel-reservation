@extends('layouts.app')
@section('title','Accueil')

@push('styles')
<style>
.hero{min-height:calc(100vh - 70px);position:relative;display:flex;align-items:center;overflow:hidden}
.hero-bg{position:absolute;inset:0;background:url('https://images.unsplash.com/photo-1548013146-72479768bada?w=1600&q=80') center/cover no-repeat}
.hero-bg::after{content:'';position:absolute;inset:0;background:linear-gradient(160deg,rgba(10,15,30,.88) 0%,rgba(10,15,30,.6) 50%,rgba(10,15,30,.82) 100%)}
.hero-content{position:relative;z-index:1;max-width:1160px;margin:0 auto;padding:4rem 2.5rem;width:100%}
.eyebrow{display:inline-flex;align-items:center;gap:8px;border:1px solid rgba(201,168,76,.35);background:rgba(201,168,76,.08);color:#C9A84C;font-size:.72rem;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;padding:6px 16px;border-radius:30px;margin-bottom:1.8rem}
.eyebrow::before{content:'';width:6px;height:6px;background:#C9A84C;border-radius:50%}
.hero h1{font-family:'Cormorant Garamond',serif;font-size:clamp(2.8rem,6vw,5rem);font-weight:700;color:#fff;line-height:1.08;margin-bottom:1.4rem}
.hero h1 em{font-style:italic;color:#C9A84C;display:block}
.hero-sub{color:rgba(255,255,255,.55);font-size:1rem;font-weight:300;max-width:480px;line-height:1.8;margin-bottom:3rem}

/* SEARCH */
.search-wrap{background:rgba(255,255,255,.97);backdrop-filter:blur(20px);border-radius:20px;padding:1.6rem 1.8rem;box-shadow:0 30px 70px rgba(0,0,0,.4);max-width:960px}
.search-grid{display:grid;grid-template-columns:1.45fr .85fr .9fr 1.1fr auto;gap:14px;align-items:end}
@media(max-width:900px){.search-grid{grid-template-columns:1fr 1fr}}
@media(max-width:500px){.search-grid{grid-template-columns:1fr}}
.sf{display:flex;flex-direction:column}
.sf label{font-size:.65rem;font-weight:700;color:#8492A6;text-transform:uppercase;letter-spacing:1px;margin-bottom:7px;display:flex;align-items:center;gap:5px}
.sf label i{color:#C9A84C}
.si{border:1.5px solid #E2D9CC;border-radius:12px;padding:11px 15px;font-family:'Outfit',sans-serif;font-size:.88rem;background:#F9F5EE;outline:none;transition:all .2s;width:100%}
.si:focus{border-color:#C9A84C;background:#fff;box-shadow:0 0 0 3px rgba(201,168,76,.1)}
.btn-srch{background:linear-gradient(135deg,#C9A84C,#E8C97A);color:#0A0F1E;border:none;border-radius:12px;padding:12px 28px;font-family:'Outfit',sans-serif;font-size:.9rem;font-weight:700;cursor:pointer;transition:all .2s;display:flex;align-items:center;gap:8px;width:100%;justify-content:center;box-shadow:0 6px 20px rgba(201,168,76,.35)}
.btn-srch:hover{transform:translateY(-2px);box-shadow:0 10px 30px rgba(201,168,76,.45)}

/* STATS */
.stats-bar{background:#0A0F1E;padding:1.2rem 2.5rem;display:flex;align-items:center;justify-content:center;gap:3rem;flex-wrap:wrap;border-bottom:1px solid rgba(201,168,76,.12)}
.stat-num{font-family:'Cormorant Garamond',serif;font-size:1.6rem;font-weight:700;color:#C9A84C}
.stat-lbl{font-size:.7rem;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.8px;margin-top:2px;text-align:center}
.stat-sep{width:1px;height:36px;background:rgba(255,255,255,.1)}

/* FEATURES */
.features-section{padding:5rem 0;background:#fff}
.feat-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:1.8rem;margin-top:3rem}
.feat-card{text-align:center;padding:2rem 1.5rem;border:1px solid #E2D9CC;border-radius:14px;transition:all .25s}
.feat-card:hover{border-color:#C9A84C;transform:translateY(-4px);box-shadow:0 8px 28px rgba(201,168,76,.12)}
.feat-icon{width:58px;height:58px;background:rgba(201,168,76,.1);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:#C9A84C;margin:0 auto 1.2rem}
.feat-title{font-family:'Cormorant Garamond',serif;font-size:1.1rem;font-weight:700;color:#1a1a2e;margin-bottom:.5rem}
.feat-desc{font-size:.83rem;color:#8492A6;line-height:1.6}

/* CTA */
.cta-section{background:linear-gradient(135deg,#0A0F1E,#1C2640);padding:5rem 2.5rem;text-align:center}
.cta-section h2{font-family:'Cormorant Garamond',serif;font-size:2.2rem;font-weight:700;color:#fff;margin-bottom:1rem}
.cta-section p{color:rgba(255,255,255,.55);margin-bottom:2rem}
</style>
@endpush

@section('content')

{{-- HERO --}}
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-content">
        <div class="eyebrow">Hôtels de Luxe au Maroc</div>
        <h1>Découvrez le Maroc<em>autrement</em></h1>
        <p class="hero-sub">Des centaines d'hôtels triés sur le volet, de l'hôtel confortable au palace 5 étoiles.</p>

        {{-- FORMULAIRE DE RECHERCHE --}}
        <form action="{{ route('hotels.index') }}" method="GET" class="search-wrap">
            <div class="search-grid">
                <div class="sf">
                    <label><i class="bi bi-geo-alt"></i> Destination</label>
                    <input class="si" type="text" name="ville"
                           placeholder="Marrakech, Fès, Casablanca..."
                           value="{{ request('ville') }}"
                           required>
                </div>
                <div class="sf">
                    <label><i class="bi bi-tag"></i> Prix max / nuit (MAD)</label>
                           <input class="si" type="number" name="prix_max"
                           list="prix-options"
                           placeholder="Choisir ou ecrire..."
                           min="0"
                           value="{{ request('prix_max') }}">
                    <datalist id="prix-options">
                        <option value="500">
                        <option value="1000">
                        <option value="1500">
                        <option value="2000">
                        <option value="3000">
                        <option value="5000">
                    </datalist>
                </div>
                <div class="sf">
                    <label><i class="bi bi-star"></i> Etoiles</label>
                    <select class="si" name="etoiles">
                        <option value="">Toutes</option>
                        @for($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" {{ request('etoiles') == $i ? 'selected' : '' }}>
                                {{ $i }} etoile{{ $i > 1 ? 's' : '' }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="sf">
                    <label><i class="bi bi-check-circle"></i> Disponibilité</label>
                    <select class="si" name="disponible_seulement">
                        <option value="">Tous les hôtels</option>
                        <option value="1" {{ request('disponible_seulement') == '1' ? 'selected' : '' }}>Chambres disponibles uniquement</option>
                    </select>
                </div>
                <div class="sf">
                    <label style="visibility:hidden">Rechercher</label>
                    <button type="submit" class="btn-srch">
                        <i class="bi bi-search"></i> Rechercher
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

{{-- STATS --}}
<div class="stats-bar">
    <div><div class="stat-num">{{ \App\Models\Hotel::actif()->count() }}+</div><div class="stat-lbl">Hôtels</div></div>
    <div class="stat-sep"></div>
    <div><div class="stat-num">{{ \App\Models\Chambre::count() }}+</div><div class="stat-lbl">Chambres</div></div>
    <div class="stat-sep"></div>
    <div><div class="stat-num">{{ \App\Models\Hotel::actif()->distinct('ville')->count('ville') }}</div><div class="stat-lbl">Villes</div></div>
    <div class="stat-sep"></div>
    <div><div class="stat-num">100%</div><div class="stat-lbl">Sécurisé</div></div>
</div>

{{-- AVANTAGES --}}
<section class="features-section">
    <div class="container">
        <div style="text-align:center;">
            <div style="font-family:'Cormorant Garamond',serif;font-size:2rem;font-weight:700;">Pourquoi choisir <span style="color:#C9A84C;font-style:italic;">HotelBook</span> ?</div>
            <p style="color:#8492A6;margin-top:.5rem;">Une plateforme conçue pour votre confort et votre sécurité</p>
        </div>
        <div class="feat-grid">
            @foreach([
                ['bi-shield-check','Réservation sécurisée','Paiement 100% sécurisé avec confirmation immédiate par email.'],
                ['bi-arrow-counterclockwise','Annulation gratuite','Annulez jusqu\'à 24h avant votre arrivée sans frais.'],
                ['bi-headset','Support 24/7','Notre équipe est disponible à tout moment pour vous aider.'],
                ['bi-star','Avis vérifiés','Lisez des avis authentiques de voyageurs réels vérifiés.'],
            ] as $f)
            <div class="feat-card anim">
                <div class="feat-icon"><i class="bi {{ $f[0] }}"></i></div>
                <div class="feat-title">{{ $f[1] }}</div>
                <div class="feat-desc">{{ $f[2] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
@guest
<section class="cta-section">
    <h2>Prêt à voyager ?</h2>
    <p>Créez votre compte gratuitement et profitez de nos meilleures offres.</p>
    <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
        <a href="{{ route('register') }}" class="btn-gold">
            <i class="bi bi-person-plus"></i> Créer un compte
        </a>
        <a href="{{ route('hotels.index') }}" class="btn-outline">
            <i class="bi bi-search"></i> Parcourir les hôtels
        </a>
    </div>
</section>
@endguest
@endsection


