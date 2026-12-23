<?php

namespace App\Http\Controllers;

use App\Actcomment;
use App\Actuality;
use Illuminate\Http\Request;

class ActcommentController extends Controller
{
    public function store(Request $request, Actuality $actuality)
    {
        if (session()->has('warauser')) {
            $request->validate([
                'actcomment_content' => 'required'
            ], [
                'actcomment_content.required' => 'Erreur! Aucun contenu pour votre commentaire. Le champ ne doit pas être vide'
            ]);

            $actcomment = new Actcomment();
            $actcomment->user_id = session()->get('warauser');
            $actcomment->content = $request->get('actcomment_content');

            $actuality->actcomments()->save($actcomment);
            return redirect()->back();
        } else {
            $request->validate([
                'actcomment_name' => 'required',
                'actcomment_email' => 'sometimes',
                'actcomment_content' => 'required'
            ], [
                'actcomment_name.required' => 'Erreur!! Veuillez renseigner votre nom',
                'actcomment_content.required' => 'Erreur!! Aucun contenu pour votre commentaire. Le champ ne doit pas être vide'
            ]);

            $actcomment = new Actcomment();
            $actcomment->name = $request->get('actcomment_name');
            $actcomment->email = $request->get('actcomment_email');
            $actcomment->content = $request->get('actcomment_content');

            $actuality->actcomments()->save($actcomment);

            return redirect()->back();
        }
    }

    public function storeCommentReply(Request $request, Actcomment $actcomment)
    {
        if (session()->has('warauser')) {
            $request->validate([
                'actcommentReply_content' => 'required'
            ], [
                'actcommentReply_content.required' => 'Erreur!! Aucun contenu pour votre commentaire. Le champ ne doit pas être vide'
            ]);

            $actcommentReply = new Actcomment();
            $actcommentReply->user_id = session()->get('warauser');
            $actcommentReply->content = $request->get('actcommentReply_content');

            $actcomment->actcomments()->save($actcommentReply);
            return redirect()->back();
        } else {
            $request->validate([
                'actcommentReply_name' => 'required',
                'actcommentReply_email' => 'sometimes',
                'actcommentReply_content' => 'required'
            ], [
                'actcommentReply_name.required' => 'Erreur!! Veuillez renseigner votre nom',
                'actcommentReply_content.required' => 'Erreur!! Aucun contenu pour votre commentaire. Le champ ne doit pas être vide'
            ]);

            $actcommentReply = new Actcomment();
            $actcommentReply->name = $request->get('actcommentReply_name');
            $actcommentReply->email = $request->get('actcommentReply_email');
            $actcommentReply->content = $request->get('actcommentReply_content');

            $actcomment->actcomments()->save($actcommentReply);

            return redirect()->back();
        }
    }
}
