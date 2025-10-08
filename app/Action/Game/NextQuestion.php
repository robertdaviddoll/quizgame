<?php

namespace App\Action\Game;

use App\Models\Game;
use App\Models\GameQuestion;
use App\Models\GameAnswer;
use App\Models\Question;

class NextQuestion extends BaseGame
{

    public function getNextQuestion()
    {
        $game = Game::where('code', $this->game_code)->first(); 
        $gameQuestions = GameQuestion::where('game_id', $game->id)
            ->orderBy('id')
            ->get();
        
        foreach ($gameQuestions as $gameQuestion) {
            $gameAnswer = GameAnswer::where('game_id', $game->id)
                ->where('user_id', $this->user_id)
                ->where('question_id', $gameQuestion->question_id)
                ->first();
                
            if (is_null($gameAnswer)) {
                return Question::find($gameQuestion->question_id);
            }

        }

        return NULL;
    } 
}
