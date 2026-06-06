@extends('layouts.admin')

@section('page-title', 'Avis et Commentaires')

@section('admin-content')
<div class="admin-section">
    <div class="section-header">
        <div class="section-title">
            <h2><i class="bi bi-star"></i> Avis & Commentaires</h2>
            <p class="section-subtitle">Modérez et gérez les avis des clients</p>
        </div>
        <div class="section-actions">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" class="form-control" placeholder="Rechercher...">
            </div>
        </div>
    </div>

    <div class="avis-list">
        @forelse($avis as $item)
            <div class="avis-card">
                <div class="avis-header">
                    <div class="avis-user">
                        <img src="https://ui-avatars.com/api/?name={{ $item->user->name }}&background=random" alt="Avatar" class="user-avatar">
                        <div class="user-info">
                            <strong>{{ $item->user->name }}</strong>
                            <small>{{ $item->user->email }}</small>
                        </div>
                    </div>
                    <div class="avis-meta">
                        <span class="hotel-name">{{ $item->hotel->nom }}</span>
                        <span class="avis-date">{{ $item->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>

                <div class="avis-rating">
                    <div class="stars">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $item->note)
                                <i class="bi bi-star-fill"></i>
                            @else
                                <i class="bi bi-star"></i>
                            @endif
                        @endfor
                    </div>
                    <span class="rating-text">{{ $item->note }}/5</span>
                </div>

                <div class="avis-content">
                    <p>{{ $item->commentaire }}</p>
                </div>

                <div class="avis-footer">
                    <form action="{{ route('admin.avis.delete', $item) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete" onclick="return confirm('Êtes-vous sûr?')">
                            <i class="bi bi-trash"></i> Supprimer
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <i class="bi bi-star"></i>
                <p>Aucun avis trouvé</p>
            </div>
        @endforelse
    </div>

    {{ $avis->links() }}
</div>

<style>
    .admin-section {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 20px;
    }

    .section-title h2 {
        margin: 0;
        font-size: 24px;
        color: #333;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-title h2 i {
        color: #ffc107;
    }

    .section-subtitle {
        margin: 5px 0 0 0;
        color: #666;
        font-size: 14px;
    }

    .section-actions {
        display: flex;
        gap: 10px;
    }

    .search-box {
        position: relative;
        min-width: 250px;
    }

    .search-box i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
    }

    .search-box input {
        padding-left: 36px;
        border: 1px solid #ddd;
        border-radius: 6px;
        height: 38px;
    }

    .avis-list {
        display: flex;
        flex-direction: column;
        gap: 20px;
        margin-bottom: 20px;
    }

    .avis-card {
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 20px;
        background: #f8f9fa;
        transition: all 0.3s;
    }

    .avis-card:hover {
        border-color: #ddd;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .avis-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 15px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .avis-user {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .user-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        object-fit: cover;
    }

    .user-info {
        display: flex;
        flex-direction: column;
    }

    .user-info strong {
        color: #333;
        font-size: 14px;
    }

    .user-info small {
        color: #999;
        font-size: 12px;
    }

    .avis-meta {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 5px;
    }

    .hotel-name {
        color: #667eea;
        font-weight: 600;
        font-size: 14px;
    }

    .avis-date {
        color: #999;
        font-size: 12px;
    }

    .avis-rating {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
    }

    .stars {
        display: flex;
        gap: 3px;
    }

    .stars i {
        color: #ffc107;
        font-size: 16px;
    }

    .rating-text {
        color: #666;
        font-weight: 600;
        font-size: 14px;
    }

    .avis-content {
        margin-bottom: 15px;
        line-height: 1.6;
        color: #333;
    }

    .avis-content p {
        margin: 0;
    }

    .avis-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 15px;
        border-top: 1px solid #e9ecef;
    }

    .btn-delete {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        font-size: 13px;
        transition: all 0.2s;
    }

    .btn-delete:hover {
        background: #f5c6cb;
        border-color: #ed969e;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #999;
    }

    .empty-state i {
        font-size: 48px;
        color: #ddd;
        display: block;
        margin-bottom: 20px;
    }

    .empty-state p {
        margin: 0;
        font-size: 16px;
    }
</style>
@endsection
