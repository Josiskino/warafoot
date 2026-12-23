<?php

namespace App\Http\Controllers;

use App\Team;
use App\Text;
use App\Video;
use App\Matche;
use App\Player;
use App\Gallery;
use App\Product;
use App\Tourney;
use App\Actuality;
use App\Actcomment;
use App\Competition;
use App\ProductType;
use App\HomeCarousel;
use App\TrainingProgram;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    public function home()
    {
        $images = HomeCarousel::all();
        $nextMatch = Matche::where([
            ['status', 'next']
        ])->first();
        $matchInProgress = Matche::where('status', 'inProgress')->first();
        $matchFinished = Matche::where('status', 'Finished')->orderByDesc('id')->limit(1)->first();
        $all_matches = Matche::where([
            ['status', 'program']
        ])->get();
        $matches = Matche::where([
            ['status', 'program'],
            ['competition_id', null]
        ])->orderBy('matchday_timestamp')
        ->get();
        $competitions = Competition::all();
        $about_text = Text::where('type', 'about')->first();
        $productTypeShirts = ProductType::where('name', 'T-shirts')->first();
        $products = Product::where('product_type_id', $productTypeShirts->id)->orderByDesc('updated_at')->limit('5')->get();
        $training_programs = TrainingProgram::orderBy('day_id')->get();
        //$players = Player::where('team_id', 1)->limit(8)->orderBy('poste')->get();
        $players = Player::orderBy('poste')->get();
        $actualities = Actuality::orderByDesc('id')->limit(3)->get();
        $teams = Team::all();
        $page = 'home';
        $galerie_photos = Gallery::latest()->paginate(8);
        $videos = Video::orderByDesc('id')->limit(3)->get();
        $tourneys = Tourney::all();
        return view('pages.home', compact('images', 'tourneys', 'all_matches', 'videos', 'teams', 'galerie_photos', 'page', 'actualities', 'nextMatch', 'matchInProgress', 'matchFinished', 'matches', 'competitions', 'about_text', 'products', 'training_programs', 'players'));
    }

    public function show_news(Actuality $actuality)
    {
        $productTypeShirts = ProductType::where('name', 'T-shirts')->first();
        $about_text = Text::where('type', 'about')->first();
        $page = 'actuality';
        $products = Product::where('product_type_id', $productTypeShirts->id)->orderByDesc('id')->limit('5')->get();
        return view('pages.news-show', compact('actuality', 'products', 'page', 'about_text'));
    }

    public function loadStateMatchs()
    {
        $nextMatch = Matche::where([
            ['status', 'next']
        ])->first();
        $matchInProgress = Matche::where('status', 'inProgress')->first();
        $matchFinished = Matche::where('status', 'Finished')->orderByDesc('id')->limit(1)->first();

        return view('pages.stateMatch', compact('nextMatch', 'matchInProgress', 'matchFinished'));
    }
}
