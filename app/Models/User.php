<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'ID_User';

    protected $fillable = [
        'Nama',
        'Email',
        'Password',
        'No_HP',
        'Alamat',
        'Role',
        'Tipe_Membership',
        'Poin_Loyalitas',
    ];

    protected $hidden = [
        'Password',
        'remember_token',
    ];

    public function getAuthPassword()
    {
        return $this->Password;
    }
}