<?php

namespace App;

use App\User;
use App\Actcomment;
use Illuminate\Database\Eloquent\Model;

class Actuality extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function actcomments()
    {
        return $this->morphMany(Actcomment::class, 'actcommentable')->latest();
    }

}
