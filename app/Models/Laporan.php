<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporans';

    protected $fillable = ['pelapor_id', 'bounty_id', 'alasan', 'status'];

    public function pelapor()
    {
        return $this->belongsTo(User::class, 'pelapor_id');
    }

    public function bounty()
    {
        return $this->belongsTo(Bounty::class);
    }
}
