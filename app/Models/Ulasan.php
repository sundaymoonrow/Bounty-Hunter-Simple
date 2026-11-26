<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    protected $table = 'ulasans';

    protected $fillable = ['bounty_id', 'dari_id', 'untuk_id', 'bintang', 'komentar'];

    public function bounty()
    {
        return $this->belongsTo(Bounty::class);
    }

    public function dari()
    {
        return $this->belongsTo(User::class, 'dari_id');
    }

    public function untuk()
    {
        return $this->belongsTo(User::class, 'untuk_id');
    }
}
