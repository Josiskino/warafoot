<?php

namespace App\Http\Controllers\Admin;

use App\Text;
use App\Historical;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;

class HistoricalController extends Controller
{
    public function __construct()
    {
        $this->middleware('check.admin');
    }
    
    public function index()
    {
        $historicals = Historical::all();
        $historicalText = Text::where('type', 'historical')->first();
        $page = 'historical';
        return view('admin.history.index', compact('historicals', 'historicalText', 'page'));
    }

    public function create()
    {
        $page = 'historical';
        return view('admin.history.create', compact('page'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'required|file|image',
            'date_historique' => 'required'
        ], [
            'title.required' => 'Erreur! Veuillez renseigner le titre de l\'historique',
            'description.required' => 'Erreur! Veuillez décrire d\'une manière plus ou moins détaillée de l\'historique',
            'image.required' => 'Erreur! Veuillez renseigner l\'image de l\'historique',
            'image.file' => 'Erreur! Veuillez sélectionner un fichier',
            'image.image' => 'Erreur! Veuillez choisir une image',
            'date_historique.required' => 'Erreur! Veuillez renseigner la date de l\'historique'
        ]);

        Historical::create([
            'title' => $request->get('title'),
            'description' => $request->get('description'),
            'date_historique' => $request->get('date_historique'),
            'image' => request('image')->store('historicals', 'public')
        ]);

        return redirect()->route('admin.historicalIndex')->with('success', 'L\'historique a été ajoutée avec succès');
    }

    public function edit(Historical $historical)
    {
        $page = ' historical';
        return view('admin.history.edit', compact('historical', 'page'));
    }

    public function update(Request $request, Historical $historical)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'sometimes|file|image',
            'date_historique' => 'required'
        ], [
            'title.required' => 'Erreur! Veuillez renseigner le titre de l\'historique',
            'description.required' => 'Erreur! Veuillez décrire d\'une manière plus ou moins détaillée de l\'historique',
            'image.file' => 'Erreur! Veuillez sélectionner un fichier',
            'image.image' => 'Erreur! Veuillez choisir une image',
            'date_historique.required' => 'Erreur! Veuillez renseigner la date de l\'historique'
        ]);

        $historical->update([
            'title' => $request->get('title'),
            'description' => $request->get('description'),
            'date_historique' => $request->get('date_historique')
        ]);

        if (request('image')) {
            $old_image = $historical->image;
            $historical->update([
                'image' => request('image')->store('historicals', 'public')
            ]);
            File::delete('storage/app/public/' . $old_image);
        }

        return redirect()->route('admin.historicalIndex')->with('success', 'L\'historique a été modifiée avec succès');
    }

    public function updateHistoricalText(Request $request, Text $text)
    {
        $request->validate([
            'about_text' => 'required'
        ], [
            'about_text.required' => 'Erreur! Veuillez renseigner le texte'
        ]);

        $text->update([
            'texte' => $request->get('about_text')
        ]);

        return back()->with('success', 'La mise à jour du texte a été effectuée avec succès');
    }
}
