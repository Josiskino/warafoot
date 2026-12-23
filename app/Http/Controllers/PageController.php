<?php

namespace App\Http\Controllers;

use App\Team;
use App\Text;
use App\Staff;
use App\Administration;
use App\Player;
use App\Gallery;
use App\Product;
use App\Actuality;
use App\Historical;
use App\ProductType;
use App\AboutCarousel;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        $about_text = Text::where('type', 'about')->first();
        $historical_text = Text::where('type', 'historical')->first();
        $images = AboutCarousel::all();
        $historicals = Historical::all();
        $page = 'about';
        return view('pages.about', compact('about_text', 'images', 'historical_text', 'historicals', 'page'));
    }

    public function staff()
    {
        $staff_members = Staff::all();
        $page = 'about';
        $about_text = Text::where('type', 'about')->first();
        return view('pages.staff', compact('staff_members', 'page', 'about_text'));
    }

    public function administration()
    {
        $administration_members = Administration::all();
        $page = 'about';
        $about_text = Text::where('type', 'about')->first();
        return view('pages.administration', compact('administration_members', 'page', 'about_text'));
    }

    public function equipe()
    {
        $team_text = Text::where('type', 'team')->first();
        $teams = Team::all();
        $players = Player::orderBy('poste')->get();
        $page = 'team';
        $about_text = Text::where('type', 'about')->first();
        return view('pages.team', compact('team_text', 'teams', 'players', 'page', 'about_text'));
    }

    public function gallery()
    {
        $page = 'gallery';
        $about_text = Text::where('type', 'about')->first();
        $galerie_photos = Gallery::latest()->get();
        return view('pages.gallery', compact('page', 'about_text', 'galerie_photos'));
    }

    public function news()
    {
        $actualities = Actuality::latest()->paginate(10);
        $productTypeShirts = ProductType::where('name', 'T-shirts')->first();
        $products = Product::where('product_type_id', $productTypeShirts->id)->orderByDesc('id')->limit('5')->get();
        $page = 'actuality';
        $about_text = Text::where('type', 'about')->first();
        return view('pages.news', compact('actualities', 'products', 'about_text', 'page'));
    }

    public function store()
    {
        $product_types = ProductType::all();
        $productTypeShirts = ProductType::where('name', 'T-shirts')->first();
        $shirts = Product::where('product_type_id', $productTypeShirts->id)->orderByDesc('id')->paginate(24);
        $page = 'my_store';
        $about_text = Text::where('type', 'about')->first();
        return view('pages.boutique.shirts', compact('product_types', 'shirts', 'page', 'about_text'));
    }

    public function objective()
    {
        $page = 'about';
        $about_text = Text::where('type', 'about')->first();
        return view('pages.objectives', compact('page', 'about_text'));
    }

    public function beMember()
    {
        $page = 'about';
        $about_text = Text::where('type', 'about')->first();
        return view('pages.beMember', compact('page', 'about_text'));
    }
}
