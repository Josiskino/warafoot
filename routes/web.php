<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', 'VisitorController@home')->name('home');

Route::get('/matchs-state', 'VisitorController@loadStateMatchs')->name('loadStateMatchs');

Route::get('/a-propos', 'PageController@about')->name('about');

Route::get('/equipe', 'PageController@equipe')->name('team');

Route::get('/galerie', 'PageController@gallery')->name('gallery');

Route::get('/actualites', 'PageController@news')->name('news');

Route::get('/actualites/{actuality}', 'VisitorController@show_news')->name('news.show');

Route::post('actualites/{actuality}/poster-commentaire', 'ActcommentController@store')->name('news.comments.store');

Route::post('actualites/repondre-commentaire/{actcomment}', 'ActcommentController@storeCommentReply')->name('news.commentsReply.store');

Route::get('/boutique', 'PageController@store')->name('my-shop');

Route::get('/valeurs-objectifs', 'PageController@objective')->name('objectives');

Route::get('/qui-peut-etre-membre', 'PageController@beMember')->name('beMember');

Route::get('/staff', 'PageController@staff')->name('staff');

Route::get('/administration', 'PageController@administration')->name('administration');

Route::get('/photo/{width}/{path}', 'PhotoController@show')->where(['width' => '[0-9]+', 'path' => '.*'])->name('photo');

Route::get('/partage/{path}.jpg', 'PhotoController@share')->where('path', '.*')->name('photo.share');

/* Admin Pages */

