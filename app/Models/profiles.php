<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class profiles extends Model
{
    protected $table = 'profiles';
    protected $primaryKey = 'username';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'username',
        'display_name',
        'gender',
        'birth_date',
        'bio',
        'profile_picture_path'
    ];

    // Kapcsolat az érdeklődési körökkel
    public function interests()
    {
        // belongsToMany(Céltábla, Kapcsolótábla, Ezen modell kulcsa a pivotban, Céltábla kulcsa a pivotban, Ezen modell PK, Céltábla PK)
        return $this->belongsToMany(
            interest::class,
            'profile_interests',
            'username',
            'interest_id',
            'username',
            'interests_id'

        );
    }
}
