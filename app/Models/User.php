<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail 
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'email_verified_at'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    // ── Relations ──────────────────────────────────────
    public function reservations() { return $this->hasMany(Reservation::class); }
    public function avis()         { return $this->hasMany(Avis::class); }

    // ── Helpers ────────────────────────────────────────
    public function isAdmin()  { return $this->role === 'admin'; }
    public function isClient() { return $this->role === 'client'; }
}
