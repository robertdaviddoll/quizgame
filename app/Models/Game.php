<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Game extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id', 
        'code', 
        'status', 
        'user_count', 
    ];

    /**
     * Set up the many-to-many relationship with the game users model
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'game_users', 'game_id', 'user_id')
            ->withPivot('ready');
    }

    /**
     * Set up the HasMany relationship with the game questions model
     */
    public function questions()
    {
        return $this->belongsToMany(Question::class, 'game_questions', 'game_id', 'question_id');
    }

    /**
     * Set up the HasMany relationship with the game answers model
     */
    public function answers()
    {
        return $this->hasMany(GameAnswer::class, 'question_id', 'id');
    }
}
