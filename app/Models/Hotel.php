<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hotel extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom', 'adresse', 'ville', 'pays',
        'description', 'etoiles', 'telephone',
        'email', 'image', 'actif',
    ];

    protected $casts = [
        'actif'   => 'boolean',
        'etoiles' => 'integer',
    ];

    // ── Relations ────────────────────────────────────────
    public function chambres() { return $this->hasMany(Chambre::class); }
    public function avis()     { return $this->hasMany(Avis::class); }

    // ── Accesseurs ───────────────────────────────────────
    public function getNoteMoyenneAttribute()
    {
        return round($this->avis()->avg('note'), 1) ?? 0;
    }

    public function getChambresDisponiblesAttribute()
    {
        return $this->chambres()->where('disponible', true)->count();
    }

    // ── Scopes ───────────────────────────────────────────
    public function scopeActif($q)        { return $q->where('actif', true); }
    public function scopeVille($q, $v)    { return $q->where('ville', 'like', "%$v%"); }
    public function scopeEtoiles($q, $e)  { return $q->where('etoiles', $e); }
}