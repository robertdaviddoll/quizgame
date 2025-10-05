<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Game;
use App\Models\GameUser;
use App\Models\User;

class ReadyButton extends Component
{
    public $game_id;
    public $user_id;
    public $game;
    public $ready;

    public function mount($game_id, $user_id)
    {
        $this->game_id = $game_id;
        $this->user_id = $user_id;
        $this->game = Game::find($game_id);
        $this->ready = FALSE;
    }

    public function toggleReady () {
        $this->ready = $this->ready ? FALSE : TRUE;

        $gameUser = GameUser::where([
            'user_id' => $this->user_id,
            'game_id' => $this->game_id,
        ])->first();
        $gameUser->update([
            'ready' => $this->ready ? 1 : 0, 
        ]);
        $gameUser->save(); 
    }

    public function render()
    {
        return view('livewire.ready-button');
    }
}
