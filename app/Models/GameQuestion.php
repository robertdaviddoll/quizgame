<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GameQuestion extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
            'game_id', 
            'user_id', 
            'question_id', 
    ];

    /**
     * Set up the HasMany relationship with the game answers model
     */
    public function answers()
    {
        return $this->hasMany(GameAnswer::class, 'question_id', 'id');
    }

}
