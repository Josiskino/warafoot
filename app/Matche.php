<?php

namespace App;

use App\Score;
use App\Competition;
use Illuminate\Database\Eloquent\Model;

class Matche extends Model
{
    protected $guarded = [];

    public function competition()
    {
        return $this->belongsTo(Competition::class);
    }

    public function score()
    {
        return $this->hasOne(Score::class);
    }
}
