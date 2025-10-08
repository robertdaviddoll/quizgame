<?php

namespace App\Action\Game;

use App\Models\Game;
use App\Models\GameQuestion;
use App\Models\Question;

class StartGame extends BaseGame
{
    private $first_question = NULL;

    public function getFirstQuestion()
    {
        return $this->first_question; 
    } 

    public function start(): void 
    {
        $game = Game::where('code', $this->game_code)->first(); 
        $game_question = GameQuestion::where('game_id', $game->id)->first();
        $question = Question::where('id', $game_question->question_id)->first();

        $this->first_question = $question;
    }
}
