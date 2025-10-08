<?php

namespace App\Action\Game;

use App\Models\Game;
use App\Models\GameQuestion;
use App\Models\GameAnswer;

class ScoreGame extends BaseGame
{

    public function getCorrectAnswers() {
        $game = Game::where('code', $this->game_code)->first(); 
        $count = GameAnswer::where('game_id', $game->id)
            ->where('correct', '1')
            ->count();

        return $count;

    }
    public function getTotalAnswers() {
        $game = Game::where('code', $this->game_code)->first(); 
        $count = GameQuestion::where('game_id', $game->id)
            ->count();

        return $count;
    }
}
