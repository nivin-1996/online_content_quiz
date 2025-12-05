<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    Route::get('/contents', [App\Http\Controllers\Api\ContentApiController::class, 'index']);
    Route::get('/quizzes/today', [App\Http\Controllers\Api\QuizApiController::class, 'today']);
    Route::post('/quiz/{id}/submit', [App\Http\Controllers\Api\QuizApiController::class, 'submit']);
});
