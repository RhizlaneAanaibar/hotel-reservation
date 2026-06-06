<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Avis extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'hotel_id', 'note', 'commentaire'];

    protected $casts = ['note' => 'integer'];

    // ── Relations ────────────────────────────────────────
    public function user()  { return $this->belongsTo(User::class); }
    public function hotel() { return $this->belongsTo(Hotel::class); }

    // ── Scopes ───────────────────────────────────────────
    public function scopePositif($q) { return $q->where('note', '>=', 4); }
}