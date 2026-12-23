<?php

namespace App\Http\Controllers\Admin;

use App\Score;
use App\Matche;
use App\Tourney;
use App\Competition;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;

class MatchController extends Controller
{
    public function __construct()
    {
        $this->middleware('check.admin');
    }
    
    public function index()
    {
        $matches = Matche::where([
            ['status', 'program'],
        ])->orderBy('matchday_timestamp')
        ->get();
        $next_match = Matche::where([
            ['status', 'next'],
        ])->first();
        $matchInProgress = Matche::where('status', 'inProgress')->first();
        $matchFinished = Matche::where('status', 'Finished')->orderByDesc('id')->limit(1)->first();
        $page = 'match';
        return view('admin.matchs.index', compact('matches', 'next_match', 'matchInProgress', 'matchFinished', 'page'));
    }

    public function create_match()
    {
        $competitions = Competition::all();
        $page = 'match';
        return view('admin.matchs.matchprogram', compact('competitions', 'page'));
    }

    public function store_match(Request $request)
    {
        $request->validate([
            'teamone' => 'required|string',
            'teamone_image' => 'required|file|image',
            'teamtwo' => 'required|string',
            'teamtwo_image' => 'required|file|image',
            'date_match' => 'required',
            'heure_match' => 'required',
            'location' => 'required',
            'price' => 'sometimes',
            'competition' => 'sometimes'
        ], [
            'teamone.required' => 'Veuillez renseigner la première équipe',
            'teamtwo.required' => 'Veuillez renseigner la deuxième équipe',
            'teamone_image.file' => 'Erreur! Veuillez sélectionner un fichier',
            'teamone_image.required' => 'Erreur! Veuillez choisir le logo de la première équipe',
            'teamone_image.image' => 'Erreur! Veuillez choisir une image',
            'teamtwo_image.required' => 'Erreur! Veuillez choisir le logo de la deuxième équipe',
            'teamtwo_image.file' => 'Erreur! Veuillez sélectionner un fichier',
            'teamtwo_image.image' => 'Erreur! Veuillez choisir une image',
            'date_match.required' => 'Erreur! Veuillez renseigner la date du match',
            'heure_match.required' => 'Erreur! Veuillez renseigner l\'heure du match',
            'location.required' => 'Erreur! Veuillez renseigner le lieu du match'
        ]);

        $match_created = Matche::create([
            'teamone' => $request->get('teamone'),
            'teamtwo' => $request->get('teamtwo'),
            'teamone_image' => request('teamone_image')->store('matchs/logos', 'public'),
            'teamtwo_image' => request('teamtwo_image')->store('matchs/logos', 'public'),
            'date_match' => $request->get('date_match'),
            'hour_match' => $request->get('heure_match'),
            'location' => $request->get('location'),
            'price' => $request->get('price'),
            'competition_id' => $request->get('competition'),
            'create_timestamp' => 0,
            'matchday_timestamp' => 0
        ]);

        $this->store_timestamps($request->get('heure_match'), $request->get('date_match'), $match_created);

        return redirect()->route('admin.matchs')->with('success', 'Le match a été programmé et ajouté avec succès');
    }

    public function defineNextMatch(Matche $matche)
    {
        $searchForAnyNextMatch = Matche::where([
            ['status', 'next'],
            ['matchday_timestamp', '>=', time()]
        ])->first();

        if ($searchForAnyNextMatch == null) {
            if ($matche->id != null && $matche->status == 'program') {
                $matche->update([
                    'status' => 'next'
                ]);
            } else {
                return back()->with('error', 'Ce match ne peut pas être défini comme le prochain match');
            }
        } else {
            return back()->with('error', 'Erreur! Un match est déjà défini comme étant le prochain match');
        }

        return back()->with('success', 'Le match a bien été défini comme le prochain match');
    }

