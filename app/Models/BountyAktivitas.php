<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BountyAktivitas extends Model
{
    protected $table = 'bounty_aktivitas';

    protected $fillable = ['bounty_id', 'user_id', 'jenis', 'keterangan'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}