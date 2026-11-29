<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'no_wa', 'role', 'status_akun' ,'approved_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'approved_at' => 'datetime',
        ];
    }

    public function bountyDibuat()
    {
        return $this->hasMany(Bounty::class, 'pembuat_id');
    }

    public function bountyDikerjakan()
    {
        return $this->hasMany(Bounty::class, 'pengerja_id');
    }

    public function ulasanDiterima()
    {
        return $this->hasMany(Ulasan::class, 'untuk_id');
    }
    
    public function tawaran()
    {
        return $this->hasMany(Tawaran::class, 'penawar_id');
    }
}
