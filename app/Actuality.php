<?php

namespace App;

use App\User;
use App\Actcomment;
use Illuminate\Support\Str;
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


    /** Opening words of the article, without its formatting. */
    public function teaser($length)
    {
        $text = html_entity_decode(strip_tags(preg_replace('~<(/?)(p|br|div|li|h\d)\b~i', ' <$1$2', $this->content)), ENT_QUOTES, 'UTF-8');

        return Str::limit(trim(preg_replace('/[\s\x{00A0}]+/u', ' ', $text)), $length);
    }
}
