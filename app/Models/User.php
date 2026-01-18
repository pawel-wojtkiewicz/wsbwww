<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Klasa;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    
    protected $fillable = [
        'login',
        'password',
        'role',
        'imie',
        'nazwisko',
    ];

   
    protected $hidden = [
        'password',
        'remember_token',
    ];

   
    protected $casts = [
        'password' => 'hashed',
    ];

    public function wychowawstwo()
    {
        return $this->hasOne(Klasa::class, 'wychowawca_id');
    }

    public function klasaUcznia()
    {
        return $this->belongsToMany(Klasa::class, 'uczniowie_klasy', 'uczen_id', 'klasa_id');
    }

    public function ocenyOtrzymane()
    {
        return $this->hasMany(Ocena::class, 'uczen_id');
    }

    public function ocenyWystawione()
    {
        return $this->hasMany(Ocena::class, 'nauczyciel_id');
    }
    public function dzieci()
    {
        return $this->belongsToMany(User::class, 'rodzic_uczen', 'rodzic_id', 'uczen_id');
    }
    
    public function rodzice()
    {
        return $this->belongsToMany(User::class, 'rodzic_uczen', 'uczen_id', 'rodzic_id');
    }
    
    public function klasa()
    {
        return $this->belongsTo(Klasa::class, 'klasa_id');
    }
    
}
