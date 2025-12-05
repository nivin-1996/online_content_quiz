<?php

use App\Http\Controllers\QuizQuestionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\QuizController;


use App\Models\Content;
use Illuminate\Support\Facades\Crypt;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

// Landing page
Route::get('/news-feeds', [ContentController::class, 'index'])->name('news-feeds.index');

// Show single content with encrypted ID
Route::get('/news-feeds/{encryptedId}', [ContentController::class, 'showEncrypted'])->name('news-feeds.show');

Route::get('/', function () {
    return redirect()->route('login');   
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::resource('contents', ContentController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('quizzes', QuizController::class);

    Route::get('quizzes/{quiz}/create-questions', [QuizQuestionController::class, 'create'])
        ->name('quizzes.questions.create');

    Route::post('quizzes/{quiz}/store-questions', [QuizQuestionController::class, 'store'])
        ->name('quizzes.questions.store');

    Route::get('quizzes/{quiz}/questions', [QuizQuestionController::class, 'fetch'])
        ->name('quizzes.questions.fetch');

    Route::get('quizzes/questions/{question}/edit',
        [QuizQuestionController::class, 'edit'])
        ->name('quizzes.questions.edit');

    Route::post('quizzes/questions/{question}/update',
        [QuizQuestionController::class, 'update'])
        ->name('quizzes.questions.update');
});



// Student Dashboard
Route::middleware(['auth'])->group(function () {
    Route::get('/student/dashboard', function () {
        return view('student.dashboard');
    })->name('student.dashboard');
});