    public function defineMatchInProgress(Matche $matche)
    {
        if ($matche->id != null) {
            if ($matche->status == 'next' || $matche->status == 'program') {
                $matche->update([
                    'status' => 'inProgress'
                ]);

                Score::create([
                    'matche_id' => $matche->id,
                    'teamone' => '0',
                    'teamtwo' => '0'
                ]);

                return back()->with('success', 'Le match a bien été défini comme match en cours');
            } else {
                return back()->with('error', 'Une erreur s\'est produite. Vous devez d\'abord définir le match comme étant le prochain match');
            }
        }
    }

    public function defineMatchFinished(Matche $matche)
    {
        if ($matche->id != null) {
            if ($matche->status == 'inProgress') {
                $matche->update([
                    'status' => 'Finished'
                ]);

                return back()->with('success', 'Le match a bien été défini comme terminé');
            } else {
                return back()->with('error', 'Une erreur s\'est produite. Vous devez d\'abord définir le match comme étant match en cours');
            }
        }
    }

    public function editMatch(Matche $matche)
    {
        $competitions = Competition::all();
        $page = 'match';
        return view('admin.matchs.editMatch', compact('matche', 'competitions', 'page'));
    }

    public function updateMatch(Request $request, Matche $matche)
    {
        $request->validate([
            'teamone' => 'required',
            'teamtwo' => 'required',
            'teamone_image' => 'sometimes|file|image',
            'teamtwo_image' => 'sometimes|file|image',
            'date_match' => 'required',
            'heure_match' => 'required',
            'location' => 'required',
            'price' => 'sometimes',
            'competition' => 'sometimes'
        ], [
            'teamone.required' => 'Veuillez renseigner la première équipe',
            'teamtwo.required' => 'Veuillez renseigner la deuxième équipe',
            'teamone_image.file' => 'Erreur! Veuillez sélectionner un fichier',
            'teamone_image.image' => 'Erreur! Veuillez choisir une image',
            'teamtwo_image.file' => 'Erreur! Veuillez sélectionner un fichier',
            'teamtwo_image.image' => 'Erreur! Veuillez choisir une image',
            'date_match.required' => 'Erreur! Veuillez renseigner la date du match',
            'heure_match.required' => 'Erreur! Veuillez renseigner l\'heure du match',
            'location.required' => 'Erreur! Veuillez renseigner le lieu du match'
        ]);

        $matche->update([
            'teamone' => $request->get('teamone'),
            'teamtwo' => $request->get('teamtwo'),
            'date_match' => $request->get('date_match'),
            'hour_match' => $request->get('heure_match'),
            'location' => $request->get('location'),
            'price' => $request->get('price'),
            'competition_id' => $request->get('competition')
        ]);

        if (request('teamone_image')) {
            $old_teamoneImage = $matche->teamone_image;
            $matche->update([
                'teamone_image' => request('teamone_image')->store('matchs/logos', 'public'),
            ]);
            File::delete('storage/app/public/' . $old_teamoneImage);
        }

        if (request('teamtwo_image')) {
            $old_teamtwoImage = $matche->teamtwo_image;
            $matche->update([
                'teamtwo_image' => request('teamtwo_image')->store('matchs/logos', 'public'),
            ]);
            File::delete('storage/app/public/' . $old_teamtwoImage);
        }

        $this->store_timestamps($request->get('heure_match'), $request->get('date_match'), $matche);

        return redirect()->route('admin.matchs')->with('success', 'La modification du match a été effectuée avec succès');
    }

    public function updateScore(Request $request, Score $score)
    {
        $request->validate([
            'but_teamone' => 'required',
            'but_teamtwo' => 'required'
        ], [
            'but_teamone.required' => 'Erreur! Veuillez renseigner le but de la première équipe',
            'but_teamtwo.required' => 'Erreur! Veuillez renseigner le but de la deuxième équipe'
        ]);

        if (intval($request->get('but_teamone')) < intval($score->teamone) || intval($request->get('but_teamtwo')) < intval($score->teamtwo)) {
            return back()->with('error', 'Vous ne pouvez pas décrémenter le score du match');
        } else {
            $score->update([
                'teamone' => $request->get('but_teamone'),
                'teamtwo' => $request->get('but_teamtwo')
            ]);
    
            return back()->with('success', 'Le score du match en cours a été mis à jour avec succès');
        }
    }

