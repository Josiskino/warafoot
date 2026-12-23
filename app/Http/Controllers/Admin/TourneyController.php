<?php

namespace App\Http\Controllers\Admin;

use App\Crew;
use App\Tourney;
use App\CrewTourney;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class TourneyController extends Controller
{
    public function __construct()
    {
        $this->middleware('check.admin');
    }
    
    public function store_tourney(Request $request)
    {
        $request->validate([
            'tournoi' => 'required'
        ], [
            'tournoi.required' => 'Erreur! Veuillez renseigner le nom du tournoi.'
        ]);

        $exist_tournoi = Tourney::where('name', $request->get('name'))->first();

        if ($exist_tournoi == null) {
            Tourney::create([
                'name' => $request->get('tournoi')
            ]);
            return redirect()->back()->with('success', 'Le tournoi a été enregistré avec succcès');
        } else {
            return redirect()->back()->with('error', 'Erreur! Ce tournoi existe  déjà');
        }
    }

    public function update_tourney(Request $request, Tourney $tourney)
    {
        $request->validate([
            'tournoi' => 'required'
        ], [
            'tournoi.required' => 'Erreur! Veuillez renseigner le nom du tournoi.'
        ]);

        $tourney->update([
            'name' => $request->get('tournoi')
        ]);

        return redirect()->back()->with('success', 'Le tournoi a été modifié avec succcès');
    }

    public function destroy_tourney(Tourney $tourney)
    {
        $searchForCrews = CrewTourney::where('tourney_id', $tourney->id)->get();

        if (count($searchForCrews) > 0) {
            foreach ($searchForCrews as $crew) {
                Crew::where('id', $crew->id)->delete();
            }
        }

        CrewTourney::where('tourney_id', $tourney->id)->delete();

        $tourney->delete();

        return redirect()->back()->with('success', 'Le tournoi a été supprimé avec succcès');
    }

    public function store_crew(Request $request)
    {
        $request->validate([
            'team' => 'required',
            'point' => 'required',
            'tourney_id' => 'required|exists:tourneys,id'
        ], [
            'team.required' => 'Erreur! Veuillez renseigner le nom de l\'équipe.',
            'point.required' => 'Erreur! Veuillez renseigner le point de l\'équipe.',
            'tourney_id.required' => 'Erreur! Veuillez sélectionner le tournoi.',
            'tourney_id.exists' => 'Erreur! Ce tournoi selectionné n\'existe pas dans votre tournoi.'
        ]);

        $crew = Crew::create([
            'name' => $request->get('team'),
            'point' => $request->get('point')
        ]);

        CrewTourney::create([
            'crew_id' => $crew->id,
            'tourney_id' => $request->get('tourney_id')
        ]);

        return redirect()->back()->with('success', 'L\'équipe a été ajoutée au tournoi avec succès');
    }

    public function update_crew(Request $request, Crew $crew)
    {
        $request->validate([
            'team' => 'required',
            'point' => 'required',
            'tourney_id' => 'required|exists:tourneys,id'
        ], [
            'team.required' => 'Erreur! Veuillez renseigner le nom de l\'équipe.',
            'point.required' => 'Erreur! Veuillez renseigner le point de l\'équipe.',
            'tourney_id.required' => 'Erreur! Veuillez sélectionner le tournoi.',
            'tourney_id.exists' => 'Erreur! Ce tournoi selectionné n\'existe pas dans votre tournoi.'
        ]);

        $crew->update([
            'name' => $request->get('team'),
            'point' => $request->get('point')
        ]);

        DB::update('update crew_tourney set tourney_id = ? where crew_id = ?', [$request->get('tourney_id'), $crew->id]);
        
        return redirect()->back()->with('success', 'Les informations de l\'équipe ont été modifiées avec succès');
    }

    public function destroy_crew(Crew $crew, Tourney $tourney)
    {
        DB::delete('delete from crew_tourney where crew_id = ? and tourney_id = ?', [$crew->id, $tourney->id]);

        $crew->delete();

        return redirect()->back()->with('success', 'L\'équipe a été supprimée du tournoi avec succès');
    }
}
