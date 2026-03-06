<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
// FONTOS: Authenticatable-t kell használni a sima Model helyett!
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class felhasznalok extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';


    protected $primaryKey = 'username';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'username',
        'email',
        'password_hash',
        'role',
        'status',
    ];

    public function getAuthPassword()
    {
        return $this->password_hash;
    }


    public function profile()
    {
        return $this->hasOne(profiles::class, 'username', 'username');
    }
}
