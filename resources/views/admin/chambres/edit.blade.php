@extends('layouts.admin')

@section('page-title', 'Modifier Chambre')

@section('admin-content')
@php
    $roomImage = $chambre->image
        ? (str_starts_with($chambre->image, 'http') ? $chambre->image : asset('storage/' . $chambre->image))
        : null;
@endphp

<div class="room-edit-page">
    <a href="{{ route('admin.hotels.chambres.index', $hotel) }}" class="btn-back">
        <i class="bi bi-arrow-left"></i>
        <span>Retour aux chambres</span>
    </a>

    <section class="edit-hero">
        <div>
            <span class="hero-kicker">
                <i class="bi bi-pencil-square"></i>
                Modification chambre
            </span>
            <h2>Chambre N° {{ $chambre->numero }}</h2>
            <p>{{ $hotel->nom }} - mettez a jour le type, le tarif, la capacite et la disponibilite.</p>
        </div>

        <span class="status-pill {{ $chambre->disponible ? 'active' : 'inactive' }}">
            <i class="bi {{ $chambre->disponible ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }}"></i>
            {{ $chambre->disponible ? 'Disponible' : 'Indisponible' }}
        </span>
    </section>

    <form action="{{ route('admin.hotels.chambres.update', [$hotel, $chambre]) }}" method="POST" enctype="multipart/form-data" class="edit-form">
        @csrf
        @method('PUT')

        <div class="form-layout">
            <section class="form-card">
                <div class="card-title">
                    <span><i class="bi bi-door-open"></i></span>
                    <div>
                        <h3>Informations principales</h3>
                        <p>Numero, categorie, prix par nuit et capacite.</p>
                    </div>
                </div>

                <div class="fields-grid">
                    <div class="field">
                        <label for="numero">Numero</label>
                        <input id="numero" name="numero" value="{{ old('numero', $chambre->numero) }}" required>
                        @error('numero') <small>{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="type">Type</label>
                        <select id="type" name="type" required>
                            @foreach(['simple','double','suite','familiale'] as $type)
                                <option value="{{ $type }}" {{ old('type', $chambre->type) === $type ? 'selected' : '' }}>
                                    {{ ucfirst($type) }}
                                </option>
                            @endforeach
                        </select>
                        @error('type') <small>{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="prix">Prix par nuit (MAD)</label>
                        <input id="prix" name="prix" type="number" step="0.01" min="0" value="{{ old('prix', $chambre->prix) }}" required>
                        @error('prix') <small>{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="capacite">Capacite</label>
                        <input id="capacite" name="capacite" type="number" min="1" value="{{ old('capacite', $chambre->capacite) }}" required>
                        @error('capacite') <small>{{ $message }}</small> @enderror
                    </div>

                    <div class="field full">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="5">{{ old('description', $chambre->description) }}</textarea>
                        @error('description') <small>{{ $message }}</small> @enderror
                    </div>
                </div>
            </section>

            <aside class="side-card">
                <div class="card-title compact">
                    <span><i class="bi bi-image"></i></span>
                    <div>
                        <h3>Image & statut</h3>
                        <p>Photo de la chambre et disponibilite.</p>
                    </div>
                </div>

                <div class="image-preview">
                    @if($roomImage)
                        <img src="{{ $roomImage }}" alt="Chambre {{ $chambre->numero }}">
                    @else
                        <div class="image-placeholder">
                            <i class="bi bi-door-closed"></i>
                            <span>Aucune image</span>
                        </div>
                    @endif
                </div>

                <div class="field">
                    <label for="image">Nouvelle image</label>
                    <input id="image" name="image" type="file" accept="image/*">
                    @error('image') <small>{{ $message }}</small> @enderror
                </div>

                <label class="switch-row" for="disponible">
                    <span>
                        <strong>Chambre disponible</strong>
                        <small>Visible comme disponible a la reservation.</small>
                    </span>
                    <input id="disponible" name="disponible" type="checkbox" value="1" {{ old('disponible', $chambre->disponible) ? 'checked' : '' }}>
                </label>
            </aside>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.hotels.chambres.index', $hotel) }}" class="btn-cancel">
                <i class="bi bi-x-circle"></i>
                <span>Annuler</span>
            </a>
            <button type="submit" class="btn-save">
                <i class="bi bi-check-circle"></i>
                <span>Enregistrer</span>
            </button>
        </div>
    </form>
</div>

<style>
    .room-edit-page {
        display: grid;
        gap: 18px;
    }

    .btn-back,
    .btn-cancel,
    .btn-save {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 15px;
        border-radius: 11px;
        font-size: .86rem;
        font-weight: 800;
        text-decoration: none;
        transition: .2s ease;
        cursor: pointer;
    }

    .btn-back {
        justify-self: start;
        background: #fff;
        color: #111827;
        border: 1px solid rgba(17,24,39,.1);
    }

    .btn-back:hover,
    .btn-cancel:hover,
    .btn-save:hover {
        transform: translateY(-1px);
    }

    .edit-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 28px;
        border-radius: 18px;
        background: linear-gradient(135deg, #101827 0%, #1f2a44 70%, #283655 100%);
        color: #fff;
        box-shadow: 0 18px 45px rgba(15,23,42,.18);
    }

    .hero-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
        color: #f2d782;
        font-size: .74rem;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .edit-hero h2 {
        margin: 0;
        font-size: 1.8rem;
        font-weight: 800;
    }

    .edit-hero p {
        max-width: 660px;
        margin: 8px 0 0;
        color: rgba(255,255,255,.68);
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-height: 36px;
        padding: 0 13px;
        border-radius: 999px;
        font-size: .8rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .status-pill.active {
        background: rgba(34,197,94,.15);
        color: #bbf7d0;
        border: 1px solid rgba(187,247,208,.24);
    }

    .status-pill.inactive {
        background: rgba(148,163,184,.14);
        color: #e2e8f0;
        border: 1px solid rgba(226,232,240,.18);
    }

    .edit-form {
        display: grid;
        gap: 18px;
    }

    .form-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 360px;
        gap: 18px;
        align-items: start;
    }

    .form-card,
    .side-card {
        border: 1px solid rgba(17,24,39,.08);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 10px 30px rgba(15,23,42,.06);
    }

    .form-card {
        padding: 24px;
    }

    .side-card {
        display: grid;
        gap: 18px;
        padding: 20px;
    }

    .card-title {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 22px;
    }

    .card-title.compact {
        margin-bottom: 0;
    }

    .card-title > span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        border-radius: 12px;
        background: #fff7df;
        color: #9a6a00;
    }

    .card-title h3 {
        margin: 0;
        color: #111827;
        font-size: 1.12rem;
        font-weight: 800;
    }

    .card-title p {
        margin: 3px 0 0;
        color: #7b8798;
        font-size: .84rem;
    }

    .fields-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .field {
        display: grid;
        gap: 7px;
    }

    .field.full {
        grid-column: 1 / -1;
    }

    .field label {
        color: #64748b;
        font-size: .74rem;
        font-weight: 800;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .field input,
    .field select,
    .field textarea {
        width: 100%;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        background: #f8fafc;
        color: #111827;
        font-family: 'Outfit', sans-serif;
        font-size: .92rem;
        outline: none;
        padding: 12px 13px;
        transition: .2s ease;
    }

    .field textarea {
        resize: vertical;
    }

    .field input:focus,
    .field select:focus,
    .field textarea:focus {
        border-color: #c9a84c;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(201,168,76,.12);
    }

    .field small {
        color: #dc2626;
        font-size: .78rem;
        font-weight: 700;
    }

    .image-preview {
        width: 100%;
        aspect-ratio: 16 / 11;
        overflow: hidden;
        border: 1px solid rgba(17,24,39,.08);
        border-radius: 14px;
        background: #f8fafc;
    }

    .image-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .image-placeholder {
        display: grid;
        place-items: center;
        align-content: center;
        gap: 8px;
        width: 100%;
        height: 100%;
        color: #94a3b8;
        font-weight: 800;
    }

    .image-placeholder i {
        font-size: 2rem;
        color: #c9a84c;
    }

    .switch-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 15px;
        border: 1px solid rgba(17,24,39,.08);
        border-radius: 14px;
        background: #f8fafc;
        cursor: pointer;
    }

    .switch-row strong,
    .switch-row small {
        display: block;
    }

    .switch-row strong {
        color: #111827;
        font-size: .9rem;
    }

    .switch-row small {
        margin-top: 3px;
        color: #7b8798;
        font-size: .78rem;
    }

    .switch-row input {
        width: 22px;
        height: 22px;
        accent-color: #c9a84c;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 18px;
        border: 1px solid rgba(17,24,39,.08);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 10px 30px rgba(15,23,42,.05);
    }

    .btn-cancel {
        border: 1px solid rgba(17,24,39,.12);
        background: #fff;
        color: #475569;
    }

    .btn-save {
        border: 1px solid rgba(201,168,76,.35);
        background: linear-gradient(135deg, #c9a84c, #f2d782);
        color: #101827;
    }

    @media (max-width: 980px) {
        .edit-hero {
            align-items: flex-start;
            flex-direction: column;
        }

        .form-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 620px) {
        .edit-hero,
        .form-card,
        .side-card,
        .form-actions {
            padding: 18px;
        }

        .fields-grid {
            grid-template-columns: 1fr;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .btn-cancel,
        .btn-save {
            width: 100%;
        }
    }
</style>
@endsection
