<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;
    public function teams(){
        // Solo funciona en orden Alfavetico
        // return $this->belongsToMany('App\Models\Team');

        // Realizandolo como en el MER
        return $this->belongsToMany(Team::class,'team_game');
    }
    public function goals()
    {
        return $this->hasMany('App\Models\Goal');
    }
}
