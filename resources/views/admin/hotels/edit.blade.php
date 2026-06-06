@extends('layouts.admin')

@section('page-title', 'Modifier Hotel')

@section('admin-content')
@php
    $hotelImage = $hotel->image
        ? (str_starts_with($hotel->image, 'http') ? $hotel->image : asset('storage/' . $hotel->image))
        : null;
@endphp

<div class="hotel-edit-page">
    <a href="{{ route('admin.hotels.index') }}" class="btn-back">
        <i class="bi bi-arrow-left"></i>
        <span>Retour aux hotels</span>
    </a>

    <section class="edit-hero">
        <div>
            <span class="hero-kicker"><i class="bi bi-pencil-square"></i> Modification hotel</span>
            <h2>{{ $hotel->nom }}</h2>
            <p>Modifiez les informations, l'image principale et la visibilite publique de cet hotel.</p>
        </div>
        <span class="status-pill {{ $hotel->actif ? 'active' : 'inactive' }}">
            {{ $hotel->actif ? 'Actif' : 'Inactif' }}
        </span>
    </section>

    <form action="{{ route('admin.hotels.update', $hotel) }}" method="POST" enctype="multipart/form-data" class="edit-form">
        @csrf
        @method('PUT')

        <div class="form-layout">
            <section class="form-card">
                <div class="card-title">
                    <span><i class="bi bi-building"></i></span>
                    <div>
                        <h3>Informations principales</h3>
                        <p>Nom, classement, adresse et description.</p>
                    </div>
                </div>

                <div class="fields-grid">
                    <div class="field">
                        <label for="nom">Nom de l'hotel</label>
                        <input id="nom" name="nom" value="{{ old('nom', $hotel->nom) }}" required>
                        @error('nom') <small>{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="etoiles">Etoiles</label>
                        <select id="etoiles" name="etoiles" required>
                            @foreach(range(1,5) as $stars)
                                <option value="{{ $stars }}" {{ old('etoiles', $hotel->etoiles) == $stars ? 'selected' : '' }}>{{ $stars }} etoile(s)</option>
                            @endforeach
                        </select>
                        @error('etoiles') <small>{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="ville">Ville</label>
                        <input id="ville" name="ville" value="{{ old('ville', $hotel->ville) }}" required>
                        @error('ville') <small>{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="pays">Pays</label>
                        <input id="pays" name="pays" value="{{ old('pays', $hotel->pays) }}" required>
                        @error('pays') <small>{{ $message }}</small> @enderror
                    </div>

                    <div class="field full">
                        <label for="adresse">Adresse</label>
                        <input id="adresse" name="adresse" value="{{ old('adresse', $hotel->adresse) }}" required>
                        @error('adresse') <small>{{ $message }}</small> @enderror
                    </div>

                    <div class="field full">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="5">{{ old('description', $hotel->description) }}</textarea>
                        @error('description') <small>{{ $message }}</small> @enderror
                    </div>
                </div>
            </section>

            <aside class="side-column">
                <section class="form-card">
                    <div class="card-title compact">
                        <span><i class="bi bi-image"></i></span>
                        <div>
                            <h3>Image</h3>
                            <p>Photo actuelle ou nouvelle image.</p>
                        </div>
                    </div>

                    <label for="image" class="upload-box">
                        <input id="image" type="file" name="image" accept="image/*" data-image-input>
                        <span class="image-preview" data-image-preview>
                            @if($hotelImage)
                                <img src="{{ $hotelImage }}" alt="{{ $hotel->nom }}">
                            @else
                                <i class="bi bi-cloud-arrow-up"></i>
                            @endif
                        </span>
                        <strong>{{ $hotelImage ? 'Changer l image' : 'Choisir une image' }}</strong>
                        <small>JPG, PNG ou WEBP max 2MB</small>
                    </label>
                    @error('image') <small class="error-text">{{ $message }}</small> @enderror
                </section>

                <section class="form-card">
                    <div class="card-title compact">
                        <span><i class="bi bi-broadcast"></i></span>
                        <div>
                            <h3>Publication</h3>
                            <p>Afficher ou masquer l'hotel.</p>
                        </div>
                    </div>

                    <label class="toggle-row" for="actif">
                        <span>
                            <strong>Hotel actif</strong>
                            <small>Visible dans la liste publique</small>
                        </span>
                        <input id="actif" name="actif" type="checkbox" value="1" {{ old('actif', $hotel->actif) ? 'checked' : '' }}>
                    </label>
                </section>
            </aside>

            <section class="form-card contact-card">
                <div class="card-title">
                    <span><i class="bi bi-telephone"></i></span>
                    <div>
                        <h3>Contact</h3>
                        <p>Coordonnees de l'etablissement.</p>
                    </div>
                </div>

                <div class="fields-grid">
                    <div class="field">
                        <label for="telephone">Telephone</label>
                        <input id="telephone" name="telephone" value="{{ old('telephone', $hotel->telephone) }}">
                        @error('telephone') <small>{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $hotel->email) }}">
                        @error('email') <small>{{ $message }}</small> @enderror
                    </div>
                </div>
            </section>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.hotels.index') }}" class="btn-cancel">
                <i class="bi bi-x-circle"></i>
                <span>Annuler</span>
            </a>
            <button type="submit" class="btn-save">
                <i class="bi bi-check-circle"></i>
                <span>Enregistrer les modifications</span>
            </button>
        </div>
    </form>
</div>

<style>
    .hotel-edit-page {
        --dark:#0A0F1E;
        --ink:#172033;
        --muted:#667085;
        --gold:#C9A84C;
        --gold2:#E8C97A;
        --border:#E7E2D8;
        --soft:#F8F5EE;
        display:grid;
        gap:20px;
    }

    .btn-back,.btn-cancel,.btn-save {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        text-decoration:none;
        font-weight:850;
        line-height:1.2;
    }

    .btn-back {
        width:fit-content;
        padding:10px 14px;
        border-radius:10px;
        color:var(--dark);
        background:#fff;
        border:1px solid var(--border);
    }

    .edit-hero {
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:18px;
        position:relative;
        overflow:hidden;
        padding:30px;
        border-radius:22px;
        color:#fff;
        background:linear-gradient(135deg,#0A0F1E,#1C2640);
        box-shadow:0 20px 46px rgba(10,15,30,.18);
    }

    .edit-hero::after {
        content:'';
        position:absolute;
        right:26px;
        bottom:-18px;
        width:170px;
        height:110px;
        opacity:.12;
        background:
            linear-gradient(to top,#fff 0 100%) 0 48px/16px 62px no-repeat,
            linear-gradient(to top,#fff 0 100%) 32px 14px/16px 96px no-repeat,
            linear-gradient(to top,#fff 0 100%) 64px 34px/16px 76px no-repeat,
            linear-gradient(to top,#fff 0 100%) 96px 0/16px 110px no-repeat,
            linear-gradient(to top,#fff 0 100%) 128px 44px/16px 66px no-repeat;
    }

    .edit-hero > * { position:relative; z-index:1; }

    .hero-kicker {
        display:inline-flex;
        align-items:center;
        gap:8px;
        color:var(--gold2);
        font-size:.76rem;
        font-weight:900;
        text-transform:uppercase;
        letter-spacing:.08em;
    }

    .edit-hero h2 {
        margin:12px 0 8px;
        font-size:clamp(2rem,4vw,3rem);
        line-height:1.05;
        font-weight:900;
    }

    .edit-hero p {
        max-width:650px;
        margin:0;
        color:rgba(255,255,255,.72);
        line-height:1.65;
    }

    .status-pill {
        display:inline-flex;
        padding:8px 12px;
        border-radius:999px;
        font-size:.78rem;
        font-weight:900;
        text-transform:uppercase;
        white-space:nowrap;
    }

    .status-pill.active { background:#E7F7EF; color:#0E6B3D; }
    .status-pill.inactive { background:#EEF2F7; color:#475467; }

    .edit-form { display:grid; gap:18px; }

    .form-layout {
        display:grid;
        grid-template-columns:minmax(0,2fr) minmax(280px,.9fr);
        gap:18px;
        align-items:start;
    }

    .contact-card { grid-column:1 / 2; }
    .side-column { display:grid; gap:18px; }

    .form-card {
        padding:22px;
        border-radius:18px;
        background:#fff;
        border:1px solid var(--border);
        box-shadow:0 10px 28px rgba(23,32,51,.07);
    }

    .card-title {
        display:flex;
        align-items:flex-start;
        gap:13px;
        margin-bottom:20px;
    }

    .card-title.compact { margin-bottom:16px; }

    .card-title > span {
        width:44px;
        height:44px;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        flex:0 0 auto;
        border-radius:13px;
        color:var(--gold2);
        background:var(--dark);
        font-size:1.1rem;
    }

    .card-title h3 {
        margin:0;
        color:var(--ink);
        font-size:1.12rem;
        font-weight:900;
    }

    .card-title p {
        margin:4px 0 0;
        color:var(--muted);
        font-size:.88rem;
        line-height:1.45;
    }

    .fields-grid {
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:16px;
    }

    .field.full { grid-column:1 / -1; }

    .field label {
        display:block;
        margin-bottom:7px;
        color:var(--ink);
        font-size:.82rem;
        font-weight:850;
    }

    .field input,.field select,.field textarea {
        width:100%;
        border:1px solid var(--border);
        border-radius:12px;
        padding:12px 13px;
        outline:none;
        background:#FCFBF8;
        color:var(--ink);
        font:inherit;
        transition:border-color .18s ease, box-shadow .18s ease, background .18s ease;
    }

    .field textarea {
        resize:vertical;
        min-height:130px;
    }

    .field input:focus,.field select:focus,.field textarea:focus {
        border-color:var(--gold);
        background:#fff;
        box-shadow:0 0 0 4px rgba(201,168,76,.12);
    }

    .field small,.error-text {
        display:block;
        margin-top:6px;
        color:#A12323;
        font-size:.78rem;
        font-weight:700;
    }

    .upload-box {
        display:grid;
        place-items:center;
        gap:8px;
        min-height:220px;
        padding:18px;
        border:1.5px dashed #D8CDAF;
        border-radius:16px;
        background:#FCFBF8;
        color:var(--muted);
        text-align:center;
        cursor:pointer;
    }

    .upload-box input { display:none; }

    .image-preview {
        width:132px;
        height:94px;
        display:grid;
        place-items:center;
        overflow:hidden;
        border-radius:18px;
        background:var(--soft);
        color:var(--gold);
        font-size:2rem;
    }

    .image-preview img {
        width:100%;
        height:100%;
        object-fit:cover;
    }

    .upload-box strong { color:var(--ink); }
    .upload-box small { font-size:.78rem; }

    .toggle-row {
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:14px;
        padding:14px;
        border-radius:14px;
        background:#FCFBF8;
        border:1px solid var(--border);
        cursor:pointer;
    }

    .toggle-row strong,.toggle-row small { display:block; }
    .toggle-row strong { color:var(--ink); font-size:.92rem; }
    .toggle-row small { margin-top:3px; color:var(--muted); font-size:.78rem; }
    .toggle-row input { width:22px; height:22px; accent-color:var(--gold); }

    .form-actions {
        position:sticky;
        bottom:0;
        display:flex;
        justify-content:flex-end;
        gap:12px;
        padding:16px;
        border:1px solid var(--border);
        border-radius:16px;
        background:rgba(255,255,255,.92);
        backdrop-filter:blur(12px);
        box-shadow:0 -8px 26px rgba(23,32,51,.06);
    }

    .btn-cancel,.btn-save {
        min-height:46px;
        padding:12px 16px;
        border-radius:12px;
        border:0;
        font-family:inherit;
        cursor:pointer;
    }

    .btn-cancel {
        color:var(--ink);
        background:#fff;
        border:1px solid var(--border);
    }

    .btn-save {
        color:var(--dark);
        background:linear-gradient(135deg,var(--gold),var(--gold2));
        box-shadow:0 12px 28px rgba(201,168,76,.22);
    }

    @media (max-width:1050px) {
        .form-layout { grid-template-columns:1fr; }
        .contact-card { grid-column:auto; }
    }

    @media (max-width:680px) {
        .edit-hero,.form-card { padding:18px; border-radius:16px; }
        .edit-hero { align-items:flex-start; flex-direction:column; }
        .fields-grid { grid-template-columns:1fr; }
        .form-actions { display:grid; }
        .btn-cancel,.btn-save { width:100%; }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.querySelector('[data-image-input]');
        const preview = document.querySelector('[data-image-preview]');

        if (!input || !preview) {
            return;
        }

        input.addEventListener('change', function () {
            const file = input.files && input.files[0];

            if (!file) {
                return;
            }

            const reader = new FileReader();
            reader.onload = function (event) {
                preview.innerHTML = '<img src="' + event.target.result + '" alt="Apercu image">';
            };
            reader.readAsDataURL(file);
        });
    });
</script>
@endsection
