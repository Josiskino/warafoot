<?php

namespace App\Http\Controllers\Admin;

use App\Team;
use App\Text;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Player;
use Illuminate\Support\Facades\File;

class PlayerController extends Controller
{
    public function __construct()
    {
        $this->middleware('check.admin');
    }
    
    public function index()
    {
        $teams = Team::all();
        $players = Player::orderBy('poste')->get();
        $teamText = Text::where('type', 'team')->first();
        $page = 'team';
        return view('admin.team.index', compact('teams', 'players', 'teamText', 'page'));
    }

    public function updateTeamText(Request $request, Text $text)
    {
        $request->validate([
            'team_text' => 'required'
        ], [
            'team_text.required' => 'Erreur! Le champ ne peut pas être vide'
        ]);

        $text->update([
            'texte' => $request->get('team_text')
        ]);

        return back()->with('success', 'La mise à jour du texte a été effectuée avec succès');
    }

    public function create()
    {
        $teams = Team::all();
        $page = 'team';
        return view('admin.team.create', compact('teams', 'page'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'team' => 'required|exists:teams,id',
            'firstname' => 'required',
            'lastname' => 'required',
            'bib' => 'required',
            'position' => 'required',
            'image' => 'required|file|image',
            'birth_date' => 'required',
            'nationality' => 'required',
            'taille' => 'required',
            'poids' => 'required',
            'information' => 'required'
        ], [
            'team.required' => 'Erreur! Veuillez sélectionner l\'équipe du joueur',
            'team.exists' => 'Erreur! L\'équipe sélectionée n\'existe pas',
            'firstname.required' => 'Erreur! Veuillez renseigner le(s) prénom(s) du joueur',
            'lastname.required' => 'Erreur! Veuillez renseigner le nom du joueur',
            'bib.required' => 'Erreur! Veuillez renseigner le dossard du joueur',
            'position.required' => 'Erreur! Veuillez renseigner la position ou le poste du joueur',
            'image.required' => 'Erreur! Veuillez renseigner l\'image du joueur',
            'image.file' => 'Erreur! Veuillez sélectionner un fichier',
            'image.image' => 'Erreur! Veuillez choisir une image',
            'birth_date.required' => 'Erreur! Veuillez renseigner la date de naissance du joueur',
            'nationality.required' => 'Erreur! Veuillez renseigner la nationalité du joueur',
            'taille.required' => 'Erreur! Veuillez renseigner la taille du joueur',
            'poids.required' => 'Erreur! Veuillez renseigner le poids du joueur',
            'information.required' => 'Erreur! Veuillez renseigner des informations primaires concernant le joueur'
        ]);

        Player::create([
            'team_id' => $request->get('team'),
            'bib' => $request->get('bib'),
            'firstname' => $request->get('firstname'),
            'lastname' => $request->get('lastname'),
            'position' => $request->get('position'),
            'poste' => $this->getPoste($request->get('position')),
            'birth_date' => $request->get('birth_date'),
            'nationality' => $request->get('nationality'),
            'taille' => $request->get('taille'),
            'poids' => $request->get('poids'),
            'information' => $request->get('information'),
            'image' => request('image')->store('players/team'.$request->get('team'), 'public')
        ]);

        return redirect()->route('admin.players')->with('Le joueur a été ajouté à l\'équipe avec succès');
    }

    public function show(Player $player)
    {
        $teams = Team::all();
        $page = 'team';
        return view('admin.team.show', compact('player', 'teams', 'page'));
    }

