<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $guarded = [];

    /** The 11-character YouTube id, whatever part of the link was pasted. */
    public function getYoutubeIdAttribute()
    {
        if (preg_match('~(?:v=|youtu\.be/|embed/|shorts/)([\w-]{11})~', $this->link, $found)
            || preg_match('~^([\w-]{11})(?:\?|&|$)~', trim($this->link), $found)) {
            return $found[1];
        }

        return null;
    }
}
