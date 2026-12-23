<?php

namespace App\Http\Controllers\Admin;

use App\Actuality;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;

class ActualityController extends Controller
{
    public function __construct()
    {
        $this->middleware('check.admin');
    }
    
    public function index()
    {
        $actualities = Actuality::latest()->paginate(12);
        $page = 'news';
        return view('admin.news.index', compact('actualities', 'page'));
    }

    public function create()
    {
        $page = 'news';
        return view('admin.news.create', compact('page'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'news_image' => 'required|file|image',
            'content' => 'required'
        ], [
            'title.required' => 'Erreur! Veuillez renseigner le titre de l\'actualité',
            'news_image.required' => 'Erreur! Veuillez renseigner l\'image de l\'actualité',
            'news_image.file' => 'Erreur! Veuillez sélectionner un fichier',
            'news_image.image' => 'Erreur! Veuillez choisir une image',
            'content.required' => 'Erreur! Veuillez renseigner le contenu de l\'actualité'
        ]);

        Actuality::create([
            'title' => $request->get('title'),
            'image' => request('news_image')->store('actualites', 'public'),
            'content' => $request->get('content'),
            'user_id' => session()->get('id')
        ]);

        return redirect()->route('admin.news')->with('success', 'L\'actualité a été créée et postée avec succès');
    }

    public function show(Actuality $actuality)
    {
        $page = 'news';
        return view('admin.news.show', compact('actuality', 'page'));
    }

    public function update(Request $request, Actuality $actuality)
    {
        $request->validate([
            'title' => 'required',
            'news_image' => 'sometimes|file|image',
            'content' => 'required'
        ], [
            'title.required' => 'Erreur! Veuillez renseigner le titre de l\'actualité',
            'news_image.file' => 'Erreur! Veuillez sélectionner un fichier',
            'news_image.image' => 'Erreur! Veuillez choisir une image',
            'content.required' => 'Erreur! Veuillez renseigner le contenu de l\'actualité'
        ]);

        $actuality->update([
            'title' => $request->get('title'),
            'content' => $request->get('content'),
            'user_id' => session()->get('id'),
        ]);

        if (request('news_image')) {
            $old_newsImage = $actuality->image;
            $actuality->update([
                'image' => request('news_image')->store('actualites', 'public')
            ]);
            File::delete('storage/app/public/' . $old_newsImage);
        }

        return redirect()->route('admin.news')->with('success', 'L\'actualité a été modifiée et repostée avec succès');
    }

    public function destroy(Actuality $actuality)
    {
        $image = $actuality->image;

        $actuality->delete();

        File::delete('storage/app/public/' . $image);

        return back()->with('error', 'L\'actualité a été supprimée avec succès');

    }
}
