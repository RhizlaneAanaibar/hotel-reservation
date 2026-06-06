<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>HotelBook — @yield('title','Hôtels au Maroc')</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
:root{--gold:#C9A84C;--gold2:#E8C97A;--dark:#0A0F1E;--cream:#F9F5EE;--text:#1a1a2e;--muted:#8492A6;--border:#E2D9CC;}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Outfit',sans-serif;background:var(--cream);color:var(--text)}

/* HEADER */
header{position:fixed;top:0;left:0;right:0;z-index:999;height:70px;
  background:rgba(10,15,30,.96);backdrop-filter:blur(16px);
  border-bottom:1px solid rgba(201,168,76,.18);
  display:flex;align-items:center;padding:0 2.5rem;justify-content:space-between}
.logo{display:flex;align-items:center;gap:12px;text-decoration:none}
.logo-mark{width:40px;height:40px;background:linear-gradient(135deg,var(--gold),var(--gold2));
  border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;color:var(--dark)}
.logo-mark svg{width:24px;height:24px;display:block}
.logo-name{font-family:'Cormorant Garamond',serif;font-size:1.5rem;font-weight:700;color:#fff}
.logo-name em{font-style:italic;color:var(--gold)}
nav{display:flex;align-items:center;gap:4px}
.nav-a{color:rgba(255,255,255,.65);text-decoration:none;font-size:.875rem;font-weight:500;
  padding:8px 15px;border-radius:8px;transition:all .2s;cursor:pointer;
  border:none;background:none;font-family:'Outfit',sans-serif}
.nav-a:hover,.nav-a.active{color:#fff;background:rgba(255,255,255,.08)}
.nav-a.active{color:var(--gold)}
.nav-login{border:1px solid rgba(201,168,76,.4);color:var(--gold)!important}
.nav-login:hover{background:rgba(201,168,76,.1)!important}
.nav-reg{background:linear-gradient(135deg,var(--gold),var(--gold2))!important;color:var(--dark)!important;font-weight:700!important}

/* FLASH */
.flash{padding:13px 20px;border-radius:10px;margin:16px 0;font-size:.88rem;display:flex;align-items:center;gap:10px}
.flash-ok{background:#d4edda;color:#155724;border:1px solid #c3e6cb}
.flash-err{background:#f8d7da;color:#721c24;border:1px solid #f5c6cb}
.flash-close{margin-left:auto;background:none;border:none;cursor:pointer;opacity:.6;font-size:1rem}

/* MAIN */
main{padding-top:70px;min-height:calc(100vh - 70px)}

/* FOOTER */
footer{background:var(--dark);border-top:1px solid rgba(201,168,76,.1);
  padding:2rem;text-align:center;color:rgba(255,255,255,.3);font-size:.82rem}
footer a{color:var(--gold);text-decoration:none}

/* CONTAINER */
.container{max-width:1160px;margin:0 auto;padding:0 2.5rem}

/* BOUTONS */
.btn-gold{background:linear-gradient(135deg,var(--gold),var(--gold2));color:var(--dark);border:none;
  padding:11px 24px;border-radius:10px;font-family:'Outfit',sans-serif;font-size:.9rem;font-weight:700;
  cursor:pointer;transition:all .2s;display:inline-flex;align-items:center;gap:8px;text-decoration:none}
.btn-gold:hover{transform:translateY(-1px);box-shadow:0 6px 20px rgba(201,168,76,.35)}
.btn-dark{background:var(--dark);color:#fff;border:none;padding:11px 24px;border-radius:10px;
  font-family:'Outfit',sans-serif;font-size:.9rem;font-weight:600;cursor:pointer;transition:all .2s;
  display:inline-flex;align-items:center;gap:8px;text-decoration:none}
.btn-dark:hover{background:var(--gold);color:var(--dark)}
.btn-outline{background:transparent;color:var(--gold);border:1.5px solid var(--gold);padding:10px 22px;
  border-radius:10px;font-family:'Outfit',sans-serif;font-size:.9rem;font-weight:600;cursor:pointer;
  transition:all .2s;display:inline-flex;align-items:center;gap:8px;text-decoration:none}
.btn-outline:hover{background:var(--gold);color:var(--dark)}

/* FORM */
.f-group{margin-bottom:1.1rem}
.f-label{display:block;font-size:.72rem;font-weight:700;color:var(--muted);
  text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px}
.f-input{width:100%;border:1.5px solid var(--border);border-radius:10px;padding:11px 14px;
  font-family:'Outfit',sans-serif;font-size:.9rem;color:var(--text);
  background:var(--cream);outline:none;transition:border-color .2s}
.f-input:focus{border-color:var(--gold);background:#fff}
.f-error{font-size:.77rem;color:#e74c3c;margin-top:4px;display:flex;align-items:center;gap:4px}
.f-invalid{border-color:#e74c3c!important}

/* CARD */
.card{background:#fff;border:1px solid var(--border);border-radius:16px;
  box-shadow:0 3px 16px rgba(0,0,0,.07);overflow:hidden;transition:all .25s}
.card:hover{transform:translateY(-4px);box-shadow:0 12px 36px rgba(0,0,0,.11)}

@keyframes up{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
.anim{animation:up .4s ease both}
</style>
@stack('styles')
</head>
<body>

{{-- HEADER --}}
<header>
    <a class="logo" href="{{ route('home') }}">
        <div class="logo-mark" aria-label="HotelBook">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M4 21V8.5L12 3l8 5.5V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M8 21v-7h8v7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M9 10h.01M12 10h.01M15 10h.01" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
            </svg>
        </div>
        <span class="logo-name">Hotel<em>Book</em></span>
    </a>
    <nav>
        <a class="nav-a {{ request()->routeIs('home') ? 'active' : '' }}"
           href="{{ route('home') }}"><i class="bi bi-house me-1"></i>Accueil</a>
        <a class="nav-a {{ request()->routeIs('hotels.*') ? 'active' : '' }}"
           href="{{ route('hotels.index') }}"><i class="bi bi-building me-1"></i>Hôtels</a>
        @guest
            <a class="nav-a nav-login" href="{{ route('login') }}">
                <i class="bi bi-box-arrow-in-right me-1"></i>Login
            </a>
            <a class="nav-a nav-reg" href="{{ route('register') }}">
                <i class="bi bi-person-plus me-1"></i>Register
            </a>
        @else
            <a class="nav-a {{ request()->routeIs('reservations.*') ? 'active' : '' }}"
               href="{{ route('reservations.index') }}">
                <i class="bi bi-calendar-check me-1"></i>Mes Réservations
            </a>
            @if(auth()->user()->isAdmin())
                <a class="nav-a" href="{{ route('admin.dashboard') }}" style="color:#e74c3c;">
                    <i class="bi bi-gear me-1"></i>Admin
                </a>
            @endif
            <div style="position:relative;">
                <button onclick="toggleDrop()" style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);border-radius:8px;padding:8px 14px;color:#fff;cursor:pointer;font-family:'Outfit',sans-serif;font-size:.875rem;display:flex;align-items:center;gap:8px;">
                    <i class="bi bi-person-circle"></i>{{ auth()->user()->name }}<i class="bi bi-chevron-down" style="font-size:.65rem;"></i>
                </button>
                <div id="user-drop" style="display:none;position:absolute;right:0;top:calc(100%+8px);background:#fff;border:1px solid var(--border);border-radius:10px;box-shadow:0 8px 24px rgba(0,0,0,.12);min-width:180px;overflow:hidden;z-index:100;">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" style="width:100%;padding:12px 16px;background:none;border:none;text-align:left;cursor:pointer;font-family:'Outfit',sans-serif;font-size:.875rem;color:#e74c3c;display:flex;align-items:center;gap:8px;">
                            <i class="bi bi-box-arrow-right"></i>Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        @endguest
    </nav>
</header>

{{-- FLASH --}}
<div class="container">
    @if(session('success'))
        <div class="flash flash-ok">
            <i class="bi bi-check-circle-fill"></i>{{ session('success') }}
            <button class="flash-close" onclick="this.parentElement.remove()"><i class="bi bi-x"></i></button>
        </div>
    @endif
    @if(session('error'))
        <div class="flash flash-err">
            <i class="bi bi-exclamation-circle-fill"></i>{{ session('error') }}
            <button class="flash-close" onclick="this.parentElement.remove()"><i class="bi bi-x"></i></button>
        </div>
    @endif
    @if($errors->any() && !$errors->hasBag('login'))
        <div class="flash flash-err">
            <i class="bi bi-exclamation-circle-fill"></i>
            <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
            <button class="flash-close" onclick="this.parentElement.remove()"><i class="bi bi-x"></i></button>
        </div>
    @endif
</div>

{{-- CONTENU --}}
<main>@yield('content')</main>

{{-- FOOTER --}}
<footer>
    <p>&copy; {{ date('Y') }} <a href="{{ route('home') }}">HotelBook</a> — Réservation d'hôtels au Maroc</p>
</footer>

<script>
function toggleDrop(){
    const d=document.getElementById('user-drop');
    d.style.display=d.style.display==='none'?'block':'none';
}
document.addEventListener('click',e=>{
    const d=document.getElementById('user-drop');
    if(d&&!e.target.closest('[onclick="toggleDrop()"]')&&!d.contains(e.target))d.style.display='none';
});
</script>
@stack('scripts')
</body>
</html>