Route::prefix('admin')->group( function() {
    Route::get('login', 'Admin\UserController@loginForm')->name('admin.loginForm');

    Route::post('login-processing', 'Admin\UserController@login')->name('admin.login');

    Route::get('logout', 'Admin\UserController@logout')->name('admin.logout');

    Route::get('dashboard', 'Admin\MainController@admin_dashboard')->name('admin.index');

    Route::get('accueil-siteofficiel', 'Admin\MainController@home_site')->name('admin.homesite');

    Route::post('storeHomeCarouselImage', 'Admin\MainController@storeHomeImage')->name('admin.storeHomeImage');

    Route::get('accueil-site/modifier-image/{homeCarousel}', 'Admin\MainController@editHomeImage')->name('admin.editHomeImage');

    Route::patch('updateHomeCarouselImage/{homeCarousel}', 'Admin\MainController@updateHomeImage')->name('admin.updateHomeImage');

    Route::get('matchs', 'Admin\MatchController@index')->name('admin.matchs');

    Route::get('programmer-match', 'Admin\MatchController@create_match')->name('admin.create_match');

    Route::post('programmer-match/store-processing', 'Admin\MatchController@store_match')->name('admin.store_match');

    Route::get('modifier-match/{matche}', 'Admin\MatchController@editMatch')->name('admin.edit_match');

    Route::patch('update-match/{matche}/processing', 'Admin\MatchController@updateMatch')->name('admin.updateMatch');

    Route::patch('match-a-definir-comme-prochain/{matche}', 'Admin\MatchController@defineNextMatch')->name('admin.defineNextMatch');

    Route::patch('match-a-definir-en-cours/{matche}', 'Admin\MatchController@defineMatchInProgress')->name('admin.defineMatchInProgress');

    Route::patch('match-finished/{matche}', 'Admin\MatchController@defineMatchFinished')->name('admin.defineMatchFinished');

    Route::patch('updateScoreProcessing/{score}', 'Admin\MatchController@updateScore')->name('admin.updateScore');

    Route::delete('delete-match/{matche}', 'Admin\MatchController@destroy_match')->name('admin.delete_match');

    Route::get('competitions', 'Admin\MatchController@competition_index')->name('admin.competitions');

    Route::post('competition/store-processing', 'Admin\MatchController@store_competition')->name('admin.storeCompetition');

    Route::patch('competition/{competition}/update-processing', 'Admin\MatchController@update_competition')->name('admin.update_competition');

    Route::delete('competition/{competition}/suppression', 'Admin\MatchController@destroy_competition')->name('admin.delete_competition');

    Route::get('a-propos-du-club', 'Admin\MainController@about')->name('admin.about');

    Route::patch('a-propos-du-club/changeText/{text}', 'Admin\MainController@updateAboutText')->name('admin.updateAboutText');

    Route::post('storeAboutCarouselImage', 'Admin\MainController@storeAboutImage')->name('admin.storeAboutImage');

    Route::get('a-propos/modifier-image/{aboutCarousel}', 'Admin\MainController@editAboutImage')->name('admin.editAboutImage');

    Route::patch('updateAboutCarouselImage/{aboutCarousel}', 'Admin\MainController@updateAboutImage')->name('admin.updateAboutImage');

    Route::get('staff', 'Admin\MainController@staffIndex')->name('admin.staffIndex');

    Route::post('staff/addMember', 'Admin\MainController@storeStaffMember')->name('admin.storeStaffMember');

    Route::get('staff-member/{staff}/edition', 'Admin\MainController@editStaffMember')->name('admin.editStaffMember');

    Route::patch('staff-member/{staff}/updateProcessing', 'Admin\MainController@updateStaffMember')->name('admin.updateStaffMember');

    Route::get('staff/{staff}/suppression', 'Admin\MainController@destroyStaffMember')->name('admin.deleteStaffMember');

    Route::get('administration', 'Admin\MainController@administrationIndex')->name('admin.administrationIndex');

    Route::post('administration/addMember', 'Admin\MainController@storeAdministrationMember')->name('admin.storeAdministrationMember');

    Route::get('administration-member/{administration}/edition', 'Admin\MainController@editAdministrationMember')->name('admin.editAdministrationMember');

    Route::patch('administration-member/{administration}/updateProcessing', 'Admin\MainController@updateAdministrationMember')->name('admin.updateAdministrationMember');

    Route::get('administration/{administration}/suppression', 'Admin\MainController@destroyAdministrationMember')->name('admin.deleteAdministrationMember');

    Route::get('historiques', 'Admin\HistoricalController@index')->name('admin.historicalIndex');

    Route::get('historiques/creation', 'Admin\HistoricalController@create')->name('admin.historicalCreate');

    Route::get('historiques/{historical}/edition', 'Admin\HistoricalController@edit')->name('admin.historicalEdition');

    Route::post('historiques/store-processing', 'Admin\HistoricalController@store')->name('admin.storeHistoricalProcessing');

    Route::patch('historiques/{historical}/update-processing', 'Admin\HistoricalController@update')->name('admin.updateHistoricalProcessing');

    Route::patch('historique-du-club/changeText/{text}', 'Admin\HistoricalController@updateHistoricalText')->name('admin.updateHistoricalText');

    Route::get('joueurs', 'Admin\PlayerController@index')->name('admin.players');

    Route::get('joueur/{player}', 'Admin\PlayerController@show')->name('admin.showPlayer');

    Route::get('ajouter-joueur', 'Admin\PlayerController@create')->name('admin.createPlayer');

    Route::post('joueur/store-processing', 'Admin\PlayerController@store')->name('admin.storePlayer');

    Route::patch('joueur/{player}/update-processing', 'Admin\PlayerController@update')->name('admin.updatePlayer');

    Route::delete('joueur/{player}/delete-processing', 'Admin\PlayerController@destroy')->name('admin.deletePlayer');

    Route::post('creation-team', 'Admin\PlayerController@addTeam')->name('admin.storeTeam');

    Route::get('equipe/{team}/delete-processing', 'Admin\PlayerController@destroyTeam')->name('admin.deleteTeam');

    Route::patch('equipe/{team}/update-processing', 'Admin\PlayerController@updateTeam')->name('admin.updateTeam');

    Route::patch('updateTeamText/{text}', 'Admin\PlayerController@updateTeamText')->name('admin.updateTeamText');

    Route::get('utilisateurs', 'Admin\UserController@index')->name('admin.users');

    Route::get('creer-utilisateur', 'Admin\UserController@createNewUser')->name('admin.createUser');

    Route::get('utilisateur/{user}', 'Admin\UserController@show')->name('admin.showUser');

    Route::post('nouveau-utilisateur/store-processing', 'Admin\UserController@storeNewUser')->name('admin.storeUser');

    Route::patch('utilisateur/{user}/update-processing', 'Admin\UserController@updateUser')->name('admin.updateUser');

    Route::delete('utilisateur/{user}/delete-processing', 'Admin\UserController@destroy')->name('admin.deleteUser');

    Route::post('ajouter-role', 'Admin\UserController@storeRole')->name('admin.storeRole');

    Route::patch('update-password/{user}', 'Admin\UserController@updatePassword')->name('admin.updatePassword');

    Route::get('actualites', 'Admin\ActualityController@index')->name('admin.news');

    Route::get('poster-actualite', 'Admin\ActualityController@create')->name('admin.create.news');

    Route::post('poster-actualite/store-processing', 'Admin\ActualityController@store')->name('admin.store.news');

    Route::get('actualite/{actuality}', 'Admin\ActualityController@show')->name('admin.show.news');

    Route::patch('actualite/{actuality}/update-processing', 'Admin\ActualityController@update')->name('admin.update.news');

    Route::get('actualite/{actuality}/suppression', 'Admin\ActualityController@destroy')->name('admin.destroy.news');

    Route::get('boutique', 'Admin\ProductController@index')->name('admin.store');
    
    Route::get('boutique/creer-produit', 'Admin\ProductController@create')->name('admin.createProduct');

    Route::post('boutique/produit/store-processing', 'Admin\ProductController@store')->name('admin.storeProduct');

    Route::get('boutique/produit/{product}', 'Admin\ProductController@show')->name('admin.showProduct');

    Route::patch('boutique/produit/{product}/update-processing', 'Admin\ProductController@update')->name('admin.updateProduct');

    Route::post('boutique/categorie-produit', 'Admin\ProductController@storeProductType')->name('admin.storeProductType');

    Route::get('boutique/{product}/suppression', 'Admin\ProductController@destroy')->name('admin.deleteProduct');

    Route::get('entrainement', 'Admin\MainController@trainingPrograms')->name('admin.trainingPrograms');

    Route::get('entrainement/programmer', 'Admin\MainController@createTrainingProgram')->name('admin.createTrainingProgram');

    Route::post('entrainement/store-processing', 'Admin\MainController@storeTrainingProgram')->name('admin.storeTrainingProgram');

    Route::patch('entrainement/{trainingProgram}/update-processing', 'Admin\MainController@updateTrainingProgram')->name('admin.updateTrainingProgram');

    Route::get('entrainement/{trainingProgram}/suppression', 'Admin\MainController@destroyTraining')->name('admin.deleteTraining');

    Route::get('galerie', 'Admin\GalerieController@index')->name('admin.galeries');

    Route::post('galerie/photos/store-processing', 'Admin\GalerieController@store')->name('admin.galeriePhotos.store');

    Route::patch('galerie/{gallery}/update-processing', 'Admin\GalerieController@update')->name('admin.update.galerie');

    Route::get('galerie/{gallery}/suppresion', 'Admin\GalerieController@destroy')->name('admin.delete.galerie');

    Route::get('videos', 'Admin\MainController@index_videos')->name('admin.index_videos');

    Route::post('videos/store', 'Admin\MainController@store_video')->name('admin.store_video');

    Route::patch('video/{video}/update-processing', 'Admin\MainController@update_video')->name('admin.update_video');

    Route::get('video/{video}/suppression', 'Admin\MainController@destroy_video')->name('admin.delete_video');

    Route::get('classement-match', 'Admin\MatchController@index_classement')->name('admin.classementMatch');

    Route::post('ajouter-tournoi', 'Admin\TourneyController@store_tourney')->name('admin.store_tourney');

    Route::patch('modifier-tournoi/{tourney}', 'Admin\TourneyController@update_tourney')->name('admin.update_tourney');

    Route::get('supprimer-tournoi/{tourney}', 'Admin\TourneyController@destroy_tourney')->name('admin.destroy_tourney');

    Route::post('ajouter-equipeTournoi', 'Admin\TourneyController@store_crew')->name('admin.store_crew');

    Route::patch('modifier-equipeTournoi/{crew}', 'Admin\TourneyController@update_crew')->name('admin.update_crew');

    Route::get('supprimer-equipeTournoi/{crew}/{tourney}', 'Admin\TourneyController@destroy_crew')->name('admin.destroy_crew');
});
