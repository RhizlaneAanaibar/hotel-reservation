<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'chambre_id', 'date_debut', 'date_fin',
        'nombre_personnes', 'prix_total', 'statut', 'remarques',
    ];

    protected $casts = [
        'date_debut'   => 'date',
        'date_fin'     => 'date',
        'prix_total'   => 'decimal:2',
        'nombre_personnes' => 'integer',
    ];

    // ── Relations ────────────────────────────────────────
    public function user()    { return $this->belongsTo(User::class); }
    public function chambre() { return $this->belongsTo(Chambre::class); }
    public function paiement(){ return $this->hasOne(Paiement::class); }

    // ── Accesseurs ───────────────────────────────────────
    public function getNombreNuitsAttribute(): int
    {
        return $this->date_debut->diffInDays($this->date_fin);
    }

    // ── Scopes ───────────────────────────────────────────
    public function scopeEnAttente(Builder $q) { return $q->where('statut', 'en_attente'); }
    public function scopeConfirmee(Builder $q) { return $q->where('statut', 'confirmee'); }
    public function scopeStatut(Builder $q, Builder $s){ return $q->where('statut', $s); }
}