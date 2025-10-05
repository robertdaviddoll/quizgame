<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Question extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'question_category_id', 
        'question', 
    ];

    /**
     * Set up the HasMany relationship with the question answers model
     */
    public function answers()
    {
        return $this->hasMany(QuestionAnswer::class, 'question_id', 'id');
    }
}
