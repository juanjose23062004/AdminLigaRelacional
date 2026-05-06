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

        // ==================================

        // CONSULTA CON PRECIDENTE
        // $presidente =new President();
        // $presidente =President::find(1);
        // return $presidente->team;

        // ==================================
        
        // CONSULTA CON TEAM
        // $team =new Team();
        // $team = Team::find(1);
        // return $team->president;
        // return $team->games;
        // return $team->players;

        // ==================================
        
        // CONSULTA CON GAME
        // $game = new Game();
        // $game = Game::find(1);
        // return $game->teams;
        // return $game->goals;
        
        // ==================================
        
        // CONSULTA CON PLAYER
        // $player = new Player();
        // $player = Player::find(1);
        // return $player->goals;
        // return $player->team;

        // ==================================
        
        // CONSULTAS CON GOOLS
        // $gool = new Goal();
        // $gool = Goal::find(5);
        // return $gool->game;
        // return $gool->player;

        // ==================================

    }
}
