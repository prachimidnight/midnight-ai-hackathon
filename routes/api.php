<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HackathonController;
use App\Http\Controllers\RoleController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('hackathon')->controller(HackathonController::class)->group(function() {
    Route::post('/register','store');
    Route::post('/getallteams','list');
    Route::post('/updateteam','update');
    Route::post('/delete','delete');
    Route::post('/login','login');
    Route::post('/logout','logout');
});

Route::prefix('role')->controller(RoleController::class)->group(function() {
    Route::post('/create','create');
    Route::post('/list ','list');
    Route::post('/update','update');    
    Route::post('/delete','delete');
});