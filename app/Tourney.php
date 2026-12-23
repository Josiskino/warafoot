<?php

namespace App;

use App\Crew;
use Illuminate\Database\Eloquent\Model;

class Tourney extends Model
{
    protected $guarded = [];

    public function crews()
    {
        return $this->belongsToMany(Crew::class);
    }
}
