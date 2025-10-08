<?php

namespace App\Action\Game;

use Illuminate\Support\Str;

use App\Models\Game;

class BaseGame
{
    protected $user_id = NULL;
    protected $game_code = NULL;

    public function getUserId(): int 
    {
        return (int) $this->user_id;
    }

    public function setUserId($user_id) 
    {
        $this->user_id = $user_id;

        return $this;
    }

    public function getGameCode(): string 
    {
        return $this->game_code;
    }

    public function setGameCode($game_code) 
    {
        $this->game_code = Str::upper($game_code);

        return $this;
    }

    public function getGame()
    {
        return Game::where('code', $this->game_code)->firstOrFail(); 
    } 
}
