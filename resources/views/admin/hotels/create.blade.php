@extends('layouts.admin')

@section('page-title', 'Ajouter Hotel')

@section('admin-content')
<div class="hotel-form-page">
    <a href="{{ route('admin.hotels.index') }}" class="btn-back">
        <i class="bi bi-arrow-left"></i>
        <span>Retour aux hotels</span>
    </a>

    <section class="form-hero">
        <div>
            <span class="hero-kicker">
                <i class="bi bi-plus-circle"></i>
                Nouvel hotel
            </span>
            <h2>Ajouter un hotel</h2>
            <p>Remplissez les informations principales pour publier un nouvel hotel sur HotelBook.</p>
        </div>
    </section>

    <form action="{{ route('admin.hotels.store') }}" method="POST" enctype="multipart/form-data" class="hotel-form">
        @csrf

        <div class="form-grid">
            <section class="form-card span-2">
                <div class="card-head">
                    <div class="card-icon"><i class="bi bi-building"></i></div>
                    <div>
                        <h3>Informations principales</h3>
                        <p>Nom, adresse, localisation et description.</p>
                    </div>
                </div>

                <div class="fields-grid">
                    <div class="field">
                        <label for="nom">Nom de l'hotel</label>
                        <input id="nom" name="nom" value="{{ old('nom') }}" required placeholder="Ex: Hotel Atlas Palace">
                        @error('nom') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="etoiles">Etoiles</label>
                        <select id="etoiles" name="etoiles" required>
                            @foreach(range(1,5) as $stars)
                                <option value="{{ $stars }}" {{ old('etoiles', 4) == $stars ? 'selected' : '' }}>{{ $stars }} etoile(s)</option>
                            @endforeach
                        </select>
                        @error('etoiles') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="ville">Ville</label>
                        <input id="ville" name="ville" value="{{ old('ville') }}" required placeholder="Ex: Marrakech">
                        @error('ville') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="pays">Pays</label>
                        <input id="pays" name="pays" value="{{ old('pays', 'Maroc') }}" required>
                        @error('pays') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field full">
                        <label for="adresse">Adresse</label>
                        <input id="adresse" name="adresse" value="{{ old('adresse') }}" required placeholder="Adresse complete de l'hotel">
                        @error('adresse') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field full">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="5" placeholder="Decrivez l'ambiance, les services et les points forts...">{{ old('description') }}</textarea>
                        @error('description') <small class="field-error">{{ $message }}</small> @enderror
                    </div>
                </div>
            </section>

            <aside class="side-stack">
                <section class="form-card">
                    <div class="card-head compact">
                        <div class="card-icon"><i class="bi bi-image"></i></div>
                        <div>
                            <h3>Image</h3>
                            <p>Photo principale de l'hotel.</p>
                        </div>
                    </div>

                    <label class="upload-box" for="image">
                        <input id="image" type="file" name="image" accept="image/*" data-image-input>
                        <span class="upload-preview" data-image-preview>
                            <i class="bi bi-cloud-arrow-up"></i>
                        </span>
                        <strong>Choisir une image</strong>
                        <small>JPG, PNG ou WEBP max 2MB</small>
                    </label>
                    @error('image') <small class="field-error">{{ $message }}</small> @enderror
                </section>

                <section class="form-card">
                    <div class="card-head compact">
                        <div class="card-icon"><i class="bi bi-broadcast"></i></div>
                        <div>
                            <h3>Publication</h3>
                            <p>Controlez la visibilite.</p>
                        </div>
                    </div>

                    <label class="toggle-row" for="actif">
                        <span>
                            <strong>Hotel actif</strong>
                            <small>Visible dans la liste publique</small>
                        </span>
                        <input id="actif" name="actif" type="checkbox" value="1" {{ old('actif', true) ? 'checked' : '' }}>
                    </label>
                </section>
            </aside>

            <section class="form-card span-2">
                <div class="card-head">
                    <div class="card-icon"><i class="bi bi-telephone"></i></div>
                    <div>
                        <h3>Contact</h3>
                        <p>Coordonnees utilisees pour joindre l'etablissement.</p>
                    </div>
                </div>

                <div class="fields-grid">
                    <div class="field">
                        <label for="telephone">Telephone</label>
                        <input id="telephone" name="telephone" value="{{ old('telephone') }}" placeholder="+212 6 00 00 00 00">
                        @error('telephone') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="contact@hotel.com">
                        @error('email') <small class="field-error">{{ $message }}</small> @enderror
                    </div>
                </div>
            </section>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.hotels.index') }}" class="btn-cancel">
                <i class="bi bi-x-circle"></i>
                <span>Annuler</span>
            </a>
            <button type="submit" class="btn-submit">
                <i class="bi bi-check-circle"></i>
                <span>Enregistrer l'hotel</span>
            </button>
        </div>
    </form>
</div>

