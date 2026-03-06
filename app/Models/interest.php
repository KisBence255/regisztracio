<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class interest extends Model
{
    protected $table = "interests";
    protected $primaryKey = 'interests_id';

    // Ha nincsenek created_at/updated_at oszlopok ebben a táblában:
    public $timestamps = false;
}
