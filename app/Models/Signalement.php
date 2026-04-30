<?php

namespace App\Models;

use App\Enums\StatutSignalement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Signalement extends Model
{
    use HasFactory;

    protected $fillable = [
        'description',
        'photo',
        'location',
        'statut',
        'categorie',
        'priorite',
        'personne_id',
        'company_id',
    ];

    protected $casts = [
        'statut' => StatutSignalement::class,
    ];

    public function personne()
    {
        return $this->belongsTo(Personne::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
