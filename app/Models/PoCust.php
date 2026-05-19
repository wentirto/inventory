<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PoCust extends Model
{
    protected $guarded = [];

    public function details()
    {
        return $this->hasMany(PoDetail::class, 'po_id');
    }
}
