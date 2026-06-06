<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Chambre extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_id', 'numero', 'type', 'prix',
        'capacite', 'description', 'image', 'disponible',
    ];

    protected $casts = [
        'disponible' => 'boolean',
        'prix'       => 'decimal:2',
        'capacite'   => 'integer',
    ];

    // ── Relations ────────────────────────────────────────
    public function hotel()        { return $this->belongsTo(Hotel::class); }
    public function reservations() { return $this->hasMany(Reservation::class); }

    // ── Méthodes ─────────────────────────────────────────
    /** Vérifie si la chambre est libre entre 2 dates */
    public function estDisponible($debut, $fin): bool
    {
        return !$this->reservations()
            ->whereIn('statut', ['en_attente', 'confirmee'])
            ->where(function ($q) use ($debut, $fin) {
                $q->whereBetween('date_debut', [$debut, $fin])
                  ->orWhereBetween('date_fin',   [$debut, $fin])
                  ->orWhere(function ($q) use ($debut, $fin) {
                      $q->where('date_debut', '<=', $debut)
                        ->where('date_fin',   '>=', $fin);
                  });
            })->exists();
    }

    // ── Scopes ───────────────────────────────────────────
    public function scopeDisponible($q) { return $q->where('disponible', true); }
    public function scopeType($q, $t)   { return $q->where('type', $t); }
}