    public function update(Request $request, Player $player)
    {
        $request->validate([
            'team' => 'required|exists:teams,id',
            'firstname' => 'required',
            'lastname' => 'required',
            'bib' => 'required',
            'position' => 'required',
            'image' => 'sometimes|file|image',
            'birth_date' => 'required',
            'nationality' => 'required',
            'taille' => 'required',
            'poids' => 'required',
            'information' => 'required'
        ], [
            'team.required' => 'Erreur! Veuillez sélectionner l\'équipe du joueur',
            'team.exists' => 'Erreur! L\'équipe sélectionée n\'existe pas',
            'firstname.required' => 'Erreur! Veuillez renseigner le(s) prénom(s) du joueur',
            'lastname.required' => 'Erreur! Veuillez renseigner le nom du joueur',
            'bib.required' => 'Erreur! Veuillez renseigner le dossard du joueur',
            'position.required' => 'Erreur! Veuillez renseigner la position ou le poste du joueur',
            'image.file' => 'Erreur! Veuillez sélectionner un fichier',
            'image.image' => 'Erreur! Veuillez choisir une image',
            'birth_date.required' => 'Erreur! Veuillez renseigner la date de naissance du joueur',
            'nationality.required' => 'Erreur! Veuillez renseigner la nationalité du joueur',
            'taille.required' => 'Erreur! Veuillez renseigner la taille du joueur',
            'poids.required' => 'Erreur! Veuillez renseigner le poids du joueur',
            'information.required' => 'Erreur! Veuillez renseigner des informations primaires concernant le joueur'
        ]);

        $player->update([
            'team_id' => $request->get('team'),
            'bib' => $request->get('bib'),
            'firstname' => $request->get('firstname'),
            'lastname' => $request->get('lastname'),
            'position' => $request->get('position'),
            'poste' => $this->getPoste($request->get('position')),
            'birth_date' => $request->get('birth_date'),
            'nationality' => $request->get('nationality'),
            'taille' => $request->get('taille'),
            'poids' => $request->get('poids'),
            'information' => $request->get('information'),
            'matchs_played' => $request->get('matchs_played'),
            'goals' => $request->get('goals'),
            'red_card' => $request->get('red_card'),
            'yellow_card' => $request->get('yellow_card')
        ]);


        if (request('image')) {
            $old_image = $player->image;
            $player->update([
                'image' => request('image')->store('players/team'.$request->get('team'), 'public')
            ]);
            File::delete('storage/app/public/' . $old_image);
        }

        return redirect()->route('admin.players')->with('success', 'Le joueur a été modifié avec succès');
    }

    public function destroy(Player $player)
    {
        File::delete('storage/app/public/'.$player->image);
        $player->delete();
        return back()->with('success', 'Le joueur a été supprimé avec succès');
    }

    public function addTeam(Request $request)
    {
        $request->validate([
            'team_name' => 'required'
        ], [
            'team_name.required' => 'Erreur! Le champ ne peut pas être vide. Veuillez renseigner le nom de l\'équipe'
        ]);

        Team::create([
            'name' => $request->get('team_name')
        ]);

        return back()->with('success', 'Une équipe a été créée avec succès');
    }

    public function updateTeam(Request $request, Team $team)
    {
        $request->validate([
            'team_name' => 'required'
        ], [
            'team_name.required' => 'Erreur! Le champ ne peut pas être vide. Veuillez renseigner le nom de l\'équipe'
        ]);

        $team->update([
            'name' => $request->get('team_name')
        ]);

        return back()->with('success', 'L\'équipe a été modifiée avec succès');
    }

    public function destroyTeam(Team $team)
    {
        $players = Player::where('team_id', $team->id)->get();
        
        foreach($players as $player) {
            File::delete('storage/app/public/'.$player->image);
            $player->delete();
        }

        $team->delete();

        return back()->with('success', 'L\'équipe a été supprimée avec succès');
    }

    private function getPoste(string $position)
    {
        if ($position == 'Gardien' || $position == 'gardien' || $position == 'GARDIEN') {
            return 1;
        } elseif ($position == 'Defenseur' || $position == 'defenseur' || $position == 'DEFENSEUR') {
            return 2;
        } elseif ($position == 'Milieu' || $position == 'milieu' || $position == 'MILIEU') {
            return 3;
        } else {
            return 4;
        }
    }
}
