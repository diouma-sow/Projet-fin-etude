<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Chambre extends Model
{
    use HasFactory;

    protected $fillable = ['numero', 'type', 'prix', 'statut' ,'description'];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
