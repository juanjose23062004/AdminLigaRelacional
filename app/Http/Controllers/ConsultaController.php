<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Goal;
use App\Models\Player;
use App\Models\President;
use App\Models\Team_Game;
use App\Models\Team;


class ConsultaController extends Controller
{
    //
    public function team()
        {
            $team = Team::find(1);

            return $team;
        }


    public function consulta(){

        // $presidente =new President();
        $presidente =President::find(1);

        return $presidente->team;
        // $team =new Team();
        // $team = Team::find(1);
        // return $team->president;
    }
}
