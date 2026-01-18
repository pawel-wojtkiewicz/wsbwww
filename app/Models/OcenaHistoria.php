<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OcenaHistoria extends Model
{
    use HasFactory;

    protected $table = 'ocena_historia'; 

    protected $fillable = [
        'ocena_id',
        'poprzednia_wartosc',
        'poprzedni_opis',
        'zmienil_id', // ID nauczyciela
        'data_zmiany',
    ];

    public function ocena()
    {
        return $this->belongsTo(Ocena::class, 'ocena_id');
    }

    public function nauczyciel()
    {
        return $this->belongsTo(User::class, 'zmienil_id');
    }
}