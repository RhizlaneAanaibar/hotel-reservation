@extends('layouts.app')
@section('title','Nos Hôtels')

@push('styles')
<style>
.page-hdr{background:linear-gradient(135deg,#0A0F1E,#16324F);padding:3rem 2.5rem}
.page-hdr h1{font-family:'Cormorant Garamond',serif;color:#fff;font-size:2rem;font-weight:700;margin-bottom:.3rem}
.page-hdr p{color:rgba(255,255,255,.5);font-size:.88rem}

.results-head{display:flex;align-items:center;justify-content:space-between;gap:1rem;padding:1.4rem 0 .2rem;flex-wrap:wrap}
.result-info{font-size:.83rem;color:#8492A6}
.result-info strong{color:#1a1a2e}
.new-search{background:#fff;color:#0A0F1E;border:1.5px solid #E2D9CC;border-radius:10px;padding:9px 15px;font-family:'Outfit',sans-serif;font-weight:700;font-size:.83rem;text-decoration:none;display:inline-flex;align-items:center;gap:7px;transition:all .2s}
.new-search:hover{border-color:#C9A84C;color:#8B6914;box-shadow:0 6px 18px rgba(201,168,76,.12)}

.hotels-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(340px,1fr));gap:1.8rem;padding:1.5rem 0 3rem}
.h-card{background:#fff;border-radius:18px;overflow:hidden;border:1px solid #E2D9CC;box-shadow:0 3px 16px rgba(0,0,0,.07);transition:all .3s cubic-bezier(.34,1.56,.64,1)}
.h-card:hover{transform:translateY(-7px) scale(1.01);box-shadow:0 18px 50px rgba(0,0,0,.13);border-color:rgba(201,168,76,.3)}
.h-img{position:relative;height:220px;overflow:hidden}
.h-img img{width:100%;height:100%;object-fit:cover;transition:transform .5s}
.h-card:hover .h-img img{transform:scale(1.07)}
.h-img-ov{position:absolute;inset:0;background:linear-gradient(to top,rgba(10,15,30,.6) 0%,transparent 55%)}
.h-img-ph{width:100%;height:100%;background:linear-gradient(135deg,#dde6ed,#c8d6e5);display:flex;align-items:center;justify-content:center;font-size:3rem;color:#a0aec0}
.h-stars-b{position:absolute;top:14px;left:14px;background:rgba(10,15,30,.75);backdrop-filter:blur(8px);border:1px solid rgba(201,168,76,.35);border-radius:30px;padding:5px 12px;color:#C9A84C;font-size:.72rem;font-weight:700;display:flex;align-items:center;gap:4px}
.h-note-b{position:absolute;top:14px;right:14px;background:#C9A84C;border-radius:10px;padding:5px 12px;color:#0A0F1E;font-size:.8rem;font-weight:700}
.h-ville-b{position:absolute;bottom:14px;left:14px}
.h-ville-tag{background:rgba(255,255,255,.15);backdrop-filter:blur(6px);border:1px solid rgba(255,255,255,.2);color:#fff;font-size:.75rem;font-weight:600;padding:4px 12px;border-radius:20px}
.h-body{padding:1.4rem 1.6rem}
.h-name{font-family:'Cormorant Garamond',serif;font-size:1.25rem;font-weight:700;color:#1a1a2e;margin-bottom:4px}
.h-loc{font-size:.8rem;color:#8492A6;display:flex;align-items:center;gap:5px;margin-bottom:10px}
.h-loc i{color:#C9A84C}
.h-chips{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:14px}
.chip{font-size:.7rem;font-weight:600;padding:4px 10px;border-radius:20px;display:inline-flex;align-items:center;gap:4px}
.cg{background:rgba(201,168,76,.1);color:#8B6914;border:1px solid rgba(201,168,76,.2)}
.cv{background:rgba(30,132,73,.08);color:#1E5631;border:1px solid rgba(30,132,73,.2)}
.cr{background:rgba(192,57,43,.07);color:#7B241C;border:1px solid rgba(192,57,43,.2)}
.h-div{height:1px;background:#E2D9CC;margin-bottom:14px}
.btn-det{width:100%;background:#0A0F1E;color:#fff;border:none;padding:13px;border-radius:12px;font-family:'Outfit',sans-serif;font-size:.875rem;font-weight:600;cursor:pointer;transition:all .25s;display:flex;align-items:center;justify-content:center;gap:8px;text-decoration:none}
.btn-det:hover{background:#C9A84C;color:#0A0F1E}

.empty{text-align:center;padding:5rem 2rem}
.empty i{font-size:4rem;color:#C9A84C;opacity:.25;display:block;margin-bottom:1rem}
.empty h3{font-family:'Cormorant Garamond',serif;font-size:1.5rem;margin-bottom:.5rem}
.empty p{color:#8492A6;font-size:.9rem;margin-bottom:1.5rem}
</style>
@endpush

@section('content')

{{-- PAGE HEADER --}}
<div class="page-hdr">
    <div class="container">
        <h1><i class="bi bi-building me-2" style="color:#C9A84C;"></i>Nos Hôtels</h1>
        <p>Trouvez l'hébergement idéal parmi notre sélection au Maroc</p>
    </div>
</div>

{{-- RÉSULTATS --}}
<div class="container">
    <div class="results-head">
        <div class="result-info">
            <strong>{{ $hotels->total() }}</strong> hôtel{{ $hotels->total()>1?'s':'' }} trouvé{{ $hotels->total()>1?'s':'' }}
            @if(request('ville')) dans <strong>« {{ request('ville') }} »</strong>@endif
            @if(request('date_debut') && request('date_fin'))
                du <strong>{{ \Carbon\Carbon::parse(request('date_debut'))->format('d/m/Y') }}</strong> au <strong>{{ \Carbon\Carbon::parse(request('date_fin'))->format('d/m/Y') }}</strong>
            @elseif(request('date_debut'))
                à partir du <strong>{{ \Carbon\Carbon::parse(request('date_debut'))->format('d/m/Y') }}</strong>
            @endif
            @if(request('etoiles')) avec <strong>{{ request('etoiles') }} étoile{{ request('etoiles')>1?'s':'' }}</strong>@endif
            @if(request('prix_max')) jusqu'à <strong>{{ request('prix_max') }} MAD/nuit</strong>@endif
            @if(request('disponible_seulement')) <strong>(chambres disponibles uniquement)</strong>@endif
        </div>

        <a href="{{ route('home') }}" class="new-search">
            <i class="bi bi-search"></i> Nouvelle recherche
        </a>
    </div>

    @if($hotels->count() > 0)
    <div class="hotels-grid">
        @foreach($hotels as $i => $h)
        <div class="h-card anim">
            <div class="h-img">
                @if($h->image)
                    @php
                        $hotelImage = str_starts_with($h->image, 'http')
                            ? $h->image
                            : Storage::url($h->image);
                    @endphp
                    <img src="{{ $hotelImage }}" alt="{{ $h->nom }}" loading="lazy">
                @else
                    <div class="h-img-ph"><i class="bi bi-building"></i></div>
                @endif
                <div class="h-img-ov"></div>
                <div class="h-stars-b">
                    @for($s=1;$s<=$h->etoiles;$s++)<i class="bi bi-star-fill"></i>@endfor
                    &nbsp;{{ $h->etoiles }}
                </div>
                @if($h->avis->count()>0)
                    <div class="h-note-b"><i class="bi bi-star-fill"></i> {{ number_format($h->note_moyenne,1) }}</div>
                @endif
                <div class="h-ville-b">
                    <span class="h-ville-tag"><i class="bi bi-geo-alt me-1"></i>{{ $h->ville }}</span>
                </div>
            </div>
            <div class="h-body">
                <div class="h-name">{{ $h->nom }}</div>
                <div class="h-loc"><i class="bi bi-map"></i>{{ $h->adresse }}, {{ $h->pays }}</div>
                <div class="h-chips">
                    <span class="chip cg"><i class="bi bi-door-open"></i>{{ $h->chambres->count() }} chambre(s)</span>
                    @php
                        $roomsForPrice = $h->chambres;

                        if (request('prix_max')) {
                            $roomsForPrice = $roomsForPrice->where('prix', '<=', (float) request('prix_max'));
                        }

                        $dispo = $roomsForPrice->where('disponible', true)->count();
                        $dispoDates = 0;

                        if (request('date_debut') || request('date_fin')) {
                            $dateDebut = request('date_debut') ?: now()->addDay()->format('Y-m-d');
                            $dateFin = request('date_fin') ?: date('Y-m-d', strtotime($dateDebut . ' +1 day'));

                            foreach ($roomsForPrice as $chambre) {
                                if ($chambre->disponible && $chambre->estDisponible($dateDebut, $dateFin)) {
                                    $dispoDates++;
                                }
                            }
                        } else {
                            $dispoDates = $dispo;
                        }

                        $prixDepart = $roomsForPrice->where('disponible', true)->min('prix') ?? $roomsForPrice->min('prix');
                    @endphp

                    @if($dispoDates > 0)
                        <span class="chip cv"><i class="bi bi-check-circle"></i>{{ $dispoDates }} dispo.</span>
                        <span class="chip cg"><i class="bi bi-tag"></i>Dès {{ number_format($prixDepart,0) }} MAD</span>
                    @else
                        <span class="chip cr"><i class="bi bi-x-circle"></i>Complet{{ (request('date_debut') || request('date_fin')) ? ' pour ces dates' : '' }}</span>
                    @endif
                </div>
                <div class="h-div"></div>
                <a href="{{ route('hotels.show',$h) }}" class="btn-det">
                    <i class="bi bi-eye"></i> Voir les détails &amp; chambres
                </a>
            </div>
        </div>
        @endforeach
    </div>
    <div style="display:flex;justify-content:center;padding-bottom:3rem;">
        {{ $hotels->withQueryString()->links('vendor.pagination.default') }}
    </div>
    @else
    <div class="empty">
        <i class="bi bi-building-x"></i>
        <h3>Aucun hôtel trouvé</h3>
        <p>Aucun hôtel ne correspond à votre recherche.<br>Essayez une autre ville depuis la page d'accueil.</p>
        <a href="{{ route('home') }}" class="btn-gold" style="text-decoration:none;">
            <i class="bi bi-arrow-left"></i> Retour à l'accueil
        </a>
    </div>
    @endif
</div>

@endsection
