<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Datalapangan extends Model
{
    protected $table = 'datalapangans';

    protected $fillable = [
        'nama_lapangan',
        'harga_lapangan',
    ];
}
