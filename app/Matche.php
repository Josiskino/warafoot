<?php

namespace App;

use Carbon\Carbon;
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

    /** Kick-off as a date, from the "m/d/Y" and "g:i A" fields typed in the admin. */
    public function getKickoffAttribute()
    {
        try {
            return Carbon::createFromFormat('m/d/Y g:i A', trim($this->date_match).' '.trim($this->hour_match))->locale('fr');
        } catch (\Exception $e) {
            return null;
        }
    }
}
