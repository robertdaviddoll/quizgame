<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Game;
use App\Models\GameUser;

class PlayerList extends Component
{
    public $id;
    public $game;

    public function mount($id)
    {
        $this->id = $id;
        $this->game = Game::find($id);
    }

    public function render()
    {
        return view('livewire.player-list', [
            'id' => $this->id, 
            'game' => $this->game, 
            'game_users' => Game::find($this->id)->users, 
        ]);
    }
}
