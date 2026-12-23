<?php

namespace App;

use App\Matche;
use Illuminate\Database\Eloquent\Model;

class Competition extends Model
{
    protected $guarded = [];

    public function matches()
    {
        return $this->hasMany(Matche::class);
    }
}
