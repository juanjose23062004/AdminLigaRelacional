<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;
    public function president(){
        return $this->belongsTo('App\Models\President');
    }
    public function games(){
        // return $this->belongsToMany('App\Models\Game');
        return $this->belongsToMany(Game::class,'team_game');
    }
    public function players(){
        return $this->hasMany('App\Models\Player');
    }
}
