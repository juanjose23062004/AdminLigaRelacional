<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class President extends Model
{
    use HasFactory;
    public function team(){
        return $this->hasOne('App\Models\Team');
        // return $this->hasMany(Team::class,'id');
    }
}
