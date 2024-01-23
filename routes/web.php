<?php

use App\Models\UserSimple;
use App\Http\Livewire\VoteComponent;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgrammeController;
use App\Http\Controllers\UserSimpleController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

route::get('/',[HomeController::class,'homepage']);

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

route::get('/home',[HomeController::class,'index'])->middleware('auth')->name('home');

// route::get('/programme',[HomeController::class,'create'])->middleware(['auth','admin']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route::middleware(['user'])->group(function () {
//     Route::get('/user/body', 'UserSimpleController@body')->name('user.body');
// });

require __DIR__.'/auth.php';

//Route::resource('programmes', AdminController::class);
route::get('/listeCandidats',[AdminController::class,'liste']);
route::get('/ajouterCandidat',[AdminController::class,'ajouter']);
route::post('/ajouterCandidat',[AdminController::class,'storeCandidat']);
route::get('/deleteCandidat/{id}',[AdminController::class,'deleteCandidat']);
route::get('/modifierCandidat/{id}',[AdminController::class,'editCandidat']);
route::post('/updateCandidat/{id}',[AdminController::class,'updateCandidat']);

route::get('/listeProgrammes',[AdminController::class,'index']);//listeProgrammes
route::get('/ajouterProgramme',[AdminController::class,'create']);//formAjout
// route::get('/programmePage',[AdminController::class,'index']);
route::post('/ajouterProgramme',[AdminController::class,'store']);
route::get('/deleteProgramme/{id}',[AdminController::class,'destroy']);
route::get('/modifierProgramme/{id}',[AdminController::class,'edit']);
route::post('/updateProgramme/{id}',[AdminController::class,'update']);

route::get('/candidat_programme/{id}',[HomeController::class,'show']);

route::get('/listeSecteurs',[AdminController::class,'createSecteur']);

route::get('/listeCandidatsUser',[UserSimpleController::class,'index']);
route::get('/listeProgrammesUser',[UserSimpleController::class,'indexP']);

// route::post('/voterPositif/{programme}',[UserSimpleController::class, 'voterPositif'])->name('voterPositif')->middleware('auth');
// route::post('/voterNegatif/{programme}',[UserSimpleController::class, 'voterNegatif'])->name('voterNegatif')->middleware('auth');

Route::get('/programmesParCandidat/{candidat}', [UserSimpleController::class, 'programmesParCandidat'])->name('programmesParCandidat');
Route::get('/programmes-par-candidat/{candidat}', [AdminController::class, 'programmeParCandidatA'])->name('programmeParCandidatA');

// Route::get('/programme/{id}/details', [ProgrammeController::class, 'showDetails'])->name('admin.programmes.details');
Route::get('/programme/{id}/details', [UserSimpleController::class, 'showDetails'])->name('user.detailsProgrammeUser');

Route::post('/like/{programmeId}', [VoteController::class, 'like'])->name('like')->middleware('auth');
Route::post('/dislike/{programmeId}', [VoteController::class, 'dislike'])->name('dislike')->middleware('auth');



// Route::middleware(['auth'])->group(function (){
//     Route::post('/programmes/{programme}/like', 'VoteController@like')->name('programmes.like');
//     Route::post('/programmes/{programme}/dislike', 'VoteController@dislike')->name('programmes.dislike');
// });

// Route::middleware(['auth'])->group(function () {
//     Route::get('/vote', VoteComponent::class)->name('vote');
// });

// Route::post('/voter-positif/{id}', [VoteController::class, 'voterPositif'])->name('voterPositif')->middleware('auth');
// Route::post('/voter-negatif/{id}', [VoteController::class, 'voterNegatif'])->name('voterNegatif')->middleware('auth');