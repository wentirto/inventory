<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PoDetail extends Model
{
    protected $guarded = [];

    public function pocust()
    {
        return $this->belongsTo(PoCust::class, 'id');
    }
}
