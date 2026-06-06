<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { margin:0; min-height:100vh; font-family:'Outfit',sans-serif; background:#050505; color:#fff; }
            .auth-shell { min-height:100vh; display:flex; align-items:center; justify-content:center; padding:2rem; background:radial-gradient(circle at top, rgba(255,255,255,.08), transparent 35%), radial-gradient(circle at bottom, rgba(201,168,76,.12), transparent 20%); }
            .auth-card { width:100%; max-width:520px; background:rgba(10,12,22,.96); border:1px solid rgba(255,255,255,.08); border-radius:28px; box-shadow:0 32px 80px rgba(0,0,0,.45); overflow:hidden; transform:translateY(20px); opacity:0; animation:card-float .75s ease-out forwards; position:relative; }
            .auth-card::before { content:''; position:absolute; top:-35px; right:-35px; width:120px; height:120px; background:radial-gradient(circle, rgba(201,168,76,.25), transparent 55%); border-radius:50%; pointer-events:none; }
            .auth-card-inner { padding:2rem 2.25rem 2.25rem; max-width:480px; margin:0 auto; text-align:left; }
            .auth-brand { text-align:center; margin-bottom:1.5rem; }
            .auth-brand h1 { font-size:2rem; font-weight:800; color:#f8f8ff; }
            .auth-brand p { margin-top:.65rem; color:#c9c9d1; line-height:1.6; }
            .auth-card-header { display:flex; align-items:center; justify-content:center; gap:.75rem; margin-bottom:1.75rem; }
            .auth-card-header .logo-mark { width:48px; height:48px; border-radius:14px; display:flex; align-items:center; justify-content:center; background:linear-gradient(135deg,#c9a84c,#e8c97a); color:#0a0f1e; font-size:1.25rem; }
            .auth-card-header .logo-mark svg { width:28px; height:28px; display:block; }
            .auth-card-header .logo-name { font-family:'Cormorant Garamond',serif; font-size:1.5rem; font-weight:700; color:#f8f8ff; }
            .auth-card-header .logo-name em { font-style:italic; color:#c9a84c; }
            .auth-footer { margin-top:1.5rem; display:flex; justify-content:center; align-items:center; gap:.35rem; color:#9ca3af; font-size:.95rem; }
            .auth-footer a { color:#c9a84c; font-weight:600; }
            .btn-primary-custom { width:100%; display:inline-flex; justify-content:center; align-items:center; text-align:center; background:linear-gradient(90deg,#c9a84c,#e8c97a); color:#0a0f1e; border:none; padding:14px 0; border-radius:14px; font-weight:700; letter-spacing:.02em; transition:transform .2s ease, box-shadow .2s ease; }
            .btn-primary-custom:hover { opacity:.97; transform:translateY(-1px); box-shadow:0 24px 50px rgba(201,168,76,.18); }
            .f-group { margin-bottom:1.2rem; }
            .f-input { width:100%; border:1.5px solid rgba(255,255,255,.16); border-radius:14px; padding:14px 14px 14px 16px; font-family:'Outfit',sans-serif; font-size:1rem; color:#f8f8ff; background:#000000; outline:none; transition:border-color .2s, box-shadow .2s, transform .2s; }
            .f-input::placeholder { color:rgba(248,248,255,.45); }
            .f-input:focus { border-color:#c9a84c; box-shadow:0 0 0 4px rgba(201,168,76,.12); transform:scale(1.01); }
            .f-input + .f-error { margin-top:.55rem; }
            .f-error { font-size:.82rem; color:#fca5a5; display:block; }
            .auth-card label { display:block; font-size:.9rem; font-weight:700; color:#c9c9d1; margin-bottom:.45rem; }
            .alert-box { border-radius:16px; border:1px solid rgba(245,158,11,.3); background:rgba(254,243,199,.12); color:#f8f8ff; padding:1rem; text-align:left; margin-bottom:1.25rem; }
            @keyframes card-float { to { opacity:1; transform:translateY(0); } }
        </style>
    </head>
    <body>
        <div class="auth-shell">
            <div class="auth-card">
                <div class="auth-card-inner">
                    <div class="auth-card-header">
                        <div class="logo-mark" aria-label="HotelBook">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M4 21V8.5L12 3l8 5.5V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M8 21v-7h8v7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M9 10h.01M12 10h.01M15 10h.01" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div class="logo-name">Hotel<em>Book</em></div>
                    </div>
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
