<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transporteur extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'destination', 'prix', 'telephone'];

    public function commandes()
    {
        return $this->hasMany(Commande::class);
    }
}
