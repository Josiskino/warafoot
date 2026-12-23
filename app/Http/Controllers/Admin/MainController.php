<?php

namespace App\Http\Controllers\Admin;

use App\Text;
use App\User;
use App\Staff;
use App\Matche;
use App\Actuality;
use App\Video;
use App\HomeCarousel;
use App\AboutCarousel;
use App\Administration;
use App\TrainingProgram;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MainController extends Controller
{
    public function __construct()
    {
        $this->middleware('check.admin');
    }
    
    public function admin_dashboard() 
    {
        $actualities = Actuality::orderByDesc('id')->limit(3)->get();
        $users = User::all()->count();
        $next_match = Matche::where('status', 'next')->first();
        $matchInProgress = Matche::where('status', 'inProgress')->first();
        $matchFinished = Matche::where('status', 'Finished')->orderByDesc('id')->limit(1)->first();
        $page = 'dashboard';
        return view('admin.dashboard', compact('actualities', 'users', 'next_match', 'matchInProgress', 'matchFinished' , 'page'));
    }
    
    public function home_site()
    {
        $images = HomeCarousel::all();
        $page = 'homesite';
        return view('admin.home_site', compact('images', 'page'));
    }

    public function storeHomeImage(Request $request)
    {
        $this->homeImageValidator($request);

        HomeCarousel::create([
            'name' => request('home_image')->store('homeCarousel', 'public')
        ]);

        return back();
    }

    public function editHomeImage(HomeCarousel $homeCarousel)
    {
        $page = 'homesite';
        return view('admin.editHomeSiteCarousel', compact('homeCarousel', 'page'));
    }

    public function updateHomeImage(Request $request, HomeCarousel $homeCarousel)
    {
        $this->homeImageValidator($request);

        $old_homeImage = $homeCarousel->name;
        $homeCarousel->update([
            'name' => request('home_image')->store('homeCarousel', 'public')
        ]);
        File::delete('storage/app/public/' . $old_homeImage);

        return redirect()->route('admin.homesite')->with('success', 'La modification a bien été effectuée');
    }

    public function about()
    {
        $about_text = Text::where('type', 'about')->first();
        $images = AboutCarousel::all();
        $page = 'about';
        return view('admin.about.index', compact('about_text', 'images', 'page'));
    }

    public function updateAboutText(Request $request, Text $text)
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

    public function storeAboutImage(Request $request)
    {
        $this->aboutImageValidator($request);

        AboutCarousel::create([
            'name' => request('about_image')->store('aboutCarousel', 'public')
        ]);

        return back();
    }

    public function editAboutImage(AboutCarousel $aboutCarousel)
    {
        $page = 'about';
        return view('admin.about.editImage', compact('aboutCarousel', 'page'));
    }

    public function updateAboutImage(Request $request, AboutCarousel $aboutCarousel)
    {
        $this->aboutImageValidator($request);

        $old_imageAbout = $aboutCarousel->name;
        $aboutCarousel->update([
            'name' => request('about_image')->store('aboutCarousel', 'public')
        ]);
        File::delete('storage/app/public/' . $old_imageAbout);

        return redirect()->route('admin.about')->with('success', 'La modification a bien été effectuée');
    }


    public function staffIndex()
    {
        $members = Staff::all();
        $page = 'staff';
        return view('admin.staff.index', compact('members', 'page'));
    }

    public function storeStaffMember(Request $request)
    {
        $this->validateStaffAdministratorRequest($request);

        Staff::create([
            'firstname' => $request->get('firstname'),
            'lastname' => $request->get('lastname'),
            'position' => $request->get('position'),
            'facebook' => $request->get('facebook'),
            'twitter' => $request->get('twitter'),
            'mobile_phone' => $request->get('mobilephone'),
            'image' => request('image')->store('staff', 'public')
        ]);

        return back()->with('success', 'Le membre a été ajouté avec succès');
    }

    public function editStaffMember(Staff $staff)
    {
        $page = 'staff';
        return view('admin.staff.edit', compact('staff', 'page'));
    }

    public function updateStaffMember(Request $request, Staff $staff)
    {
        $this->validateUpdatedStaffAdministratorRequest($request);

        $staff->update([
            'firstname' => $request->get('firstname'),
            'lastname' => $request->get('lastname'),
            'position' => $request->get('position'),
            'facebook' => $request->get('facebook'),
            'twitter' => $request->get('twitter'),
            'mobile_phone' => $request->get('mobilephone'),
        ]);

        if(request('image')) {
            $old_profile = $staff->image;
            $staff->update([
                'image' => request('image')->store('staff', 'public')  
            ]);
            File::delete('storage/app/public/' . $old_profile);
        }

        return redirect()->route('admin.staffIndex')->with('success', 'Le membre a été modifié avec succès');
    }

    public function destroyStaffMember(Staff $staff)
    {
        $staff_image = $staff->image;

        $staff->delete();

        File::delete('storage/app/public/' . $staff_image);

        return back()->with('success', 'Le membre a été retiré du staff avec succès');
    }

    public function administrationIndex()
    {
        $members = Administration::all();
        $page = 'administration';
        return view('admin.administration.index', compact('members', 'page'));
    }

    public function storeAdministrationMember(Request $request)
    {
        $this->validateStaffAdministratorRequest($request);
        
        Administration::create([
            'firstname' => $request->get('firstname'),
            'lastname' => $request->get('lastname'),
            'poste' => $request->get('position'),
            'facebook' => $request->get('facebook'),
            'twitter' => $request->get('twitter'),
            'mobile_phone' => $request->get('mobilephone'),
            'image' => request('image')->store('administration', 'public')
        ]);

        return back()->with('success', 'Le membre a été ajouté avec succès');
    }

    public function editAdministrationMember(Administration $administration)
    {
        $page = 'administration';
        return view('admin.administration.edit', compact('administration', 'page'));
    }

    public function updateAdministrationMember(Request $request, Administration $administration)
    {
        $this->validateUpdatedStaffAdministratorRequest($request);

        $administration->update([
            'firstname' => $request->get('firstname'),
            'lastname' => $request->get('lastname'),
            'poste' => $request->get('position'),
            'facebook' => $request->get('facebook'),
            'twitter' => $request->get('twitter'),
            'mobile_phone' => $request->get('mobilephone'),
        ]);

        if(request('image')) {
            $old_profile = $administration->image;
            $administration->update([
                'image' => request('image')->store('administration', 'public')  
            ]);
            File::delete('storage/app/public/' . $old_profile);
        }

        return redirect()->route('admin.administrationIndex')->with('success', 'Le membre a été modifié avec succès');
    }

    public function destroyAdministrationMember(Administration $administration)
    {
        $administration_image = $administration->image;

        $administration->delete();

        File::delete('storage/app/public/' . $administration_image);

        return back()->with('success', 'Le membre a été retiré de l\'administration avec succès');
    }

    private function validateStaffAdministratorRequest(Request $request)
    {
        $request->validate([
            'firstname' => 'required',
            'lastname' => 'required',
            'position' => 'required',
            'image' =>'required|file|image',
            'facebook' => 'sometimes',
            'twitter' => 'sometimes',
            'mobilephone' => 'required'
        ], [
            'firstname.required' => 'Erreur! Veuillez renseigner le(s) prénom(s) du membre',
            'lastname.required' => 'Erreur! Veuillez renseigner le nom du membre',
            'position.required' => 'Erreur! Veuillez renseigner le poste qu\'occupe le membre',
            'image.required' => 'Erreur! Veuillez renseigner l\'image du membre',
            'image.file' => 'Erreur! Veuillez sélectionner un fichier',
            'image.image' => 'Erreur! Veuillez choisir une image',
            'mobilephone.required' => 'Erreur! Veuillez renseigner le numéro de téléphone du membre'
        ]);
    }

    private function validateUpdatedStaffAdministratorRequest(Request $request)
    {
        $request->validate([
            'firstname' => 'required',
            'lastname' => 'required',
            'position' => 'required',
            'image' =>'sometimes|file|image',
            'facebook' => 'sometimes',
            'twitter' => 'sometimes',
            'mobilephone' => 'required'
        ], [
            'firstname.required' => 'Erreur! Veuillez renseigner le(s) prénom(s) du membre',
            'lastname.required' => 'Erreur! Veuillez renseigner le nom du membre',
            'position.required' => 'Erreur! Veuillez renseigner le poste qu\'occupe le membre',
            'image.file' => 'Erreur! Veuillez sélectionner un fichier',
            'image.image' => 'Erreur! Veuillez choisir une image',
            'mobilephone.required' => 'Erreur! Veuillez renseigner le numéro de téléphone du membre'
        ]);
    }

    private function aboutImageValidator(Request $request)
    {
        $request->validate([
            'about_image' => 'required|image|file'
        ], [
            'about_image.required' => 'Erreur! Veuillez renseigner l\'image',
            'about_image.file' => 'Erreur! Veuillez sélectionner un fichier',
            'about_image.image' => 'Erreur! Veuillez choisir une image',
        ]);
    }

    private function homeImageValidator(Request $request)
    {
        $request->validate([
            'home_image' => 'required|image|file'
        ], [
            'home_image.required' => 'Erreur! Veuillez renseigner l\'image',
            'home_image.file' => 'Erreur! Veuillez sélectionner un fichier',
            'home_image.image' => 'Erreur! Veuillez choisir une image',
        ]);
    }

    public function trainingPrograms()
    {
        $programs = TrainingProgram::all();
        $page = 'training';
        return view('admin.training.index', compact('programs', 'page'));
    }

    public function createTrainingProgram()
    {
        $page = 'training';
        return view('admin.training.create', compact('page'));
    }

    public function storeTrainingProgram(Request $request)
    {
        $request->validate([
            'jour_id' => 'required',
            'hour' => 'required',
            'name' => 'required'
        ], [
            'jour_id.required' => 'Erreur! Veuillez sélectionner le jour',
            'hour.required' => 'Erreur! veuillez renseigner l\'heure',
            'name.requied' => 'Erreur! Veuillez renseigner le nom de l\'entraînement'
        ]);

        $day = '';

        switch ($request->get('jour_id')) {
            case '1':
                $day = 'Lundi';
                break;
            case '2':
                $day = 'Mardi';
                break;
            case '3':
                $day = 'Mercredi';
                break;
            case '4':
                $day = 'Jeudi';
                break;
            case '5':
                $day = 'Vendredi';
                break;
            case '6':
                $day = 'Samedi';
                break;
            case '7':
                $day = 'Dimanche';
                break;
            default:
                $day = 'Dimanche';
                break;
        }

        TrainingProgram::create([
            'name' => $request->get('name'),
            'day_id' => $request->get('jour_id'),
            'day' => $day,
            'hour' => $request->get('hour')
        ]);

        return redirect()->route('admin.trainingPrograms')->with('success', 'Le programmme a été ajouté avec succès');
    }

    public function updateTrainingProgram(Request $request, TrainingProgram $trainingProgram)
    {
        $request->validate([
            'jour_id' => 'required',
            'hour' => 'required',
            'name' => 'required'
        ], [
            'jour_id.required' => 'Erreur! Veuillez sélectionner le jour',
            'hour.required' => 'Erreur! veuillez renseigner l\'heure',
            'name.requied' => 'Erreur! Veuillez renseigner le nom de l\'entraînement'
        ]);

        $day = '';

        switch ($request->get('jour_id')) {
            case '1':
                $day = 'Lundi';
                break;
            case '2':
                $day = 'Mardi';
                break;
            case '3':
                $day = 'Mercredi';
                break;
            case '4':
                $day = 'Jeudi';
                break;
            case '5':
                $day = 'Vendredi';
                break;
            case '6':
                $day = 'Samedi';
                break;
            case '7':
                $day = 'Dimanche';
                break;
            default:
                $day = 'Dimanche';
                break;
        }

        $trainingProgram->update([
            'name' => $request->get('name'),
            'day_id' => $request->get('jour_id'),
            'day' => $day,
            'hour' => $request->get('hour')
        ]);

        return redirect()->route('admin.trainingPrograms')->with('success', 'Le programmme a été modifié avec succès');
    }

    public function destroyTraining(TrainingProgram $trainingProgram)
    {
        $trainingProgram->delete();

        return back()->with('success', 'L\'exercice a été supprimé de l\'entraînement avec succès');
    }

    public function index_videos() 
    {
        $videos = Video::orderByDesc('id')->get();
        $page = 'videos';

        return view('admin.videos', compact('videos', 'page'));
    }

    public function store_video(Request $request)
    {
        $this->videoValidator($request);

        Video::create([
            'title' => $request->get('video_title'),
            'link' => Str::substr($request->get('video_link'), 17)
        ]);

        return back()->with('success', 'Insertion de la vidéo réussie');
    }

    public function update_video(Request $request, Video $video)
    {
        $this->videoValidator($request);

        $video->update([
            'title' => $request->get('video_title'),
            'link' => Str::substr($request->get('video_link'), 17)
        ]);

        return back()->with('success', 'La modification de la vidéo a été effectuée avec succès');
    }

    public function destroy_video(Video $video)
    {
        $video->delete();

        return back()->with('success', 'La suppression de la vidéo a été effectuée avec succès');
    }

    private function videoValidator(Request $request)
    {
        $request->validate([
            'video_title' => 'required',
            'video_link' => 'required'
        ], [
            'video_title.required' => 'Erreur! veuillez renseigner le titre de la vidéo',
            'video_link.required' => 'Erreur!  veuillez renseigner le lien de la vidéo'
        ]);
    }
}
