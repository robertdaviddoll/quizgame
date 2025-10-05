<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Game;
use App\Models\GameUser;

class StartButton extends Component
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
        $this->ready = $this->isReady();
    }

    public function render()
    {
        $this->ready = $this->isReady();

        return view('livewire.start-button', [
            'game_id' => $this->game_id,
            'user_id' => $this->user_id,
            'ready' => $this->ready,
        ]);
    }

    private function isReady () {
        foreach ($this->game->users as $user) {
            if (!$user->pivot->ready) {
                return 0;
            }
        }
        return 1;
    }
}
