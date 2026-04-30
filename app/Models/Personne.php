<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personne extends Model
{
    use HasFactory;
    protected $fillable = ['nom', 'email', 'telephone'];

    public function signalements()
    {
        return $this->hasMany(Signalement::class);
    }
}
