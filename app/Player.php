<?php

namespace App;

use App\Team;
use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $guarded = [];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    /** Positions are typed by hand ("gardien", "Mileu", "Defense"), shown here with one spelling. */
    public function getRoleAttribute()
    {
        $typed = mb_strtolower(trim($this->position));
        $starts = ['gard' => 'Gardien', 'def' => 'Défenseur', 'déf' => 'Défenseur', 'mil' => 'Milieu', 'ail' => 'Ailier', 'att' => 'Attaquant'];

        foreach ($starts as $start => $role) {
            if (mb_strpos($typed, $start) === 0) {
                $detail = mb_strpos($typed, ' ') === false ? '' : mb_substr($typed, mb_strpos($typed, ' '));

                return $role.str_replace('defensif', 'défensif', $detail);
            }
        }

        return $this->position;
    }

    /** Year of birth only: most players are minors, the full date stays in the admin. */
    public function getBornAttribute()
    {
        preg_match_all('/\d{4}/', (string) $this->birth_date, $years);

        return implode(' – ', $years[0]);
    }
}
