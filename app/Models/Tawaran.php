<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Observers\TawaranObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;

#[ObservedBy([TawaranObserver::class])]
class Tawaran extends Model
{
    protected $fillable = ['bounty_id', 'penawar_id', 'harga', 'lama_hari', 'catatan', 'status'];

    public function bounty()
    {
        return $this->belongsTo(Bounty::class);
    }

    public function penawar()
    {
        return $this->belongsTo(User::class, 'penawar_id');
    }
}
