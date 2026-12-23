<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Role;
use App\User;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('check.admin')->except('loginForm', 'login');
    }

    public function index()
    {
        $roles = Role::all();
        $users = User::all();
        $page = 'users';
        return view('admin.user.index', compact('roles', 'users', 'page'));
    }

    public function createNewUser()
    {
        $roles = Role::all();
        $page = 'users';
        return view('admin.user.create', compact('roles', 'page'));
    }

    public function storeNewUser(Request $request)
    {
        $request->validate([
            'firstname' => 'required',
            'lastname' => 'required',
            'email' => 'required|email|unique:users,email',
            'image' => 'sometimes|file|image',
            'role' => 'required|exists:roles,id',
            'password' => 'required|confirmed'
        ], [
            'firstname.required' => 'Erreur! Veuillez renseigner le(s) prénom(s) de l\'utilisateur',
            'lastname.required' => 'Erreur! Veuillez renseigner le prénom de l\'utilisateur',
            'email.required' => 'Erreur! Veuillez renseigner le mail de l\'utilisateur',
            'email.email' => 'Erreur! Votre mail est invalide',
            'image.required' => 'Erreur! Veuillez renseigner l\'image de l\'utilisateur',
            'image.file' => 'Erreur! Veuillez sélectionner un fichier',
            'image.image' => 'Erreur! Veuillez choisir une image',
            'role.required' => 'Erreur! Veuillez sélectionner un rôle',
            'role.exists' => 'Ce rôle n\'existe pas'
        ]);

        $user = User::create([
            'firstname' => $request->get('firstname'),
            'name' => $request->get('lastname'),
            'email' => $request->get('email'),
            'role_id' => $request->get('role'),
            'password' => Hash::make($request->get('password'))
        ]);

        if (request('image')) {
            $user->update([
                'image' => request('image')->store('users/profiles', 'public')
            ]);
        }

        return redirect()->route('admin.users')->with('success', 'L\'utilisateur a été crée avec succès');
    }

    public function show(User $user)
    {
        $roles = Role::all();
        $page = 'users';
        return view('admin.user.show', compact('user', 'roles', 'page'));
    }

    public function updateUser(Request $request, User $user)
    {
        
        if (!session()->has('id')) {
            return back()->with('error', 'Une erreur s\'est produite lors du processus de la mise à jour de votre profil. Veuillez vous reconnecter pour pallier à ce problème');
        } else {

            $request->validate([
                'firstname' => 'required',
                'lastname' => 'required',
                'email' => 'required|email',
                'image' => 'sometimes|file|image',
                'role' => 'required|exists:roles,id',
            ], [
                'firstname.required' => 'Erreur! Veuillez renseigner le(s) prénom(s) de l\'utilisateur',
                'lastname.required' => 'Erreur! Veuillez renseigner le prénom de l\'utilisateur',
                'email.required' => 'Erreur! Veuillez renseigner le mail de l\'utilisateur',
                'email.email' => 'Erreur! Votre mail est invalide',
                'image.file' => 'Erreur! Veuillez sélectionner un fichier',
                'image.image' => 'Erreur! Veuillez choisir une image',
                'role.required' => 'Erreur! Veuillez sélectionner un rôle',
                'role.exists' => 'Ce rôle n\'existe pas'
            ]);


            $user->update([
                'firstname' => $request->get('firstname'),
                'name' => $request->get('lastname'),
                'email' => $request->get('email'),
                'role_id' => $request->get('role')
            ]);

            if (request('image')) {
                $user->update([
                    'image' => request('image')->store('users/profiles', 'public')
                ]);
            }
        }

        return redirect()->route('admin.users')->with('success', 'La modification a été effectuée avec succès');
    }

    public function loginForm()
    {
        if (session()->has('id') && session()->get('identity') == 'admin') {
            return redirect()->route('admin.index');
        } else {
            return view('admin.login');
        }
    }

    public function login(Request $request)
    {
        $request->validate([
            'wara_email' => 'required',
            'wara_password' => 'required|string'
        ], [
            'wara_email.required' => 'Erreur! Veuillez renseigner l\'email',
            'wara_password.required' => 'Erreur! Veuillez renseigner le mot de passe',
            'wara_password.string' => 'Erreur! Votre mot de passe doit être une chaine de caractères'
        ]);

        $user = User::where('email', $request->get('wara_email'))->first();

        if ($user == null)
        {
            return back()->with('error', 'Votre email est incorrect');
        } else {
            if (Hash::check($request->get('wara_password'), $user->password)) {

                session()->put('id', $user->id);
                session()->put('name', $user->name);
                session()->put('email', $user->email);
                session()->put('identity', 'admin');

                return redirect()->route('admin.index');
            } else {
                return back()->with('error', 'Mot de passse incorrect');
            }
        }
    }

    public function destroy(User $user)
    {
        File::delete([
            public_path('public/storage/'.$user->image)
        ]);

        $user->delete();
        return back()->with('success', 'L\'utlisateur a été supprimé avec succès');
    }

    public function storeRole(Request $request)
    {
        $request->validate([
            'role_name' => 'required'
        ], [
            'role_name.required' => 'Erreur! Veuiilez renseigner le nom du rôle'
        ]);

        Role::create([
            'name' => $request->get('role_name')
        ]);

        return back()->with('success', 'Le rôle a été crée avec succès');
    }

    public function updatePassword(Request $request, User $user)
    {
        if (!session()->has('id')) {
            return back()->with('error', 'Une erreur s\'est produite lors du processus de la mise à jour de votre profil. Veuillez vous reconnecter pour pallier à ce problème');
        } else {
            $request->validate([
                'old_password' => 'required',
                'new_password' => 'required|confirmed'
            ], [
                'old_password.required' => 'Erreur! Veuillez saisir l\'ancien mot de passe',
                'new_password.required' => 'Erreur! Veuillez saisir le nouveau mot de passe',
                'new_password.confirmed' => 'Erreur! La confirmation du mot de passe n\'a pas été effectuée avec succès'
            ]);

            $getOldPassword = $user->password;

            if(Hash::check($request->get('old_password'), $getOldPassword)) {
                $user->update([
                    'password' => Hash::make($request->get('new_password'))
                ]);
                return back()->with('success', 'Votre mot de passe a été modifié avec succès');
            } else {
                return back()->with('error', 'Erreur! Votre ancien mot de passe est incorrect');
            }
        }
    }

    public function logout()
    {
        session()->flush();

        return redirect()->route('admin.loginForm');
    }
}
