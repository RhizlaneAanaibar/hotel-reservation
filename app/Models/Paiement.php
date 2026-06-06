<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Paiement extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id', 'montant', 'methode',
        'statut', 'date_paiement', 'reference',
    ];

    protected $casts = [
        'montant'       => 'decimal:2',
        'date_paiement' => 'datetime',
    ];

    // ── Relations ────────────────────────────────────────
    public function reservation() { return $this->belongsTo(Reservation::class); }

    // ── Boot : génération auto de référence ──────────────
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($paiement) {
            $paiement->reference     = 'PAY-' . strtoupper(uniqid());
            $paiement->date_paiement = now();
        });
    }

    // ── Scopes ───────────────────────────────────────────
    public function scopeReussi($q) { return $q->where('statut', 'reussi'); }
}