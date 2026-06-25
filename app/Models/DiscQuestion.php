<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscQuestion extends Model
{
    protected $fillable = ['question_a', 'question_b', 'score_a', 'score_b', 'order'];
}
