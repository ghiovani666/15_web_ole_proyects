<?php

namespace App\Models;
// https://techsolutionstuff.com/post/laravel-10-socialite-login-with-google-account
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject,MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    //======= jorge
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
    //=====================
   
    protected $fillable = [
        'name',
        'email',
        'password',
        
        'avatar',
        'Activo',
        'google_id',
        'is_email_verified',
        
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

     protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
    //============== DESAHABILITADO PORQUE NO SE LOGEA EL SISTEMA FROND ============
    // protected $appends = [
    //     'profile_photo_url',
    // ];
    
}
