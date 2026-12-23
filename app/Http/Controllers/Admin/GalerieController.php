<?php

namespace App\Http\Controllers\Admin;

use App\Gallery;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;

class GalerieController extends Controller
{
    public function __construct()
    {
        $this->middleware('check.admin');
    }
    public function index()
    {
        $images = Gallery::latest()->get();
        $page = 'gallery';
        return view('admin.gallery.index', compact('images', 'page'));
    }

    public function store(Request $request)
    {
        $this->my_validator($request);

        Gallery::create([
            'name' => request('galerie_photo')->store('galerie', 'public')
        ]);

        return redirect()->route('admin.galeries')->with('success', 'La photo a été enregistrée et ajoutée à la galerie avec succès');
    }

    public function update(Request $request, Gallery $gallery)
    {
        $this->my_validator($request);

        $old_image = $gallery->name;

        $gallery->update([
            'name' => request('galerie_photo')->store('galerie', 'public')
        ]);

        File::delete('storage/app/public/' . $old_image);

        return back()->with('success', 'La photo a été modifiée avec succès');
    }

    public function destroy(Gallery $gallery)
    {
        $image = $gallery->name;

        $gallery->delete();

        File::delete('storage/app/public/' . $image);

        return back()->with('success', 'L\'image a été retirée de la galerie avec succès');
    }

    private function my_validator(Request $request)
    {
        $request->validate([
            'galerie_photo' => 'required|file|image'
        ], [
            'galerie_photo.file' => 'Erreur! Veuillez sélectionner un fichier',
            'galerie_photo.required' => 'Erreur! Veuillez renseigner une image',
            'galerie_photo.image' => 'Erreur! Veuillez choisir une image',
        ]);
    }
}
