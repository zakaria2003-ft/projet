<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EnseignantController;
use App\Http\Controllers\FormationController;
use App\Http\Controllers\CourController;
use App\Http\Controllers\ApprenantController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\QuizManageController;
use App\Http\Controllers\QuestionController;

/*
|--------------------------------------------------------------------------
| FRONT ROUTES
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'home']);
Route::get('home',[HomeController::class,'home']);

// Pages
Route::get('contact-us',[ContactController::class,'contact_us']);
Route::get('team',[ContactController::class,'team']);
Route::get('about',[ContactController::class,'about']);

// Courses & Lessons
Route::get('courses',[CourController::class,'courses']);
Route::get('lessons/{id}',[LessonController::class,'afficherCoursPourFormation']);

/*
|--------------------------------------------------------------------------
| APPRENANT (FRONT AUTH)
|--------------------------------------------------------------------------
*/
Route::get('login',[ApprenantController::class,'login']); Route::post('apprenant/login',[ApprenantController::class,'apprenant_login']); Route::get('register',[ApprenantController::class,'register']); Route::get('logout',[ApprenantController::class,'logout']);

/*
|--------------------------------------------------------------------------
| ADMIN AUTH
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {
    Route::get('login',[AdminController::class,'login']);
    Route::post('login',[AdminController::class,'check_login']);
    Route::get('register',[AdminController::class,'register']);
    Route::post('register',[AdminController::class,'store_register']);
    Route::get('logout',[AdminController::class,'logout']);
});

/*
|--------------------------------------------------------------------------
| ADMIN DASHBOARD
|--------------------------------------------------------------------------
*/
Route::get('admin',[AdminController::class,'dashboard']);

/*
|--------------------------------------------------------------------------
| ADMIN RESOURCES
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {

    // Enseignant
    Route::get('enseignant/{id}/delete',[EnseignantController::class,'destroy']);
    Route::resource('enseignant',EnseignantController::class);

    // Formation
    Route::get('formations/{id}/delete',[FormationController::class,'destroy']);
    Route::get('valider/{id}',[FormationController::class,'valider']);
    Route::get('validerformations',[FormationController::class,'indexvalider']);
    Route::resource('formations',FormationController::class);

    // Cour
    Route::get('cours/{id}/delete',[CourController::class,'destroy']);
    Route::resource('cours',CourController::class);

    // Apprenant (admin side)
    Route::get('apprenant/{id}/delete',[ApprenantController::class,'destroy']);
    Route::resource('apprenant',ApprenantController::class);
});

/*
|--------------------------------------------------------------------------
| QUIZ
|--------------------------------------------------------------------------
*/
Route::prefix('admin/quiz')->group(function () {
    Route::get('create',[QuizManageController::class,'ManageQuiz']);
    Route::post('create',[QuizManageController::class,'createQuiz'])->name('createQuiz');
    Route::get('index',[QuizManageController::class,'index'])->name('quizzes.index');
    Route::get('edit/{id}',[QuizManageController::class,'editQuiz']);
    Route::post('update/{id}',[QuizManageController::class,'updateQuiz']);
    Route::delete('delete/{id}',[QuizManageController::class,'deleteQuiz']);
    Route::get('/',[QuizManageController::class,'quiz']);
});

/*
|--------------------------------------------------------------------------
| QUESTIONS
|--------------------------------------------------------------------------
*/
Route::prefix('admin/question')->group(function () {
    Route::get('show',[QuestionController::class,'show'])->name('question.show');
    Route::post('create',[QuestionController::class,'createQuestion'])->name('createQuestion');
    Route::get('index/{id}',[QuestionController::class,'index']);
    Route::get('edit/{id}',[QuestionController::class,'editQuestion']);
    Route::post('update/{id}',[QuestionController::class,'updateQuestion']);
    Route::delete('delete/{id}',[QuestionController::class,'deleteQuestion']);
});

/*
|--------------------------------------------------------------------------
| QUIZ FRONT
|--------------------------------------------------------------------------
*/
Route::get('quiz/{quizId}', [QuestionController::class, 'displayQuiz'])->name('display');
Route::post('quiz/{quizId}/submit', [QuestionController::class, 'submitQuiz'])->name('quiz.submit');

/*
|--------------------------------------------------------------------------
| CERTIFICATE
|--------------------------------------------------------------------------
*/
Route::get('generate-certificate/{quizId}', [QuestionController::class, 'generateCertificate'])
    ->name('generate-certificate');