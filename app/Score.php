<?php

namespace App;

use App\Matche;
use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    protected $guarded = [];

    public function match()
    {
        return $this->belongsTo(Matche::class);
    }
}
