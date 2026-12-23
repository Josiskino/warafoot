<?php

namespace App;

use App\User;
use Illuminate\Database\Eloquent\Model;

class Actcomment extends Model
{
    protected $guarded = [];

    public function actcommentable()
    {
        return $this->morphTo();
    }

    public function actcomments()
    {
        return $this->morphMany(Actcomment::class, 'actcommentable')->latest();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
