<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, TwoFactorAuthenticatable, HasApiTokens;

    protected $table = 'users';

    /**
     * Mass Assignable
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'instansi',
        'shift_id',
        'status',
        'mode_kerja',
        'is_active'
    ];

    /**
     * Hidden Attributes
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    /**
     * Cast Attributes
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean'
        ];
    }

    /**
     * User Initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    // ===============================
    // RELATION SHIFT
    // ===============================
    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    // ===============================
    // RELATION SEMUA KEHADIRAN
    // ===============================
    public function kehadiran()
    {
        return $this->hasMany(Kehadiran::class, 'user_id');
    }

    // ===============================
    // ✅ KEHADIRAN HARI INI (INI YANG ERROR TADI)
    // ===============================
    public function kehadiranHariIni()
    {
        return $this->hasOne(Kehadiran::class, 'user_id')
            ->whereDate('tanggal', now()->toDateString());
    }

    // ===============================
    // RELATION PERIZINAN
    // ===============================
    public function perizinan()
    {
        return $this->hasMany(Perizinan::class, 'user_id');
    }
}