<?php

namespace App\Action\Game;

use Illuminate\Support\Str;

use App\Models\Game;
use App\Models\GameQuestion;
use App\Models\Question;

class CreateGame extends BaseGame
{

    public function generateNewGameCode() 
    {
        $parameters = [
            'string_length' => 5, 
        ];

        $this->game_code = Str::random($parameters['string_length']);
        $this->game_code = Str::upper($this->game_code);

        return $this;
    }

    public function create() 
    {
        $game = Game::create([
            'user_id' => $this->user_id,
            'code' => $this->game_code,
            'status' => 'Created',
            'user_count' => 1,
        ]);

        $questions = Question::inRandomOrder()->limit(2)->get(); 
        foreach ($questions as $question) {
            GameQuestion::create([
                'game_id' => $game->id, 
                'user_id' => $this->user_id, 
                'question_id' => $question->id, 
            ]); 
        }
    }
}