<style>
    .hotel-form-page {
        --dark: #0A0F1E;
        --ink: #172033;
        --muted: #667085;
        --gold: #C9A84C;
        --gold2: #E8C97A;
        --border: #E7E2D8;
        --soft: #F8F5EE;
        display: grid;
        gap: 20px;
    }

    .btn-back,
    .btn-cancel,
    .btn-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        font-weight: 850;
        line-height: 1.2;
        cursor: pointer;
    }

    .btn-back {
        width: fit-content;
        padding: 10px 14px;
        border-radius: 10px;
        color: var(--dark);
        background: #fff;
        border: 1px solid var(--border);
    }

    .form-hero {
        position: relative;
        overflow: hidden;
        padding: 30px;
        border-radius: 22px;
        color: #fff;
        background: linear-gradient(135deg, #0A0F1E, #1C2640);
        box-shadow: 0 20px 46px rgba(10, 15, 30, 0.18);
    }

    .form-hero::after {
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

    .hero-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--gold2);
        font-size: 0.76rem;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .form-hero h2 {
        margin: 12px 0 8px;
        font-size: clamp(2rem, 4vw, 3rem);
        line-height: 1.05;
        font-weight: 900;
    }

    .form-hero p {
        max-width: 650px;
        margin: 0;
        color: rgba(255,255,255,0.72);
        line-height: 1.65;
    }

    .hotel-form {
        display: grid;
        gap: 18px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: minmax(0, 2fr) minmax(280px, 0.9fr);
        gap: 18px;
        align-items: start;
    }

    .span-2 {
        grid-column: span 1;
    }

    .side-stack {
        display: grid;
        gap: 18px;
    }

    .form-card {
        padding: 22px;
        border-radius: 18px;
        background: #fff;
        border: 1px solid var(--border);
        box-shadow: 0 10px 28px rgba(23, 32, 51, 0.07);
    }

    .card-head {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        margin-bottom: 20px;
    }

    .card-head.compact {
        margin-bottom: 16px;
    }

    .card-icon {
        width: 44px;
        height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        border-radius: 13px;
        color: var(--gold2);
        background: var(--dark);
        font-size: 1.1rem;
    }

    .card-head h3 {
        margin: 0;
        color: var(--ink);
        font-size: 1.12rem;
        font-weight: 900;
    }

    .card-head p {
        margin: 4px 0 0;
        color: var(--muted);
        font-size: 0.88rem;
        line-height: 1.45;
    }

    .fields-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .field.full {
        grid-column: 1 / -1;
    }

    .field label {
        display: block;
        margin-bottom: 7px;
        color: var(--ink);
        font-size: 0.82rem;
        font-weight: 850;
    }

    .field input,
    .field select,
    .field textarea {
        width: 100%;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 12px 13px;
        outline: none;
        background: #FCFBF8;
        color: var(--ink);
        font: inherit;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }

    .field textarea {
        resize: vertical;
        min-height: 130px;
    }

    .field input:focus,
    .field select:focus,
    .field textarea:focus {
        border-color: var(--gold);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(201, 168, 76, 0.12);
    }

    .field-error {
        display: block;
        margin-top: 6px;
        color: #A12323;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .upload-box {
        display: grid;
        place-items: center;
        gap: 8px;
        min-height: 210px;
        padding: 18px;
        border: 1.5px dashed #D8CDAF;
        border-radius: 16px;
        background: #FCFBF8;
        color: var(--muted);
        text-align: center;
        cursor: pointer;
    }

    .upload-box input {
        display: none;
    }

    .upload-preview {
        width: 92px;
        height: 92px;
        display: grid;
        place-items: center;
        overflow: hidden;
        border-radius: 18px;
        background: var(--soft);
        color: var(--gold);
        font-size: 2rem;
    }

    .upload-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .upload-box strong {
        color: var(--ink);
    }

    .upload-box small {
        font-size: 0.78rem;
    }

    .toggle-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 14px;
        border-radius: 14px;
        background: #FCFBF8;
        border: 1px solid var(--border);
        cursor: pointer;
    }

    .toggle-row strong,
    .toggle-row small {
        display: block;
    }

    .toggle-row strong {
        color: var(--ink);
        font-size: 0.92rem;
    }

    .toggle-row small {
        margin-top: 3px;
        color: var(--muted);
        font-size: 0.78rem;
    }

    .toggle-row input {
        width: 22px;
        height: 22px;
        accent-color: var(--gold);
    }

    .form-actions {
        position: sticky;
        bottom: 0;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        padding: 16px;
        border: 1px solid var(--border);
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(12px);
        box-shadow: 0 -8px 26px rgba(23, 32, 51, 0.06);
    }

    .btn-cancel,
    .btn-submit {
        min-height: 46px;
        padding: 12px 16px;
        border-radius: 12px;
        border: 0;
        font-family: inherit;
    }

    .btn-cancel {
        color: var(--ink);
        background: #fff;
        border: 1px solid var(--border);
    }

    .btn-submit {
        color: var(--dark);
        background: linear-gradient(135deg, var(--gold), var(--gold2));
        box-shadow: 0 12px 28px rgba(201, 168, 76, 0.22);
    }

    @media (max-width: 1050px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 680px) {
        .form-hero,
        .form-card {
            padding: 18px;
            border-radius: 16px;
        }

        .fields-grid,
        .form-actions {
            grid-template-columns: 1fr;
        }

        .fields-grid {
            display: grid;
        }

        .form-actions {
            display: grid;
        }

        .btn-cancel,
        .btn-submit {
            width: 100%;
        }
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
                preview.innerHTML = '<i class="bi bi-cloud-arrow-up"></i>';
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
