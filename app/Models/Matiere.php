<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'coefficient', 'description'];

    public function professeurs()
    {
        return $this->belongsToMany(Professeur::class, 'matiere_professeur')
            ->withTimestamps();
    }

    public function classes()
    {
        return $this->belongsToMany(Classe::class, 'classe_matiere')
            ->withPivot('professeur_id')
            ->withTimestamps();
    }

    public function notes()
    {
        return $this->hasMany(Note::class);
    }

    public function absences()
    {
        return $this->hasMany(Absence::class);
    }

    public function cours()
    {
        return $this->hasMany(Cours::class);
    }
}
