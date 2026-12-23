<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Crew extends Model
{
    protected $guarded = [];

    public function tourneys()
    {
        return $this->belongsToMany(Tourney::class);
    }
}
