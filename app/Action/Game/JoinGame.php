<?php

namespace App\Action\Game;

use App\Models\Game;
use App\Models\GameUser;

class JoinGame extends BaseGame
{

    public function join(): void
    {
        $game = Game::where('code', $this->game_code)->first();
        $game->update(['user_count' => $game->user_count+1]);
        $game->save();

        $gameUser = GameUser::firstOrNew([
            'game_id' => $game->id, 
            'user_id' => $this->user_id, 
        ])->forceFill([
            'game_id' => $game->id, 
            'user_id' => $this->user_id, 
            'ready' => 0, 
        ]);
        $gameUser->save();
    } 
}
