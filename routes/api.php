<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CourseController;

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

// Public API routes
Route::prefix('v1')->group(function () {
    // Course routes
    Route::get('/courses', [CourseController::class, 'index']);
    Route::get('/courses/{id}', [CourseController::class, 'show']);
    Route::get('/courses/search', [CourseController::class, 'search']);
    Route::get('/courses/popular', [CourseController::class, 'popular']);
    Route::get('/courses/latest', [CourseController::class, 'latest']);
    Route::get('/courses/category/{categoryId}', [CourseController::class, 'byCategory']);
    Route::get('/courses/statistics', [CourseController::class, 'statistics']);
});
