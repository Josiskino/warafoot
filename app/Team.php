<?php

namespace App;

use App\Player;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $guarded = [];

    public function players()
    {
        return $this->hasMany(Player::class);
    }

    /** "U- 15", "SENIOR" and "FEMININE" as they should read on the site. */
    public function getLabelAttribute()
    {
        $name = preg_replace('/\s*-\s*/', '-', trim($this->name));

        if (preg_match('/^U-?\d+$/i', $name)) {
            return mb_strtoupper($name);
        }

        $name = mb_convert_case($name, MB_CASE_TITLE);

        return ['Feminine' => 'Féminine', 'Senior' => 'Senior'][$name] ?? $name;
    }
}
