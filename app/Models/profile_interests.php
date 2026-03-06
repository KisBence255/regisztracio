<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class profile_interests extends Model
{
    protected $table = "profile_interests";

    // Mivel ez egy kapcsolótábla, kapcsoljuk ki az automatikus ID-t és az időbélyegeket
    public $incrementing = false;
    public $timestamps = false;

    // (A protected $primaryKey = 'username'; sort inkább vedd ki, mert a pivot táblák máshogy működnek)
}