    public function competition_index()
    {
        $competitions = Competition::all();
        $page = 'match';
        return view('admin.matchs.competition', compact('competitions', 'page'));
    }

    public function store_competition(Request $request)
    {
        $request->validate([
            'competition_name' => 'required'
        ], [
            'competition_name.required' => 'Erreur! Veuillez renseigner le nom de la compétition'
        ]);

        Competition::create([
            'name' => $request->get('competition_name')
        ]);

        return back()->with('success', 'La compétition a été enregistrée avec succès');
    }

    public function update_competition(Request $request, Competition $competition)
    {
        $request->validate([
            'name' => 'required'
        ], [
            'name.required' => 'Erreur! Veuillez saisir le nom de votre compétition avant validation'
        ]);

        $competition->update([
            'name' => $request->get('name')
        ]);

        return back()->with('success', 'La modification a été effectuée avec succès');
    }

    public function destroy_competition(Competition $competition)
    {
        $matches = Matche::where('competition_id', $competition->id)->get();
        foreach ($matches as $matche)
        {
            $image1 = $matche->teamone_image;
            $image2 = $matche->teamtwo_image;

            if ($matche->status == 'inProgress' || $matche->status == 'Finished') {
                $matche->score()->delete();
            }

            $matche->delete();

            if ($image1 != '') {
                File::delete('storage/app/public/' . $image1);
            }
            
            if ($image2 != '') {
                File::delete('storage/app/public/' . $image2);
            }
        }

        $competition->delete();

        return back()->with('success', 'La suppression de la compétition a été effectuée avec succès');
    }

    private function store_timestamps($heure_match, $date_match, $object)
    {
        $heure_s = '';

        if (Str::substr($heure_match, -1, 2) == 'AM') {
            if (Str::length($heure_match) == 7) {
                $heure_s = Str::substr($heure_match, 0, 4);
            } else {
                $heure_s = Str::substr($heure_match, 0, 5);
            }
        } else {
            if (Str::length($heure_match) == 7) {
                $heure_s = Str::substr($heure_match, 0, 1);
                $heure_s = intval($heure_s) + 12;
                $heure_s = strval($heure_s) . Str::substr($heure_match, 1, 3);
            } else {
                $heure_s = Str::substr($heure_match, 0, 2);
                $heure_s = intval($heure_s) + 12;
                $heure_s = strval($heure_s) . Str::substr($heure_match, 2, 3);
            }
        }

        $requestDateFormatted = str_replace('/', '-', $date_match);

        $jour = Str::substr($requestDateFormatted, 3, 2);
        $mois = Str::substr($requestDateFormatted, 0, 2);
        $annee = Str::substr($requestDateFormatted, 6);

        $createDateFromRequestDateFormatted = date_create(implode("-", [$jour, $mois, $annee]));

        $newFormat = $createDateFromRequestDateFormatted->format('Y-m-d');

        $createMatchDayTimestamp = strtotime($newFormat . ' ' . $heure_s . ':00');

        $createTimestamp = time();

        $object->update([
            'create_timestamp' => $createTimestamp,
            'matchday_timestamp' => $createMatchDayTimestamp
        ]);
    }

    public function destroy_match(Matche $matche)
    {
        $teamone_image = $matche->teamone_image;
        $teamtwo_image = $matche->teamtwo_image;

        $matche->delete();

        if ($teamone_image != '') {
            File::delete('storage/app/public/' . $teamone_image);
        }

        if ($teamtwo_image != '') {
            File::delete('storage/app/public/' . $teamtwo_image);
        }

        return back()->with('success', 'La suppression du match a été effectuée avec succès');
    }

    public function index_classement()
    {
        $page = 'classement';
        $tourneys = Tourney::all();
        return view('admin.matchs.classement', compact('page', 'tourneys'));
    }
}
